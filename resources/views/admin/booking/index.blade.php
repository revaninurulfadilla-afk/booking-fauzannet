@extends('layouts.panel')
@section('title', 'Booking')

@section('content')
  <div class="px-1">
    <h1 class="font-display text-[26px] leading-9 font-bold">Data Booking</h1>
    <p class="redup text-[15px]">Semua booking pelanggan. Cari berdasarkan kode, nama, atau nomor HP.</p>
  </div>

  <nav class="n-raised-sm rounded-2xl p-2 flex flex-wrap gap-1" aria-label="Filter status">
    @foreach ($tab as $t)
      <a href="{{ $t['url'] }}" class="tab {{ $t['aktif'] ? 'aktif' : '' }}" @if($t['aktif']) aria-current="page" @endif>
        {{ $t['label'] }} <span class="jml">{{ $t['jumlah'] }}</span>
      </a>
    @endforeach
  </nav>

  <form method="GET" action="{{ route('admin.booking.index') }}" class="n-raised-sm rounded-2xl p-4 grid grid-cols-1 md:grid-cols-[1fr_200px_auto] gap-3 items-end">
    <input type="hidden" name="status" value="{{ $status }}">
    <div>
      <label for="q" class="text-[12px] font-bold uppercase tracking-wide redup">Cari</label>
      <input id="q" type="text" name="q" value="{{ $q }}" class="n-field mt-1" placeholder="Kode booking, nama, atau no. HP">
    </div>
    <div>
      <label for="tanggal" class="text-[12px] font-bold uppercase tracking-wide redup">Tanggal main</label>
      <input id="tanggal" type="date" name="tanggal" value="{{ $tglFilter }}" class="n-field mt-1">
    </div>
    <div class="flex gap-2">
      <button type="submit" class="btn-n btn-utama"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span> Cari</button>
      @if ($q !== '' || $tglFilter)
        <a href="{{ route('admin.booking.index', ['status' => $status]) }}" class="btn-n">Reset</a>
      @endif
    </div>
  </form>

  <section class="n-raised n-card" aria-label="Daftar booking">
    @if (count($baris) === 0)
      <div class="text-center py-12">
        <span class="material-symbols-outlined text-[48px] redup" aria-hidden="true">event_busy</span>
        <p class="font-bold mt-2">Tidak ada booking yang cocok</p>
        <p class="redup text-[14px]">Coba ganti tab status atau kata pencarian.</p>
      </div>
    @else
      <div class="baris-kepala kol-booking">
        <span>Booking</span><span>Layanan / PC</span><span>Jadwal</span><span>Status</span><span></span>
      </div>
      @foreach ($baris as $b)
        <div class="baris kol-booking">
          <div>
            <span class="sel-label">Booking</span>
            <p class="font-bold kode">{{ $b['kode'] }}</p>
            <p class="text-[13px]">{{ $b['pelanggan'] }}</p>
            <p class="text-[12px] redup">{{ $b['hp'] }}</p>
          </div>
          <div>
            <span class="sel-label">Layanan / PC</span>
            <p class="font-semibold">{{ $b['layanan'] }}</p>
            <p class="text-[12px] redup">{{ $b['pc'] }}</p>
          </div>
          <div class="col-span-2 md:col-span-1">
            <span class="sel-label">Jadwal</span>
            <p>{{ $b['jadwal'] }}</p>
          </div>
          <div>
            <span class="sel-label">Status</span>
            <span class="badge {{ $b['badge'] }}">{{ $b['status'] }}</span>
            <p class="text-[12px] redup mt-1">{{ $b['total'] }}</p>
          </div>
          <div class="col-span-2 md:col-span-1">
            <a href="{{ $b['url'] }}" class="btn-n w-full md:w-auto">Detail</a>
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