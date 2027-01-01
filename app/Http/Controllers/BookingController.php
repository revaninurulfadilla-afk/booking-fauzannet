<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\KategoriLayanan;
use App\Models\Pc;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Services\BookingRules;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /** Melihat kategori layanan + form booking PC. */
    public function index()
    {
        $kategori = KategoriLayanan::where('aktif', true)->orderByDesc('tipe')->orderByDesc('tarif_per_jam')->get();
        $member = MemberController::aktif();
        return view('booking.index', [
            'kategori' => $kategori,
            'member' => $member,
            'minSaldo' => BookingRules::MIN_SALDO_MEMBER,
            'snapJsUrl' => MidtransService::snapJsUrl(),
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

    /** Denah PC (dipanggil lewat fetch): status tersedia / digunakan / offline. */
    public function pcTersedia(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kategori_layanan_id' => 'required|exists:kategori_layanan,id',
            'tanggal' => 'required|date_format:Y-m-d',
            'jam' => 'required|date_format:H:i',
            'durasi' => 'nullable|integer|between:1,4',
            'kecuali_booking' => 'nullable|integer',
        ]);
        $kategori = KategoriLayanan::findOrFail($data['kategori_layanan_id']);
        [$mulai, $selesai] = BookingRules::jadwal($data['tanggal'], $data['jam'], (int) ($data['durasi'] ?? 1));

        if ($pesan = BookingRules::validasiWaktu($kategori, $mulai)) {
            return response()->json(['error' => $pesan], 422);
        }
        return response()->json(['pcs' => BookingRules::daftarPc($kategori, $mulai, $selesai, $data['kecuali_booking'] ?? null)]);
    }

    /**
     * Melakukan booking PC: simpan booking (menunggu pembayaran) lalu minta token pembayaran Midtrans.
     * Dipanggil lewat fetch (JSON). Voucher baru terbit setelah pembayaran dikonfirmasi.
     */
    public function store(Request $request): JsonResponse
    {
        $member = MemberController::aktif();
        $kat = KategoriLayanan::find($request->input('kategori_layanan_id'));
        $isMember = $kat?->isMember() ?? false;
        $perluKontak = !$member && !$isMember;

        $data = $request->validate([
            'kategori_layanan_id' => 'required|exists:kategori_layanan,id,aktif,1',
            'tanggal' => 'required|date_format:Y-m-d',
            'jam_mulai' => 'required|date_format:H:i',
            'durasi_jam' => $isMember ? 'nullable' : 'required|integer|between:1,4',
            'pc_id' => 'required|exists:pc,id',
            'nama' => $perluKontak ? 'required|string|max:100' : 'nullable',
            'no_hp' => $perluKontak ? ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'] : 'nullable',
            'email' => $perluKontak ? 'required|email|max:100' : 'nullable',
        ], [
            'kategori_layanan_id.exists' => 'Kategori layanan tidak tersedia. Silakan pilih kategori lain.',
            'pc_id.required' => 'Silakan pilih unit PC terlebih dahulu.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid.',
        ]);
        $data['durasi_jam'] = $isMember ? 1 : (int) $data['durasi_jam'];

        if ($isMember) {
            if (!$member) {
                throw ValidationException::withMessages(['member' => 'Silakan verifikasi akun member terlebih dahulu.']);
            }
            if ($member->saldo < BookingRules::MIN_SALDO_MEMBER) {
                throw ValidationException::withMessages(['member' => 'Saldo member belum mencukupi. Saldo minimal Rp ' . number_format(BookingRules::MIN_SALDO_MEMBER, 0, ',', '.') . ' (uang muka booking).']);
            }
        } elseif (!MidtransService::apakahDiatur()) {
            return response()->json(['message' => 'Pembayaran Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY di file .env.'], 500);
        }

        $kategori = $kat;
        [$mulai, $selesai] = BookingRules::jadwal($data['tanggal'], $data['jam_mulai'], $data['durasi_jam']);

        if ($pesan = BookingRules::validasiWaktu($kategori, $mulai)) {
            throw ValidationException::withMessages(['jam_mulai' => $pesan]);
        }

        $booking = DB::transaction(function () use ($data, $kategori, $mulai, $selesai, $member, $isMember) {
            $pc = Pc::lockForUpdate()->findOrFail($data['pc_id']);
            if ($pc->zona !== BookingRules::zona($kategori) || $pc->status !== 'tersedia') {
                throw ValidationException::withMessages(['pc_id' => 'PC yang dipilih tidak tersedia untuk kategori ini.']);
            }
            if (BookingRules::pcBentrok($pc->id, $mulai, $selesai)) {
                throw ValidationException::withMessages(['pc_id' => 'PC tersebut baru saja dibooking orang lain pada jadwal ini. Pilih PC lain.']);
            }

            // Member memakai datanya sendiri; tamu membuat data pelanggan baru
            $pelanggan = $member ?? Pelanggan::create([
                'nama' => $data['nama'],
                'no_hp' => preg_replace('/\D/', '', $data['no_hp']),
                'email' => $data['email'],
            ]);
            // Booking Member: uang muka dipotong dari saldo saat booking (sisa saldo dipakai saat main)
            $total = $isMember ? BookingRules::MIN_SALDO_MEMBER : $kategori->tarif_per_jam * (int) $data['durasi_jam'];

            $booking = Booking::create([
                'kode_booking' => $this->kodeUnik('FZN-' . now()->format('ymd') . '-', 4),
                'pelanggan_id' => $pelanggan->id,
                'kategori_layanan_id' => $kategori->id,
                'pc_id' => $pc->id,
                'mulai_at' => $mulai,
                'selesai_at' => $selesai,
                'durasi_jam' => $data['durasi_jam'],
                'total_bayar' => $total,
                'status' => $isMember ? 'aktif' : 'menunggu_pembayaran',
            ]);

            if ($isMember) {
                // Kunci baris member agar saldo tidak terpotong ganda
                $terkunci = Pelanggan::whereKey($member->id)->lockForUpdate()->first();
                if ($terkunci->saldo < $total) {
                    throw ValidationException::withMessages(['member' => 'Saldo member belum mencukupi.']);
                }
                $terkunci->decrement('saldo', $total);
                Pembayaran::create([
                    'booking_id' => $booking->id,
                    'order_id' => $booking->kode_booking,
                    'metode' => 'Saldo Member',
                    'jumlah' => $total,
                    'status' => 'berhasil',
                    'dibayar_at' => now(),
                ]);
                return $booking;
            }

            Pembayaran::create([
                'booking_id' => $booking->id,
                'order_id' => $booking->kode_booking,
                'metode' => 'Midtrans',
                'jumlah' => $total,
                'status' => 'menunggu',
            ]);

            return $booking;
        });

        if ($isMember) {
            session(['terverifikasi_booking' => $booking->kode_booking]);
            return response()->json(['kode_booking' => $booking->kode_booking, 'redirect' => route('status.show', $booking->kode_booking)]);
        }

        try {
            $token = MidtransService::buatTokenSnap($booking);
        } catch (\Throwable $e) {
            report($e);
            $booking->update(['status' => 'kedaluwarsa']);
            $booking->pembayaran()->update(['status' => 'gagal']);
            return response()->json(['message' => 'Gagal menghubungi Midtrans: ' . $e->getMessage()], 502);
        }

        $booking->pembayaran()->latest('id')->first()->update(['snap_token' => $token]);
        session(['terverifikasi_booking' => $booking->kode_booking]);

        return response()->json(['kode_booking' => $booking->kode_booking, 'snap_token' => $token]);
    }

    /** Dipanggil setelah popup Midtrans selesai: cek status ke Midtrans, lalu arahkan pelanggan. */
    public function konfirmasi(string $kode): JsonResponse
    {
        $booking = Booking::where('kode_booking', $kode)->firstOrFail();

        if ($booking->status === 'menunggu_pembayaran' && MidtransService::apakahDiatur()) {
            try {
                if ($d = MidtransService::ambilStatus($booking->kode_booking)) {
                    MidtransService::terapkan($booking, $d);
                }
            } catch (\Throwable $e) {
                report($e);
            }
            $booking->refresh();
        }

        session(['terverifikasi_booking' => $kode]);

        if ($booking->status === 'aktif') {
            session(['booking_sukses' => $kode]);
            return response()->json(['status' => $booking->status, 'redirect' => route('booking.sukses', $kode)]);
        }
        return response()->json(['status' => $booking->status, 'redirect' => route('status.show', $kode)]);
    }

    public function sukses(string $kode)
    {
        if (session('booking_sukses') !== $kode) {
            return redirect()->route('status.form');
        }
        $booking = Booking::with(['kategori', 'pc', 'pelanggan'])->where('kode_booking', $kode)->firstOrFail();
        $voucher = $booking->voucherAktif();
        return view('booking.sukses', compact('booking', 'voucher'));
    }

    private function kodeUnik(string $prefix, int $panjang): string
    {
        do {
            $kode = $prefix . str_pad((string) random_int(0, 10 ** $panjang - 1), $panjang, '0', STR_PAD_LEFT);
        } while (Booking::where('kode_booking', $kode)->exists());
        return $kode;
    }
}