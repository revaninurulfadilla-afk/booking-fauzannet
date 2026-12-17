<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DataBookingController extends Controller
{
    /** kunci tab => [label, daftar status booking] */
    private const KELOMPOK = [
        'semua' => ['Semua', null],
        'menunggu' => ['Menunggu Bayar', ['menunggu_pembayaran']],
        'aktif' => ['Terkonfirmasi', ['aktif']],
        'proses' => ['Pengajuan', ['diajukan_batal']],
        'pindah' => ['Pindah Jadwal', ['pindah_jadwal']],
        'selesai' => ['Selesai', ['selesai']],
        'batal' => ['Batal / Gagal', ['dibatalkan', 'kedaluwarsa']],
    ];

    private const BADGE = [
        'menunggu_pembayaran' => 'b-amber',
        'aktif' => 'b-green',
        'diajukan_batal' => 'b-amber',
        'dibatalkan' => 'b-red',
        'pindah_jadwal' => 'b-blue',
        'selesai' => 'b-gray',
        'kedaluwarsa' => 'b-red',
    ];

    private function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    private function jadwal(Booking $b): string
    {
        return $b->mulai_at->locale('id')->translatedFormat('d M Y') . ', ' . $b->mulai_at->format('H:i') . '–' . $b->selesai_at->format('H:i');
    }

    public function index(Request $request)
    {
        $status = array_key_exists($request->query('status'), self::KELOMPOK) ? $request->query('status') : 'semua';
        $q = trim((string) $request->query('q', ''));
        $tanggal = null;
        if ($request->filled('tanggal')) {
            try {
                $tanggal = Carbon::createFromFormat('Y-m-d', $request->query('tanggal'))->format('Y-m-d');
            } catch (\Throwable $e) {
                $tanggal = null;
            }
        }

        $hitung = Booking::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $tab = [];
        foreach (self::KELOMPOK as $kunci => [$label, $daftar]) {
            $jumlah = $daftar === null ? (int) $hitung->sum() : (int) collect($daftar)->sum(fn ($s) => $hitung[$s] ?? 0);
            $tab[] = [
                'label' => $label,
                'jumlah' => $jumlah,
                'url' => route('admin.booking.index', array_filter(['status' => $kunci, 'q' => $q, 'tanggal' => $tanggal])),
                'aktif' => $kunci === $status,
            ];
        }

        $paged = Booking::with(['pelanggan', 'kategori', 'pc'])
            ->when(self::KELOMPOK[$status][1], fn ($qr, $daftar) => $qr->whereIn('status', $daftar))
            ->when($q !== '', function ($qr) use ($q) {
                $qr->where(function ($w) use ($q) {
                    $w->where('kode_booking', 'like', "%{$q}%")
                      ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$q}%")->orWhere('no_hp', 'like', "%{$q}%"));
                });
            })
            ->when($tanggal, fn ($qr, $t) => $qr->whereDate('mulai_at', $t))
            ->latest('id')->paginate(10)->withQueryString();

        $baris = $paged->getCollection()->map(fn (Booking $b) => [
            'kode' => $b->kode_booking,
            'pelanggan' => $b->pelanggan->nama,
            'hp' => $b->pelanggan->no_hp,
            'layanan' => $b->kategori->nama,
            'pc' => $b->pc->kode_pc,
            'jadwal' => $this->jadwal($b),
            'total' => $this->rp($b->total_bayar),
            'status' => $b->status_label,
            'badge' => self::BADGE[$b->status] ?? 'b-gray',
            'url' => route('admin.booking.show', $b->id),
        ])->all();

        return view('admin.booking.index', [
            'menuAktif' => 'admin.booking.index',
            'tab' => $tab,
            'baris' => $baris,
            'status' => $status,
            'q' => $q,
            'tglFilter' => $tanggal,
            'halaman' => [
                'sekarang' => $paged->currentPage(), 'terakhir' => $paged->lastPage(), 'total' => $paged->total(),
                'sebelumnya' => $paged->previousPageUrl(), 'berikutnya' => $paged->nextPageUrl(),
            ],
        ]);
    }

    public function show(Booking $booking)
    {
        $booking->load('pelanggan', 'kategori', 'pc', 'pembayaran', 'vouchers', 'pengajuan');
        $bisaSelesai = $booking->status === 'aktif' && $booking->selesai_at->isPast();

        return view('admin.booking.show', [
            'menuAktif' => 'admin.booking.index',
            'kembali' => route('admin.booking.index'),
            'id' => $booking->id,
            'kode' => $booking->kode_booking,
            'status' => $booking->status_label,
            'badge' => self::BADGE[$booking->status] ?? 'b-gray',
            'info' => [
                'pelanggan' => $booking->pelanggan->nama,
                'hp' => $booking->pelanggan->no_hp,
                'email' => $booking->pelanggan->email,
                'layanan' => $booking->kategori->nama,
                'jadwal' => $booking->mulai_at->locale('id')->translatedFormat('d F Y') . ', ' . $booking->mulai_at->format('H:i') . '–' . $booking->selesai_at->format('H:i') . ' WIB',
                'durasi' => $booking->durasi_jam . ' jam',
                'pc' => $booking->pc->kode_pc . ' (' . $booking->pc->zona . ')',
                'total' => $this->rp($booking->total_bayar),
                'dibuat' => $booking->created_at->locale('id')->translatedFormat('d F Y, H:i') . ' WIB',
            ],
            'pembayaran' => $booking->pembayaran->map(fn ($p) => [
                'order' => $p->order_id,
                'metode' => $p->metode,
                'jumlah' => $this->rp($p->jumlah),
                'status' => ucfirst((string) $p->status),
                'waktu' => $p->created_at->locale('id')->translatedFormat('d M Y, H:i'),
            ])->all(),
            'voucher' => $booking->vouchers->sortByDesc('id')->map(fn ($v) => [
                'kode' => $v->kode,
                'password' => $v->password,
                'aktif' => $v->status === 'aktif',
                'status' => ucfirst((string) $v->status),
            ])->values()->all(),
            'pengajuan' => $booking->pengajuan->sortByDesc('id')->map(fn ($p) => [
                'nomor' => 'REQ-' . $p->created_at->format('Y') . '-' . str_pad($p->id, 3, '0', STR_PAD_LEFT),
                'jenis' => $p->jenis === 'refund' ? 'Pembatalan & Refund' : 'Pindah Jadwal',
                'status' => ucfirst($p->status),
                'url' => route('admin.pengajuan.show', $p->id),
            ])->values()->all(),
            'bisaSelesai' => $bisaSelesai,
            'urlSelesai' => route('admin.booking.selesai', $booking->id),
        ]);
    }

    /** Tandai booking terkonfirmasi yang jadwalnya sudah lewat sebagai selesai. */
    public function selesai(Booking $booking)
    {
        if ($booking->status !== 'aktif' || $booking->selesai_at->isFuture()) {
            return back()->withErrors(['aksi' => 'Booking hanya bisa ditandai selesai setelah jadwalnya berakhir.']);
        }

        $booking->update(['status' => 'selesai']);

        return redirect()->route('admin.booking.show', $booking->id)->with('sukses', 'Booking ditandai selesai.');
    }
}