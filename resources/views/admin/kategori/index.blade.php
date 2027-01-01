@extends('layouts.panel')
@section('title', 'Kategori dan Tarif')

@section('content')
  <div class="px-1">
    <h1 class="font-display text-[26px] leading-9 font-bold">Kategori &amp; Tarif</h1>
    <p class="redup text-[15px]">Atur kategori layanan dan tarif per jam yang tampil di halaman booking pelanggan.</p>
  </div>

  {{-- Tambah kategori baru --}}
  <details class="n-raised n-card" @if (old('form_id') === 'baru') open @endif>
    <summary class="flex items-center gap-3 cursor-pointer font-bold text-[16px] list-none">
      <span class="material-symbols-outlined text-[24px]" style="color:#2f6fe4" aria-hidden="true">add_circle</span>
      Tambah kategori baru
    </summary>
    <form method="POST" action="{{ $urlTambah }}" class="mt-5 grid grid-cols-1 md:grid-cols-6 gap-4">
      @csrf
      <input type="hidden" name="form_id" value="baru">
      @php $baru = old('form_id') === 'baru'; @endphp
      <div class="md:col-span-3">
        <label for="baru-nama" class="text-[12px] uppercase tracking-wide font-bold redup">Nama kategori</label>
        <input id="baru-nama" type="text" name="nama" maxlength="100" required class="n-field mt-1" value="{{ $baru ? old('nama') : '' }}" placeholder="mis. Paket Pelajar">
      </div>
      <div class="md:col-span-2">
        <label for="baru-tipe" class="text-[12px] uppercase tracking-wide font-bold redup">Tipe</label>
        <select id="baru-tipe" name="tipe" class="n-field mt-1">
          @foreach ($tipeOpsi as $t)
            <option value="{{ $t }}" @selected($baru && old('tipe') === $t)>{{ $t }}</option>
          @endforeach
        </select>
      </div>
      <div class="md:col-span-3">
        <label for="baru-tarif" class="text-[12px] uppercase tracking-wide font-bold redup">Tarif per jam (Rp)</label>
        <input id="baru-tarif" type="number" name="tarif_per_jam" min="1000" max="10000000" step="500" required class="n-field mt-1" value="{{ $baru ? old('tarif_per_jam') : '' }}" placeholder="6000">
      </div>
      <div class="md:col-span-3 flex items-end">
        <label class="flex items-center gap-3 font-semibold text-[14px] cursor-pointer pb-3">
          <input type="hidden" name="aktif" value="0">
          <input type="checkbox" name="aktif" value="1" @checked(!$baru || old('aktif', '1') === '1') class="w-5 h-5">
          Tampilkan di halaman booking
        </label>
      </div>
      <div class="md:col-span-6">
        <label for="baru-desk" class="text-[12px] uppercase tracking-wide font-bold redup">Deskripsi (opsional)</label>
        <textarea id="baru-desk" name="deskripsi" rows="2" maxlength="500" class="n-field mt-1" placeholder="Keterangan singkat layanan">{{ $baru ? old('deskripsi') : '' }}</textarea>
      </div>
      <div class="md:col-span-6">
        <button type="submit" class="btn-n btn-utama"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span> Simpan kategori</button>
      </div>
    </form>
  </details>

  {{-- Daftar kategori --}}
  <section class="flex flex-col gap-4" aria-label="Daftar kategori layanan">
    @foreach ($daftar as $k)
      @php $pakai = (string) old('form_id') === (string) $k['id']; @endphp
      <article class="n-raised n-card">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <p class="font-bold text-[17px]">{{ $k['nama'] }}</p>
            <p class="text-[13px] redup">Tarif saat ini {{ $k['tarif_label'] }} · {{ $k['jumlah_booking'] }} booking tercatat</p>
          </div>
          <div class="flex gap-2">
            <span class="badge {{ $k['badge_tipe'] }}">{{ $k['tipe'] }}</span>
            <span class="badge {{ $k['aktif'] ? 'b-green' : 'b-gray' }}">{{ $k['aktif'] ? 'Aktif' : 'Nonaktif' }}</span>
          </div>
        </div>

        <form method="POST" action="{{ $k['url_ubah'] }}" class="mt-4 grid grid-cols-1 md:grid-cols-6 gap-4">
          @csrf
          <input type="hidden" name="form_id" value="{{ $k['id'] }}">
          <div class="md:col-span-3">
            <label for="nama-{{ $k['id'] }}" class="text-[12px] uppercase tracking-wide font-bold redup">Nama kategori</label>
            <input id="nama-{{ $k['id'] }}" type="text" name="nama" maxlength="100" required class="n-field mt-1" value="{{ $pakai ? old('nama') : $k['nama'] }}">
          </div>
          <div class="md:col-span-2">
            <label for="tarif-{{ $k['id'] }}" class="text-[12px] uppercase tracking-wide font-bold redup">Tarif per jam (Rp)</label>
            <input id="tarif-{{ $k['id'] }}" type="number" name="tarif_per_jam" min="1000" max="10000000" step="500" required class="n-field mt-1" value="{{ $pakai ? old('tarif_per_jam') : $k['tarif'] }}">
          </div>
          <div class="md:col-span-1 flex items-end">
            <label class="flex items-center gap-3 font-semibold text-[14px] cursor-pointer pb-3">
              <input type="hidden" name="aktif" value="0">
              <input type="checkbox" name="aktif" value="1" @checked($pakai ? old('aktif') === '1' : $k['aktif']) class="w-5 h-5">
              Aktif
            </label>
          </div>
          <div class="md:col-span-6">
            <label for="desk-{{ $k['id'] }}" class="text-[12px] uppercase tracking-wide font-bold redup">Deskripsi</label>
            <textarea id="desk-{{ $k['id'] }}" name="deskripsi" rows="2" maxlength="500" class="n-field mt-1">{{ $pakai ? old('deskripsi') : $k['deskripsi'] }}</textarea>
          </div>
          <div class="md:col-span-6 flex flex-wrap items-center gap-4">
            <button type="submit" class="btn-n btn-utama"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">save</span> Simpan perubahan</button>
            @if ($k['tipe'] === 'Member')
              <p class="text-[13px] redup">Tipe Member: uang muka tiap booking diatur sistem (Rp 6.000 dari saldo); tarif ini menjadi acuan tarif per jam bermain.</p>
            @endif
          </div>
        </form>
      </article>
    @endforeach

    <p class="text-[13px] redup px-1">
      Kategori tidak dihapus agar riwayat booking tetap utuh. Untuk menyembunyikan kategori dari pelanggan, matikan status <strong>Aktif</strong>.
      Perubahan tarif hanya berlaku untuk booking baru; booking yang sudah dibuat tetap memakai tarif saat dipesan.
    </p>
  </section>
@endsection