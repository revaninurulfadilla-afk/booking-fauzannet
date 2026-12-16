@extends('layouts.panel')
@section('title', 'Dashboard Owner')

@section('content')
@php
  $kartu = [
    ['Pendapatan Bulan Ini', $stat['pendapatan'], 'dari pembayaran berhasil', 'account_balance_wallet', 'blue'],
    ['Booking Berbayar', $stat['booking'], 'booking bulan ini', 'confirmation_number', 'green'],
    ['Refund Dikembalikan', $stat['refund'], 'bulan ini', 'undo', 'rose'],
    ['Pendapatan Bersih', $stat['bersih'], 'setelah refund', 'savings', 'amber'],
  ];
  $warnaDonat = ['#2f6fe4', '#34b27b', '#f0b429', '#e5627a', '#8b7cf6'];
  $warnaPakai = array_slice($warnaDonat, 0, max(1, count($layananData)));
@endphp

  <div class="px-1">
    <h1 class="font-display text-[28px] leading-9 font-bold">{{ $sapaan }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}!</h1>
    <p class="redup text-[15px]">Ringkasan pendapatan Fauzan Net, {{ $bulan }}.</p>
  </div>

  {{-- Kartu ringkasan --}}
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5" aria-label="Ringkasan">
    @foreach ($kartu as [$label, $nilai, $ket, $ikon, $warna])
      <div class="n-raised n-card tint-{{ $warna }} flex items-center gap-4">
        <span class="ikon-tile ikon-{{ $warna }}"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $ikon }}</span></span>
        <div class="leading-tight min-w-0">
          <p class="text-[13px] font-semibold redup">{{ $label }}</p>
          <p class="font-display text-[24px] font-bold leading-[34px] break-words">{{ $nilai }}</p>
          <p class="text-[12px] redup">{{ $ket }}</p>
        </div>
      </div>
    @endforeach
  </section>

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    <div class="xl:col-span-2 flex flex-col gap-5">

      {{-- Grafik --}}
      <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
        <section class="n-raised n-card md:col-span-3">
          <h2 class="judul-kartu mb-1">Pendapatan 7 Hari Terakhir</h2>
          <p class="text-[13px] redup mb-3">Total pembayaran berhasil per hari.</p>
          <div style="height:230px"><canvas id="grafik-pendapatan" role="img" aria-label="Grafik pendapatan 7 hari terakhir"></canvas></div>
        </section>

        <section class="n-raised n-card md:col-span-2">
          <h2 class="judul-kartu mb-1">Pendapatan per Layanan</h2>
          <p class="text-[13px] redup mb-3">Bulan ini.</p>
          @if (array_sum($layananData) > 0)
            <div style="height:150px"><canvas id="grafik-layanan" role="img" aria-label="Grafik pendapatan per layanan bulan ini"></canvas></div>
            <ul class="mt-4 flex flex-col gap-2 text-[13px]">
              @foreach ($layananLabel as $i => $nama)
                <li class="flex items-center gap-2">
                  <span class="w-3 h-3 rounded-full" style="background: {{ $warnaDonat[$i % 5] }}"></span>
                  <span class="truncate">{{ $nama }}</span>
                </li>
              @endforeach
            </ul>
          @else
            <div class="daftar-item redup text-[14px]">Belum ada pendapatan bulan ini.</div>
          @endif
        </section>
      </div>

      {{-- Booking terbaru --}}
      <section class="n-raised n-card">
        <h2 class="judul-kartu mb-4">Booking Terbaru</h2>
        @if (count($bookingBaru))
          <div class="baris-kepala kol-booking" aria-hidden="true">
            <span>Kode</span><span>Pelanggan</span><span>Layanan</span><span>Total</span><span>Status</span>
          </div>
          @foreach ($bookingBaru as $b)
            <div class="baris kol-booking">
              <div><span class="sel-label">Kode</span><span class="font-mono font-semibold kode text-[13px]">{{ $b['kode'] }}</span><span class="block text-[12px] redup">{{ $b['jadwal'] }}</span></div>
              <div><span class="sel-label">Pelanggan</span>{{ $b['pelanggan'] }}</div>
              <div><span class="sel-label">Layanan</span>{{ $b['layanan'] }}</div>
              <div><span class="sel-label">Total</span><span class="font-semibold tabular-nums">{{ $b['total'] }}</span></div>
              <div><span class="badge {{ $b['badge'] }}">{{ $b['status'] }}</span></div>
            </div>
          @endforeach
        @else
          <div class="daftar-item redup text-[14px] flex items-center gap-3">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inbox</span> Belum ada booking berbayar.
          </div>
        @endif
      </section>
    </div>

    {{-- Kolom kanan --}}
    <div class="flex flex-col gap-5">
      <section class="n-raised n-card">
        <h2 class="judul-kartu mb-4">Layanan Terlaris</h2>
        <div class="flex flex-col gap-4">
          @forelse ($terlaris as $t)
            <div>
              <div class="flex items-center justify-between gap-2 text-[14px] mb-2">
                <span class="font-semibold truncate">{{ $t['nama'] }}</span>
                <span class="redup whitespace-nowrap">{{ $t['jumlah'] }} booking</span>
              </div>
              <div class="trek" role="progressbar" aria-valuenow="{{ $t['persen'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $t['nama'] }}">
                <div class="isi" style="width: {{ $t['persen'] }}%"></div>
              </div>
              <p class="text-[12px] redup mt-1">{{ $t['total'] }}</p>
            </div>
          @empty
            <div class="daftar-item redup text-[14px]">Belum ada data bulan ini.</div>
          @endforelse
        </div>
      </section>

      <section class="n-raised n-card">
        <h2 class="judul-kartu mb-4">Pengajuan Bulan Ini</h2>
        <div class="flex flex-col gap-3 text-[14px]">
          <div class="daftar-item flex items-center justify-between"><span>Menunggu tinjauan</span><span class="badge b-amber">{{ $pengajuan['menunggu'] }}</span></div>
          <div class="daftar-item flex items-center justify-between"><span>Disetujui</span><span class="badge b-green">{{ $pengajuan['disetujui'] }}</span></div>
          <div class="daftar-item flex items-center justify-between"><span>Ditolak</span><span class="badge b-red">{{ $pengajuan['ditolak'] }}</span></div>
        </div>
        <p class="text-[13px] redup mt-4">Refund belum dikembalikan: <strong>{{ $stat['refund_proses'] }}</strong></p>
      </section>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  if (!window.Chart) return;
  Chart.defaults.font.family = '"Reddit Sans", sans-serif';
  Chart.defaults.color = '#566580';

  function rp(v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); }
  function singkat(v) { return v >= 1000000 ? (v / 1000000) + ' jt' : (v >= 1000 ? (v / 1000) + ' rb' : v); }

  var elP = document.getElementById('grafik-pendapatan');
  if (elP) {
    new Chart(elP, {
      type: 'bar',
      data: { labels: @json($grafikLabel), datasets: [{ data: @json($grafikData), backgroundColor: '#2f6fe4', borderRadius: 10, maxBarThickness: 34 }] },
      options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return rp(c.parsed.y); } } } },
        scales: { y: { beginAtZero: true, ticks: { callback: singkat }, grid: { color: 'rgba(86,101,128,.15)' } }, x: { grid: { display: false } } } }
    });
  }
  var elL = document.getElementById('grafik-layanan');
  if (elL) {
    new Chart(elL, {
      type: 'doughnut',
      data: { labels: @json($layananLabel), datasets: [{ data: @json($layananData), backgroundColor: @json($warnaPakai), borderWidth: 0 }] },
      options: { responsive: true, maintainAspectRatio: false, cutout: '66%',
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return c.label + ': ' + rp(c.parsed); } } } } }
    });
  }
})();
</script>
@endpush