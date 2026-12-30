<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pc;
use App\Models\PengajuanPembatalan;
use App\Services\BookingRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembatalanController extends Controller
{
    /** Mengisi form pembatalan: refund atau pindah jadwal. */
    public function store(Request $request, string $kode)
    {
        $booking = Booking::with(['kategori', 'pc', 'pelanggan'])->where('kode_booking', $kode)->firstOrFail();
        $member = MemberController::aktif();
        $memberMilik = $member && $member->id === $booking->pelanggan_id;
        abort_unless(session('terverifikasi_booking') === $kode || $memberMilik, 403, 'Silakan verifikasi kode booking Anda terlebih dahulu.');

        // Mengecek aturan pembatalan
        $info = BookingRules::aturanPembatalan($booking);
        if (!$booking->bisaDibatalkan() || !$info) {
            return redirect()->route('status.show', $kode)->withErrors(['pengajuan' => 'Booking ini sudah tidak dapat dibatalkan atau dipindah jadwalnya.']);
        }
        $aturan = $info['aturan'];

        $rules = [
            'alasan' => 'required|string|max:255',
            'jenis' => 'required|in:refund,pindah_jadwal',
            'tujuan_refund' => 'nullable|in:rekening,saldo',
        ];
        // Member: refund selalu ke saldo (setelah dikonfirmasi admin). Tamu: ke rekening.
        $keSaldo = $request->input('jenis') === 'refund' && $memberMilik;
        if ($keSaldo && !$memberMilik) {
            throw ValidationException::withMessages(['tujuan_refund' => 'Refund ke saldo hanya untuk member. Silakan masuk sebagai member atau pilih rekening.']);
        }
        if ($request->input('jenis') === 'refund') {
            // Member: dana kembali ke saldo, tidak perlu rekening. Tamu: wajib isi rekening.
            if (!$keSaldo) {
                $rules += [
                    'nama_bank' => 'required|string|max:50',
                    'no_rekening' => ['required', 'string', 'max:30', 'regex:/^[0-9\-\s]{5,30}$/'],
                    'atas_nama' => 'required|string|max:100',
                ];
            }
        } else {
            $rules += [
                'tanggal_baru' => 'required|date_format:Y-m-d',
                'jam_baru' => 'required|date_format:H:i',
                'pc_baru_id' => 'required|exists:pc,id',
            ];
        }
        $data = $request->validate($rules, [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'nama_bank.required' => 'Nama bank / e-wallet wajib diisi.',
            'no_rekening.required' => 'Nomor rekening tujuan wajib diisi.',
            'no_rekening.regex' => 'Nomor rekening hanya boleh berisi angka.',
            'atas_nama.required' => 'Nama pemilik rekening wajib diisi.',
            'pc_baru_id.required' => 'Pilih PC untuk jadwal baru dari daftar PC yang tersedia.',
        ]);

        if ($data['jenis'] === 'refund' && !$aturan->boleh_refund) {
            throw ValidationException::withMessages(['jenis' => 'Pada waktu ini refund tidak tersedia. Silakan pilih pindah jadwal.']);
        }
        if ($data['jenis'] === 'pindah_jadwal' && !$aturan->boleh_pindah_jadwal) {
            throw ValidationException::withMessages(['jenis' => 'Pada waktu ini pindah jadwal tidak tersedia.']);
        }

        DB::transaction(function () use ($booking, $data, $info, $keSaldo) {
            $payload = [
                'booking_id' => $booking->id,
                'alasan' => $data['alasan'],
                'jenis' => $data['jenis'],
                'persen_potongan' => $info['persen'],
                'status' => 'menunggu',
            ];

            if ($data['jenis'] === 'refund' && $keSaldo) {
                $payload += ['tujuan_refund' => 'saldo'];
            } elseif ($data['jenis'] === 'refund') {
                $payload += [
                    'tujuan_refund' => 'rekening',
                    'nama_bank' => $data['nama_bank'],
                    'no_rekening' => preg_replace('/\s/', '', $data['no_rekening']),
                    'atas_nama' => $data['atas_nama'],
                ];
            } else {
                // Memilih jadwal & PC baru
                $pc = Pc::lockForUpdate()->findOrFail($data['pc_baru_id']);
                [$mulai, $selesai] = BookingRules::jadwal($data['tanggal_baru'], $data['jam_baru'], (int) $booking->durasi_jam);
                if ($pesan = BookingRules::validasiWaktu($booking->kategori, $mulai)) {
                    throw ValidationException::withMessages(['jam_baru' => $pesan]);
                }
                if ($pc->zona !== BookingRules::zona($booking->kategori) || $pc->status !== 'tersedia'
                    || BookingRules::pcBentrok($pc->id, $mulai, $selesai, $booking->id)) {
                    throw ValidationException::withMessages(['pc_baru_id' => 'PC pada jadwal baru tidak tersedia. Pilih PC lain.']);
                }
                $payload += ['mulai_baru_at' => $mulai, 'selesai_baru_at' => $selesai, 'pc_baru_id' => $pc->id];
            }

            PengajuanPembatalan::create($payload);

            // Memperbarui PC & voucher: voucher dinonaktifkan selama pengajuan diproses
            $booking->vouchers()->where('status', 'aktif')->update(['status' => 'nonaktif']);
            $booking->update(['status' => 'diajukan_batal']);
        });

        return redirect()->route('status.show', $kode)->with('sukses', 'Pengajuan berhasil dikirim. Pantau statusnya pada halaman ini.');
    }
}