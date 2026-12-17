@extends('layouts.panel')
@section('title', 'Status PC')

@section('content')
<style>
  .tl-gulir { overflow-x: auto; padding-bottom: 6px; }
  .tl { min-width: 760px; display: grid; grid-template-columns: 74px repeat(24, minmax(0, 1fr)); gap: 3px; align-items: center; }
  .tl-jam { font-size: 10px; text-align: center; color: var(--mute); font-weight: 700; }
  .tl-jam.pilih { color: var(--blue-d); }
  .tl-pc { font-size: 13px; font-weight: 700; }
  .tl-sel { height: 22px; border-radius: 6px; box-shadow: inset 2px 2px 4px var(--sd), inset -2px -2px 4px var(--sl); }
  .tl-sel.pakai { background: linear-gradient(145deg, #5a98fb, #2f6fe4); box-shadow: none; }
  .tl-sel.off { background: #cfd6e3; box-shadow: none; }
  .tl-sel.pilih { outline: 2px solid #f0b429; outline-offset: 1px; }
</style>

  <div class="flex flex-wrap items-end justify-between gap-3 px-1">
    <div>
      <h1 class="font-display text-[26px] leading-9 font-bold">Status PC</h1>
      <p class="redup text-[15px]">Kondisi PC pada <strong>{{ $tglLabel }}, pukul {{ $momenLabel }}</strong></p>
    </div>
  </div>

  {{-- Pilih tanggal & jam --}}
  <form method="GET" action="{{ route('admin.pc.index') }}" class="n-raised-sm rounded-2xl p-4 flex flex-wrap items-end gap-3">
    <a href="{{ $urlKemarin }}" class="btn-n !px-3" aria-label="Hari sebelumnya"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span></a>
    <div>
      <label for="tanggal" class="text-[12px] font-bold uppercase tracking-wide redup">Tanggal</label>
      <input id="tanggal" type="date" name="tanggal" value="{{ $tglInput }}" class="n-field mt-1" style="min-width:180px">
    </div>
    <div>
      <label for="jam" class="text-[12px] font-bold uppercase tracking-wide redup">Jam</label>
      <select id="jam" name="jam" class="n-field mt-1" style="min-width:110px">
        @foreach ($jamOpsi as $j)
          <option value="{{ $j }}" @if($j === $jamPilih) selected @endif>{{ $j }}:00</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn-n btn-utama"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span> Lihat</button>
    <a href="{{ $urlBesok }}" class="btn-n !px-3" aria-label="Hari berikutnya"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span></a>
    @unless ($hariIni)
      <a href="{{ $urlHariIni }}" class="btn-n">Kembali ke sekarang</a>
    @endunless
  </form>

  <section class="grid grid-cols-2 xl:grid-cols-4 gap-5" aria-label="Ringkasan PC">
    @foreach ([['Total PC', $ringkas['total'], 'computer', 'blue'], ['Tersedia', $ringkas['tersedia'], 'check_circle', 'green'], ['Digunakan', $ringkas['digunakan'], 'sports_esports', 'amber'], ['Offline', $ringkas['offline'], 'build', 'rose']] as [$label, $nilai, $ikon, $warna])
      <div class="n-raised n-card tint-{{ $warna }} flex items-center gap-4">
        <span class="ikon-tile ikon-{{ $warna }}"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $ikon }}</span></span>
        <div class="leading-tight">
          <p class="text-[13px] font-semibold redup">{{ $label }}</p>
          <p class="font-display text-[32px] font-bold leading-[40px]">{{ $nilai }}</p>
        </div>
      </div>
    @endforeach
  </section>

  @forelse ($zona as $namaZona => $daftar)
    <section class="n-raised n-card" aria-labelledby="zona-{{ $loop->index }}">
      <h2 id="zona-{{ $loop->index }}" class="judul-kartu mb-4">{{ $namaZona }} <span class="redup text-[14px] font-normal">· {{ count($daftar) }} PC</span></h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 2xl:grid-cols-4 gap-4">
        @foreach ($daftar as $pc)
          <article class="daftar-item flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
              <p class="font-display text-[18px] font-bold flex items-center gap-2">
                <span class="inline-block w-3 h-3 rounded-full" style="background: {{ $pc['titik'] }}" aria-hidden="true"></span>{{ $pc['kode'] }}
              </p>
              <span class="badge {{ $pc['badge'] }}">{{ $pc['label'] }}</span>
            </div>

            <div class="text-[13px] min-h-[58px]">
              @if ($pc['sedang'])
                <p><span class="redup">Dipakai:</span> <a class="font-semibold underline" href="{{ $pc['sedang']['url'] }}">{{ $pc['sedang']['pelanggan'] }}</a> sampai {{ $pc['sedang']['sampai'] }}</p>
              @elseif ($pc['offline'])
                <p class="redup">Sedang maintenance, tidak bisa dibooking.</p>
              @else
                <p class="redup">Kosong pada jam ini.</p>
              @endif
              @if ($pc['berikut'])
                <p class="mt-1"><span class="redup">Berikutnya:</span> <a class="font-semibold underline" href="{{ $pc['berikut']['url'] }}">{{ $pc['berikut']['pelanggan'] }}</a>, jam {{ $pc['berikut']['mulai'] }}</p>
              @endif
            </div>

            <form method="POST" action="{{ $pc['url_ubah'] }}" onsubmit="return confirm('{{ $pc['offline'] ? 'Aktifkan' : 'Jadikan offline' }} {{ $pc['kode'] }}?');">
              @csrf
              <input type="hidden" name="aksi" value="{{ $pc['offline'] ? 'tersedia' : 'offline' }}">
              <button type="submit" class="btn-n w-full text-[13px] {{ $pc['offline'] ? 'btn-utama' : '' }}">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $pc['offline'] ? 'power_settings_new' : 'build' }}</span>
                {{ $pc['offline'] ? 'Aktifkan kembali' : 'Jadikan offline' }}
              </button>
            </form>
          </article>
        @endforeach
      </div>

      {{-- Timeline 24 jam --}}
      <h3 class="font-bold text-[15px] mt-6 mb-2">Jadwal 24 jam · {{ $tglLabel }}</h3>
      <div class="tl-gulir">
        <div class="tl" role="table" aria-label="Jadwal pemakaian PC {{ $namaZona }}">
          <span></span>
          @foreach ($jamOpsi as $j)
            <span class="tl-jam {{ $j === $jamPilih ? 'pilih' : '' }}">{{ $j }}</span>
          @endforeach
          @foreach ($daftar as $pc)
            <span class="tl-pc">{{ $pc['kode'] }}</span>
            @foreach ($pc['jam'] as $i => $c)
              <span class="tl-sel {{ $pc['offline'] ? 'off' : ($c['pakai'] ? 'pakai' : '') }} {{ str_pad($i, 2, '0', STR_PAD_LEFT) === $jamPilih ? 'pilih' : '' }}"
                    @if($c['pakai']) title="{{ $c['tip'] }}" @endif></span>
            @endforeach
          @endforeach
        </div>
      </div>
      <div class="flex flex-wrap gap-4 mt-3 text-[12px] redup">
        <span class="inline-flex items-center gap-1"><span class="tl-sel pakai inline-block w-4 h-3"></span> Dipakai</span>
        <span class="inline-flex items-center gap-1"><span class="tl-sel inline-block w-4 h-3"></span> Kosong</span>
        <span class="inline-flex items-center gap-1"><span class="tl-sel off inline-block w-4 h-3"></span> Offline</span>
        <span>Arahkan kursor ke kotak biru untuk melihat siapa pemakainya.</span>
      </div>
    </section>
  @empty
    <div class="n-raised n-card text-center py-12">
      <p class="font-bold">Belum ada data PC</p>
      <p class="redup text-[14px]">Jalankan seeder atau tambahkan PC di database.</p>
    </div>
  @endforelse
@endsection