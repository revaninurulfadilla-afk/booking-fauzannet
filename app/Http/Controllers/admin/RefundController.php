<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    private function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    /** Daftar refund yang harus ditransfer admin ke rekening pelanggan. */
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['diproses', 'selesai', 'semua'], true) ? $request->query('status') : 'diproses';

        $hitung = Refund::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $tab = [];
        foreach (['diproses' => 'Perlu Diproses', 'selesai' => 'Selesai', 'semua' => 'Semua'] as $kunci => $label) {
            $tab[] = [
                'label' => $label,
                'jumlah' => $kunci === 'semua' ? (int) $hitung->sum() : (int) ($hitung[$kunci] ?? 0),
                'url' => route('admin.refund.index', ['status' => $kunci]),
                'aktif' => $kunci === $status,
            ];
        }

        $paged = Refund::with('pengajuan.booking.pelanggan')
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest('id')->paginate(10)->withQueryString();

        $baris = $paged->getCollection()->map(function ($r) {
            $p = $r->pengajuan;
            return [
                'id' => $r->id,
                'nomor' => 'REQ-' . $p->created_at->format('Y') . '-' . str_pad($p->id, 3, '0', STR_PAD_LEFT),
                'url_pengajuan' => route('admin.pengajuan.show', $p->id),
                'kode' => $p->booking->kode_booking,
                'pelanggan' => $p->booking->pelanggan->nama,
                'bank' => $p->tujuan_refund === 'saldo' ? 'Saldo Member' : $p->nama_bank,
                'rekening' => $p->tujuan_refund === 'saldo' ? $p->booking->pelanggan->id_member : $p->no_rekening,
                'atas_nama' => $p->tujuan_refund === 'saldo' ? $p->booking->pelanggan->nama : $p->atas_nama,
                'dibayar' => $this->rp($r->jumlah_dibayar),
                'potongan' => $this->rp($r->potongan),
                'refund' => $this->rp($r->jumlah_refund),
                'selesai' => $r->status === 'selesai',
                'status' => $r->status === 'selesai' ? 'Sudah dikembalikan' : 'Perlu diproses',
                'badge' => $r->status === 'selesai' ? 'b-green' : 'b-amber',
                'waktu' => $r->dikembalikan_at?->locale('id')->translatedFormat('d M Y, H:i'),
                'catatan' => $r->catatan,
                'url_selesai' => route('admin.refund.selesai', $r->id),
            ];
        })->all();

        return view('admin.refund.index', [
            'menuAktif' => 'admin.refund.index',
            'tab' => $tab,
            'baris' => $baris,
            'halaman' => [
                'sekarang' => $paged->currentPage(), 'terakhir' => $paged->lastPage(), 'total' => $paged->total(),
                'sebelumnya' => $paged->previousPageUrl(), 'berikutnya' => $paged->nextPageUrl(),
            ],
        ]);
    }

    /** Tandai: dana sudah ditransfer ke rekening pelanggan. */
    public function selesai(Request $request, Refund $refund)
    {
        abort_unless($refund->status === 'diproses', 404);
        $data = $request->validate(['catatan' => 'nullable|string|max:255']);

        $refund->update([
            'status' => 'selesai',
            'dikembalikan_at' => now(),
            'catatan' => $data['catatan'] ?? null,
        ]);

        return redirect()->route('admin.refund.index')->with('sukses', 'Refund ditandai sudah dikembalikan ke pelanggan.');
    }
}