@extends('layouts.panel')
@section('title', 'Profil Saya')

@section('content')
  <div class="px-1">
    <a href="{{ $urlBeranda }}" class="inline-flex items-center gap-1 text-[14px] font-semibold redup hover:underline">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span> Kembali ke dashboard
    </a>
    <h1 class="font-display text-[26px] leading-9 font-bold mt-1">Profil Saya</h1>
    <p class="redup text-[15px]">Atur nama dan password akun kamu.</p>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    <div class="flex flex-col gap-5">
      <section class="n-raised n-card" aria-labelledby="h-akun">
        <h2 id="h-akun" class="judul-kartu mb-2">Informasi Akun</h2>
        <div class="info-baris"><span class="k">Nama</span><span class="v">{{ $akun['nama'] }}</span></div>
        <div class="info-baris"><span class="k">Username</span><span class="v">{{ $akun['username'] }}</span></div>
        <div class="info-baris"><span class="k">Peran</span><span class="v">{{ $akun['peran'] }}</span></div>
        @if ($akun['dibuat'])
          <div class="info-baris"><span class="k">Akun dibuat</span><span class="v">{{ $akun['dibuat'] }}</span></div>
        @endif
      </section>

      <section class="n-raised n-card" aria-labelledby="h-nama">
        <h2 id="h-nama" class="judul-kartu mb-3">Ubah Nama</h2>
        <form method="POST" action="{{ route('profil.nama') }}" class="flex flex-col gap-3">
          @csrf
          <label for="nama" class="text-[12px] font-bold uppercase tracking-wide redup">Nama lengkap</label>
          <input id="nama" type="text" name="nama" value="{{ old('nama', $akun['nama']) }}" maxlength="100" required class="n-field">
          <button type="submit" class="btn-n btn-utama self-start">Simpan nama</button>
        </form>
      </section>
    </div>

    <section class="n-raised n-card self-start" aria-labelledby="h-pass">
      <h2 id="h-pass" class="judul-kartu mb-1">Ganti Password</h2>
      <p class="redup text-[14px] mb-3">Gunakan password yang sulit ditebak, minimal 6 karakter.</p>
      <form method="POST" action="{{ route('profil.password') }}" class="flex flex-col gap-3">
        @csrf
        <label for="password_lama" class="text-[12px] font-bold uppercase tracking-wide redup">Password lama</label>
        <input id="password_lama" type="password" name="password_lama" autocomplete="current-password" required class="n-field" style="padding-right:14px">

        <label for="password_baru" class="text-[12px] font-bold uppercase tracking-wide redup mt-1">Password baru</label>
        <input id="password_baru" type="password" name="password_baru" autocomplete="new-password" minlength="6" required class="n-field">

        <label for="password_baru_confirmation" class="text-[12px] font-bold uppercase tracking-wide redup mt-1">Ulangi password baru</label>
        <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" autocomplete="new-password" minlength="6" required class="n-field">

        <button type="submit" class="btn-n btn-utama self-start mt-2">Ganti password</button>
      </form>
    </section>
  </div>
@endsection