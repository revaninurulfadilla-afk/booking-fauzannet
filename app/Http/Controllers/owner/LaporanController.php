<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    private function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    /** Baca ?dari= & ?sampai= (default: awal bulan s/d hari ini). */
    private function rentang(Request $request): array
    {
        $baca = function (?string $v) {
            try {
                return $v ? Carbon::createFromFormat('Y-m-d', $v)->startOfDay() : null;
            } catch (\Throwable $e) {
                return null;
            }
        };

        $dari = $baca($request->query('dari')) ?? now()->startOfMonth();
        $sampai = $baca($request->query('sampai')) ?? now()->startOfDay();

        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai, $dari];
        }
        if ($dari->diffInDays($sampai) > 730) { // batasi 2 tahun
            $dari = $sampai->copy()->subDays(730);
        }

        return [$dari, $sampai->copy()->endOfDay()];
    }

    private function dasarTransaksi(Carbon $dari, Carbon $sampai)
    {
        return DB::table('pembayaran as p')
            ->join('booking as b', 'b.id', '=', 'p.booking_id')
            ->join('pelanggan as pl', 'pl.id', '=', 'b.pelanggan_id')
            ->join('kategori_layanan as k', 'k.id', '=', 'b.kategori_layanan_id')
            ->where('p.status', 'berhasil')
            ->whereBetween('p.dibayar_at', [$dari, $sampai]);
    }

    public function index(Request $request)
    {
        [$dari, $sampai] = $this->rentang($request);
        $hari = now()->startOfDay();

        // ---- tombol periode cepat ----
        $url = fn (Carbon $a, Carbon $b) => route('owner.laporan', ['dari' => $a->format('Y-m-d'), 'sampai' => $b->format('Y-m-d')]);
        $preset = [
            ['Bulan ini', $hari->copy()->startOfMonth(), $hari],
            ['Bulan lalu', $hari->copy()->subMonthNoOverflow()->startOfMonth(), $hari->copy()->subMonthNoOverflow()->endOfMonth()->startOfDay()],
            ['7 hari', $hari->copy()->subDays(6), $hari],
            ['30 hari', $hari->copy()->subDays(29), $hari],
            ['Tahun ini', $hari->copy()->startOfYear(), $hari],
        ];
        $periode = array_map(fn ($p) => [
            'label' => $p[0],
            'url' => $url($p[1], $p[2]),
            'aktif' => $p[1]->isSameDay($dari) && $p[2]->isSameDay($sampai),
        ], $preset);

        // ---- ringkasan ----
        $pendapatan = (int) $this->dasarTransaksi($dari, $sampai)->sum('p.jumlah');
        $jmlBooking = (int) $this->dasarTransaksi($dari, $sampai)->distinct()->count('p.booking_id');
        $refundSelesai = (int) DB::table('refund')->where('status', 'selesai')->whereBetween('dikembalikan_at', [$dari, $sampai])->sum('jumlah_refund');
        $refundProses = (int) DB::table('refund')->where('status', 'diproses')->sum('jumlah_refund');

        $stat = [
            'pendapatan' => $this->rp($pendapatan),
            'refund' => $this->rp($refundSelesai),
            'bersih' => $this->rp($pendapatan - $refundSelesai),
            'booking' => $jmlBooking,
            'rata' => $this->rp($jmlBooking > 0 ? (int) round($pendapatan / $jmlBooking) : 0),
            'refund_proses' => $this->rp($refundProses),
        ];

        // ---- grafik: per hari (<= 92 hari) atau per bulan ----
        $perBulan = $dari->diffInDays($sampai) > 92;
        $grafikLabel = [];
        $grafikData = [];
        if ($perBulan) {
            $isi = $this->dasarTransaksi($dari, $sampai)->selectRaw("DATE_FORMAT(p.dibayar_at, '%Y-%m') as kunci, SUM(p.jumlah) as total")->groupBy('kunci')->pluck('total', 'kunci');
            for ($d = $dari->copy()->startOfMonth(); $d->lte($sampai); $d->addMonthNoOverflow()) {
                $grafikLabel[] = $d->copy()->locale('id')->translatedFormat('M Y');
                $grafikData[] = (int) ($isi[$d->format('Y-m')] ?? 0);
            }
        } else {
            $isi = $this->dasarTransaksi($dari, $sampai)->selectRaw('DATE(p.dibayar_at) as kunci, SUM(p.jumlah) as total')->groupBy('kunci')->pluck('total', 'kunci');
            for ($d = $dari->copy(); $d->lte($sampai); $d->addDay()) {
                $grafikLabel[] = $d->copy()->locale('id')->translatedFormat('d M');
                $grafikData[] = (int) ($isi[$d->toDateString()] ?? 0);
            }
        }

        // ---- per layanan ----
        $perLayanan = $this->dasarTransaksi($dari, $sampai)
            ->selectRaw('k.nama as nama, COUNT(DISTINCT p.booking_id) as jml, SUM(p.jumlah) as total')
            ->groupBy('k.nama')->orderByDesc('total')->get();
        $layanan = $perLayanan->map(fn ($r) => [
            'nama' => $r->nama,
            'jumlah' => (int) $r->jml,
            'total' => $this->rp((int) $r->total),
            'persen' => $pendapatan > 0 ? (int) round($r->total / $pendapatan * 100) : 0,
        ])->all();

        // ---- per metode pembayaran ----
        $metode = $this->dasarTransaksi($dari, $sampai)
            ->selectRaw('p.metode as nama, COUNT(*) as jml, SUM(p.jumlah) as total')
            ->groupBy('p.metode')->orderByDesc('total')->get()
            ->map(fn ($r) => ['nama' => str_replace('_', ' ', ucfirst((string) $r->nama)), 'jumlah' => (int) $r->jml, 'total' => $this->rp((int) $r->total)])->all();

        // ---- status booking (dibuat pada periode) ----
        $hitung = Booking::whereBetween('created_at', [$dari, $sampai])->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $statusBooking = [];
        foreach (Booking::STATUS_LABEL as $kunci => $label) {
            $statusBooking[] = ['label' => $label, 'jumlah' => (int) ($hitung[$kunci] ?? 0)];
        }

        // ---- daftar transaksi ----
        $paged = $this->dasarTransaksi($dari, $sampai)
            ->select('p.dibayar_at', 'p.metode', 'p.jumlah', 'b.id as booking_id', 'b.kode_booking', 'pl.nama as pelanggan', 'k.nama as layanan')
            ->orderByDesc('p.dibayar_at')->paginate(15)->withQueryString();

        $transaksi = collect($paged->items())->map(fn ($t) => [
            'waktu' => Carbon::parse($t->dibayar_at)->locale('id')->translatedFormat('d M Y, H:i'),
            'kode' => $t->kode_booking,
            'pelanggan' => $t->pelanggan,
            'layanan' => $t->layanan,
            'metode' => str_replace('_', ' ', ucfirst((string) $t->metode)),
            'jumlah' => $this->rp($t->jumlah),
        ])->all();

        return view('owner.laporan', [
            'menuAktif' => 'owner.laporan',
            'dariInput' => $dari->format('Y-m-d'),
            'sampaiInput' => $sampai->format('Y-m-d'),
            'rentangLabel' => $dari->locale('id')->translatedFormat('d M Y') . ' – ' . $sampai->locale('id')->translatedFormat('d M Y'),
            'periode' => $periode,
            'stat' => $stat,
            'perBulan' => $perBulan,
            'grafikLabel' => $grafikLabel,
            'grafikData' => $grafikData,
            'layanan' => $layanan,
            'metode' => $metode,
            'statusBooking' => $statusBooking,
            'transaksi' => $transaksi,
            'halaman' => [
                'sekarang' => $paged->currentPage(), 'terakhir' => $paged->lastPage(), 'total' => $paged->total(),
                'sebelumnya' => $paged->previousPageUrl(), 'berikutnya' => $paged->nextPageUrl(),
            ],
            'urlPdf' => route('owner.laporan.pdf', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]),
            'urlCsv' => route('owner.laporan.csv', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]),
        ]);
    }

    /** Unduh daftar transaksi periode ini sebagai CSV (dibuka di Excel). */
    public function csv(Request $request)
    {
        [$dari, $sampai] = $this->rentang($request);

        $baris = $this->dasarTransaksi($dari, $sampai)
            ->select('p.dibayar_at', 'b.kode_booking', 'pl.nama as pelanggan', 'k.nama as layanan', 'p.metode', 'p.jumlah')
            ->orderBy('p.dibayar_at')->get();

        $nama = 'laporan-fauzannet-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($baris) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($f, ['Waktu bayar', 'Kode booking', 'Pelanggan', 'Layanan', 'Metode', 'Jumlah (Rp)'], ';');
            $total = 0;
            foreach ($baris as $r) {
                fputcsv($f, [$r->dibayar_at, $r->kode_booking, $r->pelanggan, $r->layanan, $r->metode, (int) $r->jumlah], ';');
                $total += (int) $r->jumlah;
            }
            fputcsv($f, ['', '', '', '', 'TOTAL', $total], ';');
            fclose($f);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Unduh laporan periode ini sebagai PDF (ringkasan + rekap + daftar transaksi). */
    public function pdf(Request $request)
    {
        [$dari, $sampai] = $this->rentang($request);

        $pendapatan = (int) $this->dasarTransaksi($dari, $sampai)->sum('p.jumlah');
        $jmlBooking = (int) $this->dasarTransaksi($dari, $sampai)->distinct()->count('p.booking_id');
        $refundSelesai = (int) DB::table('refund')->where('status', 'selesai')->whereBetween('dikembalikan_at', [$dari, $sampai])->sum('jumlah_refund');

        $layanan = $this->dasarTransaksi($dari, $sampai)
            ->selectRaw('k.nama as nama, COUNT(DISTINCT p.booking_id) as jml, SUM(p.jumlah) as total')
            ->groupBy('k.nama')->orderByDesc('total')->get()
            ->map(fn ($r) => ['nama' => $r->nama, 'jumlah' => (int) $r->jml, 'total' => $this->rp((int) $r->total)])->all();

        $metode = $this->dasarTransaksi($dari, $sampai)
            ->selectRaw('p.metode as nama, COUNT(*) as jml, SUM(p.jumlah) as total')
            ->groupBy('p.metode')->orderByDesc('total')->get()
            ->map(fn ($r) => ['nama' => str_replace('_', ' ', ucfirst((string) $r->nama)), 'jumlah' => (int) $r->jml, 'total' => $this->rp((int) $r->total)])->all();

        $hitung = Booking::whereBetween('created_at', [$dari, $sampai])->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $statusBooking = [];
        foreach (Booking::STATUS_LABEL as $kunci => $label) {
            $statusBooking[] = ['label' => $label, 'jumlah' => (int) ($hitung[$kunci] ?? 0)];
        }

        $transaksi = $this->dasarTransaksi($dari, $sampai)
            ->select('p.dibayar_at', 'p.metode', 'p.jumlah', 'b.kode_booking', 'pl.nama as pelanggan', 'k.nama as layanan')
            ->orderBy('p.dibayar_at')->limit(500)->get()
            ->map(fn ($t) => [
                'waktu' => Carbon::parse($t->dibayar_at)->format('d/m/Y H:i'),
                'kode' => $t->kode_booking,
                'pelanggan' => $t->pelanggan,
                'layanan' => $t->layanan,
                'metode' => str_replace('_', ' ', ucfirst((string) $t->metode)),
                'jumlah' => $this->rp($t->jumlah),
            ])->all();

        $pdf = Pdf::loadView('owner.laporan-pdf', [
            'rentangLabel' => $dari->locale('id')->translatedFormat('d F Y') . ' s/d ' . $sampai->locale('id')->translatedFormat('d F Y'),
            'dicetak' => now()->locale('id')->translatedFormat('d F Y, H:i'),
            'stat' => [
                'pendapatan' => $this->rp($pendapatan),
                'refund' => $this->rp($refundSelesai),
                'bersih' => $this->rp($pendapatan - $refundSelesai),
                'booking' => $jmlBooking,
            ],
            'layanan' => $layanan,
            'metode' => $metode,
            'statusBooking' => $statusBooking,
            'transaksi' => $transaksi,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-fauzannet-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.pdf');
    }
}