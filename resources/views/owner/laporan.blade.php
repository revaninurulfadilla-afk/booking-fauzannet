@extends('layouts.panel')
@section('title', 'Laporan')

@section('content')
@php
  $kartu = [
    ['Pendapatan Kotor', $stat['pendapatan'], 'pembayaran berhasil', 'payments', 'blue'],
    ['Refund Dikembalikan', $stat['refund'], 'sudah ditransfer ke pelanggan', 'undo', 'rose'],
    ['Pendapatan Bersih', $stat['bersih'], 'kotor dikurangi refund', 'account_balance_wallet', 'green'],
    ['Booking Dibayar', $stat['booking'], 'rata-rata ' . $stat['rata'] . ' / booking', 'event_available', 'amber'],
  ];
  $gLabel = $grafikLabel;
  $gData = $grafikData;
  $adaData = array_sum($grafikData) > 0;
@endphp

  <div class="px-1">
    <h1 class="font-display text-[26px] leading-9 font-bold">Laporan</h1>
    <p class="redup text-[15px]">Periode <strong>{{ $rentangLabel }}</strong></p>
  </div>

  {{-- Pilih periode --}}
  <form method="GET" action="{{ route('owner.laporan') }}" class="n-raised-sm rounded-2xl p-4 flex flex-col gap-3">
    <div class="flex flex-wrap gap-1" role="group" aria-label="Periode cepat">
      @foreach ($periode as $p)
        <a href="{{ $p['url'] }}" class="tab {{ $p['aktif'] ? 'aktif' : '' }}" @if($p['aktif']) aria-current="true" @endif>{{ $p['label'] }}</a>
      @endforeach
    </div>
    <div class="flex flex-wrap items-end gap-3">
      <div>
        <label for="dari" class="text-[12px] font-bold uppercase tracking-wide redup">Dari tanggal</label>
        <input id="dari" type="date" name="dari" value="{{ $dariInput }}" class="n-field mt-1" style="min-width:180px">
      </div>
      <div>
        <label for="sampai" class="text-[12px] font-bold uppercase tracking-wide redup">Sampai tanggal</label>
        <input id="sampai" type="date" name="sampai" value="{{ $sampaiInput }}" class="n-field mt-1" style="min-width:180px">
      </div>
      <button type="submit" class="btn-n btn-utama"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span> Tampilkan</button>
      <div class="flex flex-wrap gap-2 sm:ml-auto">
        <a href="{{ $urlPdf }}" class="btn-n"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">picture_as_pdf</span> Unduh PDF</a>
        <a href="{{ $urlCsv }}" class="btn-n"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">download</span> Unduh CSV</a>
      </div>
    </div>
  </form>

  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5" aria-label="Ringkasan">
    @foreach ($kartu as [$label, $nilai, $ket, $ikon, $warna])
      <div class="n-raised n-card tint-{{ $warna }} flex items-center gap-4">
        <span class="ikon-tile ikon-{{ $warna }}"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $ikon }}</span></span>
        <div class="leading-tight min-w-0">
          <p class="text-[13px] font-semibold redup">{{ $label }}</p>
          <p class="font-display text-[22px] font-bold leading-8 whitespace-nowrap">{{ $nilai }}</p>
          <p class="text-[12px] redup">{{ $ket }}</p>
        </div>
      </div>
    @endforeach
  </section>

  @if ($stat['refund_proses'] !== 'Rp 0')
    <div class="n-raised-sm rounded-2xl px-5 py-3 flex items-start gap-3 text-[14px] font-semibold" style="color:#6f4a00">
      <span class="material-symbols-outlined text-[22px]" aria-hidden="true">hourglass_top</span>
      <span>Masih ada refund sebesar {{ $stat['refund_proses'] }} yang belum ditransfer. Jumlah ini belum dikurangkan dari pendapatan bersih.</span>
    </div>
  @endif

  {{-- Grafik --}}
  <section class="n-raised n-card" aria-labelledby="h-grafik">
    <h2 id="h-grafik" class="judul-kartu mb-1">Pendapatan {{ $perBulan ? 'per Bulan' : 'per Hari' }}</h2>
    <p class="text-[13px] redup mb-3">Total pembayaran berhasil pada periode ini.</p>
    @if ($adaData)
      <div style="height:260px"><canvas id="grafik-laporan" role="img" aria-label="Grafik pendapatan periode {{ $rentangLabel }}"></canvas></div>
    @else
      <div class="daftar-item redup text-[14px]">Belum ada pembayaran pada periode ini.</div>
    @endif
  </section>

  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    <section class="n-raised n-card" aria-labelledby="h-layanan">
      <h2 id="h-layanan" class="judul-kartu mb-3">Per Layanan</h2>
      @forelse ($layanan as $l)
        <div class="mb-4 last:mb-0">
          <div class="flex items-center justify-between gap-3 text-[14px]">
            <span class="font-semibold">{{ $l['nama'] }}</span>
            <span class="font-bold">{{ $l['total'] }}</span>
          </div>
          <div class="trek my-1.5"><div class="isi" style="width: {{ max($l['persen'], 2) }}%"></div></div>
          <p class="text-[12px] redup">{{ $l['jumlah'] }} booking · {{ $l['persen'] }}% dari pendapatan</p>
        </div>
      @empty
        <div class="daftar-item redup text-[14px]">Belum ada data.</div>
      @endforelse
    </section>

    <div class="flex flex-col gap-5">
      <section class="n-raised n-card" aria-labelledby="h-metode">
        <h2 id="h-metode" class="judul-kartu mb-2">Metode Pembayaran</h2>
        @forelse ($metode as $m)
          <div class="info-baris"><span class="k">{{ $m['nama'] }} · {{ $m['jumlah'] }} transaksi</span><span class="v">{{ $m['total'] }}</span></div>
        @empty
          <p class="redup text-[14px]">Belum ada data.</p>
        @endforelse
      </section>

      <section class="n-raised n-card" aria-labelledby="h-status">
        <h2 id="h-status" class="judul-kartu mb-2">Status Booking</h2>
        <p class="text-[12px] redup mb-1">Booking yang dibuat pada periode ini.</p>
        @foreach ($statusBooking as $s)
          <div class="info-baris"><span class="k">{{ $s['label'] }}</span><span class="v">{{ $s['jumlah'] }}</span></div>
        @endforeach
      </section>
    </div>
  </div>

  {{-- Daftar transaksi --}}
  <section class="n-raised n-card" aria-labelledby="h-transaksi">
    <h2 id="h-transaksi" class="judul-kartu mb-4">Daftar Transaksi</h2>
    @if (count($transaksi) === 0)
      <div class="daftar-item redup text-[14px]">Belum ada transaksi pada periode ini.</div>
    @else
      <div class="baris-kepala kol-booking">
        <span>Kode</span><span>Pelanggan</span><span>Layanan</span><span>Metode</span><span>Jumlah</span>
      </div>
      @foreach ($transaksi as $t)
        <div class="baris kol-booking">
          <div><span class="sel-label">Kode</span><p class="font-bold kode">{{ $t['kode'] }}</p><p class="text-[12px] redup">{{ $t['waktu'] }}</p></div>
          <div><span class="sel-label">Pelanggan</span>{{ $t['pelanggan'] }}</div>
          <div><span class="sel-label">Layanan</span>{{ $t['layanan'] }}</div>
          <div><span class="sel-label">Metode</span>{{ $t['metode'] }}</div>
          <div><span class="sel-label">Jumlah</span><span class="font-bold">{{ $t['jumlah'] }}</span></div>
        </div>
      @endforeach

      @if ($halaman['terakhir'] > 1)
        <div class="flex items-center justify-between gap-3 mt-5">
          <p class="text-[13px] redup">Halaman {{ $halaman['sekarang'] }} dari {{ $halaman['terakhir'] }} · {{ $halaman['total'] }} transaksi</p>
          <div class="flex gap-2">
            @if ($halaman['sebelumnya'])<a href="{{ $halaman['sebelumnya'] }}" class="btn-n">Sebelumnya</a>@endif
            @if ($halaman['berikutnya'])<a href="{{ $halaman['berikutnya'] }}" class="btn-n">Berikutnya</a>@endif
          </div>
        </div>
      @endif
    @endif
  </section>
@endsection

@push('scripts')
@if ($adaData)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  if (!window.Chart) return;
  Chart.defaults.font.family = '"Reddit Sans", sans-serif';
  Chart.defaults.color = '#566580';
  function rp(v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); }
  function singkat(v) { return v >= 1000000 ? (v / 1000000) + ' jt' : (v >= 1000 ? (v / 1000) + ' rb' : v); }
  new Chart(document.getElementById('grafik-laporan'), {
    type: 'bar',
    data: { labels: @json($gLabel), datasets: [{ data: @json($gData), backgroundColor: '#2f6fe4', borderRadius: 8, maxBarThickness: 32 }] },
    options: { responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return rp(c.parsed.y); } } } },
      scales: { y: { beginAtZero: true, ticks: { callback: singkat }, grid: { color: 'rgba(86,101,128,.15)' } }, x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true } } } }
  });
})();
</script>
@endif
@endpush