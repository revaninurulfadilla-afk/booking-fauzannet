<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PengajuanPembatalan;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    private const BADGE_BOOKING = [
        'menunggu_pembayaran' => 'b-amber', 'aktif' => 'b-green', 'diajukan_batal' => 'b-amber',
        'dibatalkan' => 'b-red', 'pindah_jadwal' => 'b-blue', 'selesai' => 'b-gray', 'kedaluwarsa' => 'b-red',
    ];

    private function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    public function index()
    {
        $now = now();
        $hariIni = $now->copy()->startOfDay();
        $awalBulan = $now->copy()->startOfMonth();

        $bayarBulanIni = fn () => DB::table('pembayaran')->where('status', 'berhasil')->where('dibayar_at', '>=', $awalBulan);

        $pendapatan = (int) $bayarBulanIni()->sum('jumlah');
        $refundSelesai = (int) DB::table('refund')->where('status', 'selesai')->where('dikembalikan_at', '>=', $awalBulan)->sum('jumlah_refund');
        $refundProses = (int) DB::table('refund')->where('status', 'diproses')->sum('jumlah_refund');

        $stat = [
            'pendapatan' => $this->rp($pendapatan),
            'booking' => (int) $bayarBulanIni()->distinct()->count('booking_id'),
            'refund' => $this->rp($refundSelesai),
            'bersih' => $this->rp($pendapatan - $refundSelesai),
            'refund_proses' => $this->rp($refundProses),
        ];

        // Grafik: pendapatan per hari, 7 hari terakhir
        $perHari = DB::table('pembayaran')->where('status', 'berhasil')
            ->where('dibayar_at', '>=', $hariIni->copy()->subDays(6))
            ->selectRaw('DATE(dibayar_at) as tgl, SUM(jumlah) as total')
            ->groupBy('tgl')->pluck('total', 'tgl');
        $grafikLabel = [];
        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = $hariIni->copy()->subDays($i);
            $grafikLabel[] = $d->copy()->locale('id')->translatedFormat('D d');
            $grafikData[] = (int) ($perHari[$d->toDateString()] ?? 0);
        }

        // Per layanan (bulan ini): pendapatan & jumlah booking
        $perLayanan = DB::table('pembayaran as p')
            ->join('booking as b', 'b.id', '=', 'p.booking_id')
            ->join('kategori_layanan as k', 'k.id', '=', 'b.kategori_layanan_id')
            ->where('p.status', 'berhasil')->where('p.dibayar_at', '>=', $awalBulan)
            ->selectRaw('k.nama as nama, COUNT(DISTINCT p.booking_id) as jml, SUM(p.jumlah) as total')
            ->groupBy('k.nama')->orderByDesc('total')->get();
        $layananLabel = $perLayanan->pluck('nama')->all();
        $layananData = $perLayanan->pluck('total')->map(fn ($n) => (int) $n)->all();
        $maks = max(1, (int) $perLayanan->max('jml'));
        $terlaris = $perLayanan->sortByDesc('jml')->take(5)->map(fn ($r) => [
            'nama' => $r->nama, 'jumlah' => (int) $r->jml, 'persen' => (int) round($r->jml / $maks * 100),
            'total' => $this->rp((int) $r->total),
        ])->values()->all();

        // Booking terbaru
        $bookingBaru = Booking::with(['pelanggan', 'kategori'])
            ->whereNotIn('status', ['menunggu_pembayaran', 'kedaluwarsa'])
            ->latest('id')->take(6)->get()->map(fn ($b) => [
                'kode' => $b->kode_booking,
                'pelanggan' => $b->pelanggan->nama,
                'layanan' => $b->kategori->nama,
                'jadwal' => $b->mulai_at->locale('id')->translatedFormat('d M, H:i'),
                'total' => $this->rp($b->total_bayar),
                'status' => Booking::STATUS_LABEL[$b->status] ?? $b->status,
                'badge' => self::BADGE_BOOKING[$b->status] ?? 'b-gray',
            ])->all();

        // Ringkasan pengajuan bulan ini
        $pengajuan = [
            'menunggu' => PengajuanPembatalan::where('created_at', '>=', $awalBulan)->where('status', 'menunggu')->count(),
            'disetujui' => PengajuanPembatalan::where('created_at', '>=', $awalBulan)->where('status', 'disetujui')->count(),
            'ditolak' => PengajuanPembatalan::where('created_at', '>=', $awalBulan)->where('status', 'ditolak')->count(),
        ];

        return view('owner.beranda', [
            'sapaan' => match (true) { $now->hour < 11 => 'Selamat pagi', $now->hour < 15 => 'Selamat siang', $now->hour < 18 => 'Selamat sore', default => 'Selamat malam' },
            'tanggal' => $now->copy()->locale('id')->translatedFormat('l, d F Y'),
            'bulan' => $now->copy()->locale('id')->translatedFormat('F Y'),
            'stat' => $stat,
            'grafikLabel' => $grafikLabel, 'grafikData' => $grafikData,
            'layananLabel' => $layananLabel, 'layananData' => $layananData,
            'terlaris' => $terlaris,
            'bookingBaru' => $bookingBaru,
            'pengajuan' => $pengajuan,
        ]);
    }
}