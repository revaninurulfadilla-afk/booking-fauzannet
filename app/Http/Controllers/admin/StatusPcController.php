<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pc;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatusPcController extends Controller
{
    private const STATUS_AKTIF = ['aktif', 'diajukan_batal', 'pindah_jadwal'];

    public function index(Request $request)
    {
        $sekarang = now();

        // tanggal yang dilihat (default hari ini)
        try {
            $hari = $request->filled('tanggal')
                ? Carbon::createFromFormat('Y-m-d', $request->query('tanggal'))->startOfDay()
                : $sekarang->copy()->startOfDay();
        } catch (\Throwable $e) {
            $hari = $sekarang->copy()->startOfDay();
        }
        $hariIni = $hari->isSameDay($sekarang);

        // jam yang dilihat: default jam sekarang (hari ini) atau 08:00 (hari lain)
        $jamDipilih = $request->filled('jam') && preg_match('/^([01]\d|2[0-3])$/', (string) $request->query('jam'))
            ? (int) $request->query('jam')
            : ($hariIni ? (int) $sekarang->format('H') : 8);
        $momen = $hari->copy()->setTime($jamDipilih, $hariIni && !$request->filled('jam') ? (int) $sekarang->format('i') : 0);

        $awal = $hari->copy();
        $akhir = $hari->copy()->addDay();
        $batasBayar = $sekarang->copy()->subMinutes((int) config('midtrans.menit_kedaluwarsa', 15) + 1);

        $bookingHari = Booking::with('pelanggan')
            ->where(function ($q) use ($batasBayar) {
                $q->whereIn('status', self::STATUS_AKTIF)
                  ->orWhere(fn ($q2) => $q2->where('status', 'menunggu_pembayaran')->where('created_at', '>=', $batasBayar));
            })
            ->where('mulai_at', '<', $akhir)
            ->where('selesai_at', '>', $awal)
            ->orderBy('mulai_at')
            ->get()->groupBy('pc_id');

        $zona = [];
        $ringkas = ['total' => 0, 'tersedia' => 0, 'digunakan' => 0, 'offline' => 0];

        foreach (Pc::orderBy('zona')->orderBy('kode_pc')->get() as $pc) {
            $daftar = $bookingHari->get($pc->id, collect());
            $sedang = $daftar->first(fn ($b) => $b->mulai_at <= $momen && $b->selesai_at > $momen);
            $berikut = $daftar->first(fn ($b) => $b->mulai_at > $momen);

            if ($pc->status !== 'tersedia') {
                $kunci = 'offline'; $label = 'Offline'; $badge = 'b-gray'; $titik = '#8a96ad';
            } elseif ($sedang) {
                $kunci = 'digunakan'; $label = 'Digunakan'; $badge = 'b-blue'; $titik = '#2f6fe4';
            } else {
                $kunci = 'tersedia'; $label = 'Tersedia'; $badge = 'b-green'; $titik = '#34b27b';
            }
            $ringkas['total']++;
            $ringkas[$kunci]++;

            // timeline 24 jam
            $jam = [];
            for ($h = 0; $h < 24; $h++) {
                $a = $hari->copy()->setTime($h, 0);
                $z = $a->copy()->addHour();
                $b = $daftar->first(fn ($x) => $x->mulai_at < $z && $x->selesai_at > $a);
                $jam[] = [
                    'pakai' => (bool) $b,
                    'tip' => $b ? ($b->kode_booking . ' · ' . $b->pelanggan->nama . ' · ' . $b->mulai_at->format('H:i') . '–' . $b->selesai_at->format('H:i')) : '',
                ];
            }

            $zona[$pc->zona][] = [
                'kode' => $pc->kode_pc,
                'kunci' => $kunci,
                'label' => $label,
                'badge' => $badge,
                'titik' => $titik,
                'offline' => $pc->status !== 'tersedia',
                'sedang' => $sedang ? [
                    'pelanggan' => $sedang->pelanggan->nama,
                    'sampai' => $sedang->selesai_at->format('H:i'),
                    'url' => route('admin.booking.show', $sedang->id),
                ] : null,
                'berikut' => $berikut ? [
                    'pelanggan' => $berikut->pelanggan->nama,
                    'mulai' => $berikut->mulai_at->format('H:i'),
                    'url' => route('admin.booking.show', $berikut->id),
                ] : null,
                'jam' => $jam,
                'url_ubah' => route('admin.pc.status', $pc->id),
            ];
        }

        $jamOpsi = [];
        for ($h = 0; $h < 24; $h++) {
            $jamOpsi[] = str_pad($h, 2, '0', STR_PAD_LEFT);
        }

        return view('admin.pc.index', [
            'menuAktif' => 'admin.pc.index',
            'zona' => $zona,
            'ringkas' => $ringkas,
            'tglInput' => $hari->format('Y-m-d'),
            'tglLabel' => $hari->locale('id')->translatedFormat('l, d F Y'),
            'hariIni' => $hariIni,
            'jamPilih' => str_pad($jamDipilih, 2, '0', STR_PAD_LEFT),
            'momenLabel' => $momen->format('H:i'),
            'jamOpsi' => $jamOpsi,
            'urlKemarin' => route('admin.pc.index', ['tanggal' => $hari->copy()->subDay()->format('Y-m-d'), 'jam' => str_pad($jamDipilih, 2, '0', STR_PAD_LEFT)]),
            'urlBesok' => route('admin.pc.index', ['tanggal' => $hari->copy()->addDay()->format('Y-m-d'), 'jam' => str_pad($jamDipilih, 2, '0', STR_PAD_LEFT)]),
            'urlHariIni' => route('admin.pc.index'),
        ]);
    }

    /** Ubah PC menjadi offline (maintenance) atau tersedia kembali. */
    public function ubah(Request $request, Pc $pc)
    {
        $data = $request->validate(['aksi' => 'required|in:offline,tersedia']);

        if ($data['aksi'] === 'offline') {
            $ada = Booking::where('pc_id', $pc->id)
                ->whereIn('status', self::STATUS_AKTIF)
                ->where('selesai_at', '>', now())
                ->count();

            if ($ada > 0) {
                return back()->withErrors(['aksi' => "{$pc->kode_pc} masih punya {$ada} booking aktif/mendatang. Pindahkan atau selesaikan booking itu dulu sebelum dijadikan offline."]);
            }
        }

        $pc->update(['status' => $data['aksi']]);

        return back()->with('sukses', $pc->kode_pc . ($data['aksi'] === 'offline' ? ' dijadikan offline (maintenance).' : ' tersedia kembali.'));
    }
}