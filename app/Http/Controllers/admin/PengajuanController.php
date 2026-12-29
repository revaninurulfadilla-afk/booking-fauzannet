<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pc;
use App\Models\Pelanggan;
use App\Models\PengajuanPembatalan;
use App\Models\Refund;
use App\Models\Voucher;
use App\Services\BookingRules;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    private const STATUS = [
        'menunggu' => ['Menunggu', 'b-amber'],
        'disetujui' => ['Disetujui', 'b-green'],
        'ditolak' => ['Ditolak', 'b-red'],
    ];

    private function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    private function persen(float $n): string
    {
        return rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',') . '%';
    }

    /** Daftar Pengajuan Pembatalan (pelanggan membatalkan booking + minta refund). */
    public function pembatalan(Request $request)
    {
        return $this->daftar($request, 'refund', 'Pengajuan Pembatalan',
            'Pelanggan yang membatalkan booking dan meminta pengembalian dana.', 'admin.pembatalan.index');
    }

    /** Daftar Pengajuan Pindah Jadwal. */
    public function pindahJadwal(Request $request)
    {
        return $this->daftar($request, 'pindah_jadwal', 'Pengajuan Pindah Jadwal',
            'Pelanggan yang ingin memindahkan jadwal dan PC booking-nya.', 'admin.pindah.index');
    }

    private function daftar(Request $request, string $jenis, string $judul, string $keterangan, string $rute)
    {
        $status = in_array($request->query('status'), ['menunggu', 'disetujui', 'ditolak', 'semua'], true)
            ? $request->query('status') : 'menunggu';

        $hitung = PengajuanPembatalan::where('jenis', $jenis)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $tab = [];
        foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $kunci => $label) {
            $tab[] = [
                'label' => $label,
                'jumlah' => $kunci === 'semua' ? (int) $hitung->sum() : (int) ($hitung[$kunci] ?? 0),
                'url' => route($rute, ['status' => $kunci]),
                'aktif' => $kunci === $status,
            ];
        }

        $paged = PengajuanPembatalan::with(['booking.pelanggan', 'booking.kategori', 'pcBaru'])
            ->where('jenis', $jenis)
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest('id')->paginate(10)->withQueryString();

        $baris = $paged->getCollection()->map(function ($p) {
            $info = $p->jenis === 'refund'
                ? ($p->tujuan_refund === 'saldo'
                    ? 'Saldo member · ' . $p->booking->pelanggan->id_member . ' a.n. ' . $p->booking->pelanggan->nama
                    : $p->nama_bank . ' · ' . $p->no_rekening . ' a.n. ' . $p->atas_nama)
                : ($p->mulai_baru_at->locale('id')->translatedFormat('d M, H:i') . ' · ' . ($p->pcBaru?->kode_pc ?? '-'));
            return [
                'nomor' => $this->nomor($p),
                'kode' => $p->booking->kode_booking,
                'pelanggan' => $p->booking->pelanggan->nama,
                'layanan' => $p->booking->kategori->nama,
                'info' => $info,
                'info_label' => $p->jenis === 'refund' ? ($p->tujuan_refund === 'saldo' ? 'Tujuan refund' : 'Rekening tujuan') : 'Jadwal & PC baru',
                'potongan' => $p->jenis === 'refund' ? 'Potongan ' . $this->persen((float) $p->persen_potongan) : null,
                'tanggal' => $p->created_at->locale('id')->translatedFormat('d M, H:i'),
                'status' => self::STATUS[$p->status][0],
                'badge' => self::STATUS[$p->status][1],
                'url' => route('admin.pengajuan.show', $p->id),
                'menunggu' => $p->status === 'menunggu',
            ];
        })->all();

        return view('admin.pengajuan.index', [
            'judul' => $judul,
            'keterangan' => $keterangan,
            'menuAktif' => $rute,
            'tab' => $tab,
            'baris' => $baris,
            'halaman' => [
                'sekarang' => $paged->currentPage(), 'terakhir' => $paged->lastPage(), 'total' => $paged->total(),
                'sebelumnya' => $paged->previousPageUrl(), 'berikutnya' => $paged->nextPageUrl(),
            ],
        ]);
    }

    /** Detail satu pengajuan + keputusan admin. */
    public function show(PengajuanPembatalan $pengajuan)
    {
        $pengajuan->load('booking.pelanggan', 'booking.kategori', 'booking.pc', 'pcBaru', 'refund', 'admin');
        $b = $pengajuan->booking;
        $isRefund = $pengajuan->jenis === 'refund';
        $keSaldo = $isRefund && $pengajuan->tujuan_refund === 'saldo';

        $potongan = (int) round($b->total_bayar * (float) $pengajuan->persen_potongan / 100);
        $bentrok = false;
        if (!$isRefund && $pengajuan->status === 'menunggu') {
            $bentrok = BookingRules::pcBentrok($pengajuan->pc_baru_id, $pengajuan->mulai_baru_at, $pengajuan->selesai_baru_at, $b->id);
        }

        return view('admin.pengajuan.show', [
            'menuAktif' => $isRefund ? 'admin.pembatalan.index' : 'admin.pindah.index',
            'kembali' => route($isRefund ? 'admin.pembatalan.index' : 'admin.pindah.index'),
            'id' => $pengajuan->id,
            'nomor' => $this->nomor($pengajuan),
            'isRefund' => $isRefund,
            'jenisLabel' => $isRefund ? 'Pembatalan & Refund' : 'Pindah Jadwal',
            'menunggu' => $pengajuan->status === 'menunggu',
            'status' => self::STATUS[$pengajuan->status][0],
            'badge' => self::STATUS[$pengajuan->status][1],
            'booking' => [
                'kode' => $b->kode_booking,
                'pelanggan' => $b->pelanggan->nama,
                'hp' => $b->pelanggan->no_hp,
                'email' => $b->pelanggan->email,
                'layanan' => $b->kategori->nama,
                'jadwal' => $b->mulai_at->locale('id')->translatedFormat('d F Y') . ', ' . $b->mulai_at->format('H:i') . '–' . $b->selesai_at->format('H:i') . ' WIB',
                'durasi' => $b->durasi_jam . ' jam',
                'pc' => $b->pc->kode_pc . ' (' . $b->pc->zona . ')',
                'total' => $this->rp($b->total_bayar),
            ],
            'pengajuan' => [
                'diajukan' => $pengajuan->created_at->locale('id')->translatedFormat('d F Y, H:i') . ' WIB',
                'alasan' => $pengajuan->alasan,
                'ke_saldo' => $keSaldo,
                'bank' => $keSaldo ? 'Saldo Member' : $pengajuan->nama_bank,
                'rekening' => $keSaldo ? $b->pelanggan->id_member : $pengajuan->no_rekening,
                'atas_nama' => $keSaldo ? $b->pelanggan->nama : $pengajuan->atas_nama,
                'persen' => $this->persen((float) $pengajuan->persen_potongan),
                'potongan' => $this->rp($potongan),
                'refund' => $this->rp($b->total_bayar - $potongan),
                'jadwal_baru' => $pengajuan->mulai_baru_at
                    ? $pengajuan->mulai_baru_at->locale('id')->translatedFormat('d F Y') . ', ' . $pengajuan->mulai_baru_at->format('H:i') . '–' . $pengajuan->selesai_baru_at->format('H:i') . ' WIB'
                    : null,
                'pc_baru' => $pengajuan->pcBaru ? $pengajuan->pcBaru->kode_pc . ' (' . $pengajuan->pcBaru->zona . ')' : null,
            ],
            'bentrok' => $bentrok,
            'keputusan' => [
                'oleh' => $pengajuan->admin?->name,
                'waktu' => $pengajuan->diproses_at?->locale('id')->translatedFormat('d F Y, H:i') . ' WIB',
                'alasan_tolak' => $pengajuan->alasan_penolakan,
                'refund_status' => $pengajuan->refund ? ($pengajuan->refund->status === 'selesai' ? 'Sudah dikembalikan' : 'Sedang diproses') : null,
                'refund_jumlah' => $pengajuan->refund ? $this->rp($pengajuan->refund->jumlah_refund) : null,
            ],
            'urlSetujui' => route('admin.pengajuan.setujui', $pengajuan->id),
            'urlTolak' => route('admin.pengajuan.tolak', $pengajuan->id),
            'urlRefund' => route('admin.refund.index'),
        ]);
    }

    /** Setujui: batalkan booking + buat refund, atau pindahkan jadwal + terbitkan voucher baru. */
    public function setujui(PengajuanPembatalan $pengajuan)
    {
        abort_unless($pengajuan->status === 'menunggu', 404);

        $galat = null;

        DB::transaction(function () use ($pengajuan, &$galat) {
            $booking = $pengajuan->booking()->lockForUpdate()->first();

            if ($pengajuan->jenis === 'refund') {
                $potongan = (int) round($booking->total_bayar * (float) $pengajuan->persen_potongan / 100);
                $keSaldo = $pengajuan->tujuan_refund === 'saldo';
                $jumlah = $booking->total_bayar - $potongan;
                Refund::create([
                    'pengajuan_id' => $pengajuan->id,
                    'jumlah_dibayar' => $booking->total_bayar,
                    'potongan' => $potongan,
                    'jumlah_refund' => $jumlah,
                    'status' => $keSaldo ? 'selesai' : 'diproses',
                    'dikembalikan_at' => $keSaldo ? now() : null,
                    'catatan' => $keSaldo ? 'Dikembalikan ke saldo member' : null,
                ]);
                if ($keSaldo) {
                    // Refund ke saldo member langsung ditambahkan (tidak perlu transfer manual)
                    Pelanggan::whereKey($booking->pelanggan_id)->increment('saldo', $jumlah);
                }
                $booking->update(['status' => 'dibatalkan']);
            } else {
                $pc = Pc::lockForUpdate()->find($pengajuan->pc_baru_id);
                if (!$pc || $pc->status !== 'tersedia'
                    || BookingRules::pcBentrok($pc->id, $pengajuan->mulai_baru_at, $pengajuan->selesai_baru_at, $booking->id)) {
                    $galat = 'PC pada jadwal baru sudah terisi booking lain. Tolak pengajuan ini dan minta pelanggan mengajukan ulang.';
                    return;
                }
                $booking->update([
                    'pc_id' => $pengajuan->pc_baru_id,
                    'mulai_at' => $pengajuan->mulai_baru_at,
                    'selesai_at' => $pengajuan->selesai_baru_at,
                    'status' => 'pindah_jadwal',
                ]);
                Voucher::create([
                    'booking_id' => $booking->id,
                    'kode' => MidtransService::kodeVoucher(),
                    'password' => MidtransService::passwordVoucher(),
                    'berlaku_mulai' => $pengajuan->mulai_baru_at,
                    'berlaku_sampai' => $pengajuan->selesai_baru_at,
                    'status' => 'aktif',
                ]);
            }

            $pengajuan->update(['status' => 'disetujui', 'admin_id' => auth()->id(), 'diproses_at' => now()]);
        });

        if ($galat) {
            return back()->withErrors(['aksi' => $galat]);
        }

        return redirect()->route('admin.pengajuan.show', $pengajuan->id)->with('sukses',
            $pengajuan->jenis === 'refund'
                ? ($pengajuan->tujuan_refund === 'saldo'
                    ? 'Pengajuan disetujui. Booking dibatalkan dan refund sudah ditambahkan ke saldo member.'
                    : 'Pengajuan disetujui. Booking dibatalkan dan refund masuk ke menu Pengajuan Refund.')
                : 'Pengajuan disetujui. Jadwal dan PC booking sudah diperbarui, voucher baru diterbitkan.');
    }

    /** Tolak: booking kembali aktif dan voucher lama diaktifkan lagi. */
    public function tolak(Request $request, PengajuanPembatalan $pengajuan)
    {
        abort_unless($pengajuan->status === 'menunggu', 404);
        $data = $request->validate(
            ['alasan_penolakan' => 'required|string|max:255'],
            ['alasan_penolakan.required' => 'Alasan penolakan wajib diisi supaya pelanggan tahu penyebabnya.']
        );

        DB::transaction(function () use ($pengajuan, $data) {
            $booking = $pengajuan->booking;
            $booking->vouchers()->where('status', 'nonaktif')->latest('id')->first()?->update(['status' => 'aktif']);
            $booking->update(['status' => 'aktif']);
            $pengajuan->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $data['alasan_penolakan'],
                'admin_id' => auth()->id(),
                'diproses_at' => now(),
            ]);
        });

        return redirect()->route('admin.pengajuan.show', $pengajuan->id)->with('sukses', 'Pengajuan ditolak. Booking pelanggan kembali aktif.');
    }

    private function nomor(PengajuanPembatalan $p): string
    {
        return 'REQ-' . $p->created_at->format('Y') . '-' . str_pad($p->id, 3, '0', STR_PAD_LEFT);
    }
}