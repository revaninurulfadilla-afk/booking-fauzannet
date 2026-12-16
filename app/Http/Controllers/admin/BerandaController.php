<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pc;
use App\Models\PengajuanPembatalan;
use App\Models\Refund;

class BerandaController extends Controller
{
    /** Status booking yang jadwalnya benar-benar ada (sudah dibayar). */
    private const JADWAL = ['aktif', 'selesai', 'diajukan_batal', 'pindah_jadwal'];

    private const BADGE_BOOKING = [
        'menunggu_pembayaran' => 'b-amber', 'aktif' => 'b-green', 'diajukan_batal' => 'b-amber',
        'dibatalkan' => 'b-red', 'pindah_jadwal' => 'b-blue', 'selesai' => 'b-gray', 'kedaluwarsa' => 'b-red',
    ];

    public function index()
    {
        $now = now();
        $hariIni = $now->copy()->startOfDay();
        $menitBayar = (int) config('midtrans.menit_kedaluwarsa', 15);

        $stat = [
            'booking_hari_ini' => Booking::whereDate('mulai_at', $hariIni)->whereIn('status', self::JADWAL)->count(),
            'menunggu_bayar' => Booking::where('status', 'menunggu_pembayaran')
                ->where('created_at', '>', $now->copy()->subMinutes($menitBayar + 1))->count(),
            'pengajuan_menunggu' => PengajuanPembatalan::where('status', 'menunggu')->count(),
            'refund_proses' => Refund::where('status', 'diproses')->count(),
        ];

        // Grafik: booking (berbayar) per hari, 7 hari terakhir
        $perHari = Booking::whereNotIn('status', ['menunggu_pembayaran', 'kedaluwarsa'])
            ->where('created_at', '>=', $hariIni->copy()->subDays(6))
            ->selectRaw('DATE(created_at) as tgl, COUNT(*) as jml')
            ->groupBy('tgl')->pluck('jml', 'tgl');
        $grafikLabel = [];
        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $hariIni->copy()->subDays($i);
            $grafikLabel[] = $d->copy()->locale('id')->translatedFormat('D d');
            $grafikData[] = (int) ($perHari[$d->toDateString()] ?? 0);
        }

        // Donat: booking per layanan bulan ini
        $perLayanan = Booking::join('kategori_layanan', 'kategori_layanan.id', '=', 'booking.kategori_layanan_id')
            ->whereNotIn('booking.status', ['menunggu_pembayaran', 'kedaluwarsa'])
            ->where('booking.created_at', '>=', $now->copy()->startOfMonth())
            ->selectRaw('kategori_layanan.nama as nama, COUNT(*) as jml')
            ->groupBy('kategori_layanan.nama')->orderByDesc('jml')->get();
        $layananLabel = $perLayanan->pluck('nama')->all();
        $layananData = $perLayanan->pluck('jml')->map(fn ($n) => (int) $n)->all();

        // Tabel: pengajuan terbaru
        $statusPengajuan = ['menunggu' => ['Menunggu', 'b-amber'], 'disetujui' => ['Disetujui', 'b-green'], 'ditolak' => ['Ditolak', 'b-red']];
        $pengajuanBaru = PengajuanPembatalan::with('booking')->latest('id')->take(6)->get()->map(fn ($p) => [
            'nomor' => 'REQ-' . $p->created_at->format('Y') . '-' . str_pad($p->id, 3, '0', STR_PAD_LEFT),
            'kode' => $p->booking?->kode_booking ?? '-',
            'jenis' => $p->jenis === 'refund' ? 'Refund' : 'Pindah Jadwal',
            'tanggal' => $p->created_at->locale('id')->translatedFormat('d M, H:i'),
            'status' => $statusPengajuan[$p->status][0] ?? $p->status,
            'badge' => $statusPengajuan[$p->status][1] ?? 'b-gray',
        ])->all();

        // Jadwal hari ini
        $jadwalHariIni = Booking::with(['pc', 'kategori'])
            ->whereDate('mulai_at', $hariIni)->whereIn('status', self::JADWAL)
            ->orderBy('mulai_at')->take(6)->get()->map(fn ($b) => [
                'jam' => $b->mulai_at->format('H:i') . ' – ' . $b->selesai_at->format('H:i'),
                'pc' => $b->pc->kode_pc,
                'kode' => $b->kode_booking,
                'layanan' => $b->kategori->nama,
                'status' => Booking::STATUS_LABEL[$b->status] ?? $b->status,
                'badge' => self::BADGE_BOOKING[$b->status] ?? 'b-gray',
            ])->all();

        // Ringkasan PC saat ini
        $totalPc = Pc::count();
        $dipakai = Booking::whereIn('status', self::JADWAL)
            ->where('mulai_at', '<=', $now)->where('selesai_at', '>', $now)->distinct()->count('pc_id');
        $pc = [
            'total' => $totalPc,
            'dipakai' => $dipakai,
            'offline' => Pc::where('status', 'offline')->count(),
            'persen' => $totalPc ? (int) round($dipakai / $totalPc * 100) : 0,
        ];

        return view('admin.beranda', [
            'sapaan' => $this->sapaan($now->hour),
            'tanggal' => $now->copy()->locale('id')->translatedFormat('l, d F Y'),
            'stat' => $stat,
            'grafikLabel' => $grafikLabel, 'grafikData' => $grafikData,
            'layananLabel' => $layananLabel, 'layananData' => $layananData,
            'pengajuanBaru' => $pengajuanBaru,
            'jadwalHariIni' => $jadwalHariIni,
            'pc' => $pc,
        ]);
    }

    private function sapaan(int $jam): string
    {
        return match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };
    }
}