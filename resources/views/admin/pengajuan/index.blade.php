@extends('layouts.panel')
@section('title', $judul)

@section('content')
  <div class="px-1">
    <h1 class="font-display text-[26px] leading-9 font-bold">{{ $judul }}</h1>
    <p class="redup text-[15px]">{{ $keterangan }}</p>
  </div>

  {{-- Tab status --}}
  <nav class="n-raised-sm rounded-2xl p-2 flex flex-wrap gap-1" aria-label="Filter status">
    @foreach ($tab as $t)
      <a href="{{ $t['url'] }}" class="tab {{ $t['aktif'] ? 'aktif' : '' }}" @if($t['aktif']) aria-current="page" @endif>
        {{ $t['label'] }} <span class="jml">{{ $t['jumlah'] }}</span>
      </a>
    @endforeach
  </nav>

  <section class="n-raised n-card" aria-label="Daftar pengajuan">
    @if (count($baris) === 0)
      <div class="text-center py-12">
        <span class="material-symbols-outlined text-[48px] redup" aria-hidden="true">inbox</span>
        <p class="font-bold mt-2">Belum ada pengajuan di sini</p>
        <p class="redup text-[14px]">Pengajuan dari pelanggan akan muncul otomatis.</p>
      </div>
    @else
      <div class="baris-kepala kol-daftar">
        <span>Nomor / Booking</span><span>Pelanggan</span><span>Detail</span><span>Diajukan</span><span>Status</span><span></span>
      </div>
      @foreach ($baris as $b)
        <div class="baris kol-daftar">
          <div>
            <span class="sel-label">Nomor</span>
            <p class="font-bold">{{ $b['nomor'] }}</p>
            <p class="text-[12px] redup kode">{{ $b['kode'] }}</p>
          </div>
          <div>
            <span class="sel-label">Pelanggan</span>
            <p class="font-semibold">{{ $b['pelanggan'] }}</p>
            <p class="text-[12px] redup">{{ $b['layanan'] }}</p>
          </div>
          <div class="col-span-2 md:col-span-1">
            <span class="sel-label">{{ $b['info_label'] }}</span>
            <p class="break-words">{{ $b['info'] }}</p>
            @if ($b['potongan'])<p class="text-[12px] redup">{{ $b['potongan'] }}</p>@endif
          </div>
          <div>
            <span class="sel-label">Diajukan</span>
            <p>{{ $b['tanggal'] }}</p>
          </div>
          <div>
            <span class="sel-label">Status</span>
            <span class="badge {{ $b['badge'] }}">{{ $b['status'] }}</span>
          </div>
          <div class="col-span-2 md:col-span-1">
            <a href="{{ $b['url'] }}" class="btn-n {{ $b['menunggu'] ? 'btn-utama' : '' }} w-full md:w-auto">{{ $b['menunggu'] ? 'Tinjau' : 'Lihat' }}</a>
          </div>
        </div>
      @endforeach

      @if ($halaman['terakhir'] > 1)
        <div class="flex items-center justify-between gap-3 mt-5">
          <p class="text-[13px] redup">Halaman {{ $halaman['sekarang'] }} dari {{ $halaman['terakhir'] }} · {{ $halaman['total'] }} data</p>
          <div class="flex gap-2">
            @if ($halaman['sebelumnya'])<a href="{{ $halaman['sebelumnya'] }}" class="btn-n">Sebelumnya</a>@endif
            @if ($halaman['berikutnya'])<a href="{{ $halaman['berikutnya'] }}" class="btn-n">Berikutnya</a>@endif
          </div>
        </div>
      @endif
    @endif
  </section>
@endsection