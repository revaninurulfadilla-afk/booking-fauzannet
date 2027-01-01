<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private const TIPE = ['Reguler', 'Prioritas', 'Member'];

    private function rp(int|float $n): string
    {
        return 'Rp ' . number_format($n, 0, ',', '.');
    }

    /** Daftar kategori layanan + formulir ubah tarif dan tambah kategori. */
    public function index()
    {
        $jumlah = Booking::selectRaw('kategori_layanan_id, COUNT(*) as n')
            ->groupBy('kategori_layanan_id')->pluck('n', 'kategori_layanan_id');

        $daftar = KategoriLayanan::orderByDesc('aktif')->orderBy('tipe')->orderByDesc('tarif_per_jam')->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'nama' => $k->nama,
                'tipe' => $k->tipe,
                'badge_tipe' => $k->tipe === 'Prioritas' ? 'b-amber' : ($k->tipe === 'Member' ? 'b-green' : 'b-blue'),
                'deskripsi' => $k->deskripsi,
                'tarif' => (int) $k->tarif_per_jam,
                'tarif_label' => $this->rp($k->tarif_per_jam) . '/jam',
                'aktif' => (bool) $k->aktif,
                'jumlah_booking' => (int) ($jumlah[$k->id] ?? 0),
                'url_ubah' => route('admin.kategori.update', $k->id),
            ])->all();

        return view('admin.kategori.index', [
            'menuAktif' => 'admin.kategori.index',
            'daftar' => $daftar,
            'tipeOpsi' => self::TIPE,
            'urlTambah' => route('admin.kategori.store'),
        ]);
    }

    /** Menambah kategori layanan baru. */
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan() + [
            'tipe' => ['required', Rule::in(self::TIPE)],
        ], $this->pesan(), $this->nama());

        $slug = Str::slug($data['nama']) ?: 'kategori';
        $dasar = $slug;
        $i = 2;
        while (KategoriLayanan::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        KategoriLayanan::create([
            'slug' => $slug,
            'nama' => trim($data['nama']),
            'tipe' => $data['tipe'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'tarif_per_jam' => (int) $data['tarif_per_jam'],
            'aktif' => (bool) $data['aktif'],
        ]);

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori "' . trim($data['nama']) . '" berhasil ditambahkan.');
    }

    /** Mengubah nama, deskripsi, tarif, dan status aktif sebuah kategori (jenis tipe tidak diubah). */
    public function update(Request $request, KategoriLayanan $kategori)
    {
        $data = $request->validate($this->aturan($kategori->id), $this->pesan(), $this->nama());

        if (!$data['aktif'] && KategoriLayanan::where('aktif', true)->where('id', '!=', $kategori->id)->doesntExist()) {
            return back()->withInput()->withErrors(['aktif' => 'Minimal satu kategori harus aktif agar pelanggan tetap bisa melakukan booking.']);
        }

        $kategori->update([
            'nama' => trim($data['nama']),
            'deskripsi' => $data['deskripsi'] ?? null,
            'tarif_per_jam' => (int) $data['tarif_per_jam'],
            'aktif' => (bool) $data['aktif'],
        ]);

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori "' . $kategori->nama . '" berhasil diperbarui. Perubahan tarif berlaku untuk booking baru.');
    }

    private function aturan(?int $abaikanId = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_layanan', 'nama')->ignore($abaikanId)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'tarif_per_jam' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'aktif' => ['required', 'boolean'],
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'nama.unique' => 'Nama kategori sudah dipakai.',
            'max' => ':attribute terlalu panjang.',
            'integer' => ':attribute harus berupa angka bulat.',
            'tarif_per_jam.min' => 'Tarif per jam minimal Rp 1.000.',
            'tarif_per_jam.max' => 'Tarif per jam terlalu besar.',
            'in' => ':attribute tidak valid.',
        ];
    }

    private function nama(): array
    {
        return ['nama' => 'Nama kategori', 'deskripsi' => 'Deskripsi', 'tarif_per_jam' => 'Tarif per jam', 'aktif' => 'Status', 'tipe' => 'Tipe'];
    }
}