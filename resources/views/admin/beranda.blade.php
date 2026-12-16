@extends('layouts.panel')
@section('title', 'Dashboard Admin')

@section('content')
@php
  $kartu = [
    ['Booking Hari Ini', $stat['booking_hari_ini'], 'jadwal main hari ini', 'event_available', 'blue'],
    ['Menunggu Pembayaran', $stat['menunggu_bayar'], 'belum dibayar pelanggan', 'hourglass_top', 'amber'],
    ['Pengajuan Menunggu', $stat['pengajuan_menunggu'], 'perlu ditinjau admin', 'assignment_late', 'rose'],
    ['Refund Diproses', $stat['refund_proses'], 'belum dikembalikan', 'payments', 'green'],
  ];
  $warnaDonat = ['#2f6fe4', '#34b27b', '#f0b429', '#e5627a', '#8b7cf6'];
  $warnaPakai = array_slice($warnaDonat, 0, max(1, count($layananData)));
@endphp

  <div class="flex flex-wrap items-end justify-between gap-3 px-1">
    <div>
      <h1 class="font-display text-[28px] leading-9 font-bold">{{ $sapaan }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}!</h1>
      <p class="redup text-[15px]">Ringkasan operasional Fauzan Net hari ini.</p>
    </div>
  </div>

  {{-- Kartu ringkasan --}}
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5" aria-label="Ringkasan">
    @foreach ($kartu as [$label, $nilai, $ket, $ikon, $warna])
      <div class="n-raised n-card tint-{{ $warna }} flex items-center gap-4">
        <span class="ikon-tile ikon-{{ $warna }}"><span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $ikon }}</span></span>
        <div class="leading-tight">
          <p class="text-[13px] font-semibold redup">{{ $label }}</p>
          <p class="font-display text-[32px] font-bold leading-[40px]">{{ $nilai }}</p>
          <p class="text-[12px] redup">{{ $ket }}</p>
        </div>
      </div>
    @endforeach
  </section>

  <div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    <div class="xl:col-span-2 flex flex-col gap-5">

      {{-- Pengajuan terbaru --}}
      <section class="n-raised n-card">
        <div class="flex items-center justify-between mb-4">
          <h2 class="judul-kartu">Pengajuan Terbaru</h2>
          <span class="badge b-amber">{{ $stat['pengajuan_menunggu'] }} menunggu</span>
        </div>

        @if (count($pengajuanBaru))
          <div class="baris-kepala kol-pengajuan" aria-hidden="true">
            <span>Nomor</span><span>Booking</span><span>Jenis</span><span>Diajukan</span><span>Status</span>
          </div>
          @foreach ($pengajuanBaru as $p)
            <div class="baris kol-pengajuan">
              <div><span class="sel-label">Nomor</span><span class="font-mono font-semibold">{{ $p['nomor'] }}</span></div>
              <div><span class="sel-label">Booking</span><span class="font-mono kode text-[13px]">{{ $p['kode'] }}</span></div>
              <div><span class="sel-label">Jenis</span>{{ $p['jenis'] }}</div>
              <div><span class="sel-label">Diajukan</span><span class="redup">{{ $p['tanggal'] }}</span></div>
              <div><span class="badge {{ $p['badge'] }}">{{ $p['status'] }}</span></div>
            </div>
          @endforeach
        @else
          <div class="daftar-item redup text-[14px] flex items-center gap-3">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inbox</span> Belum ada pengajuan pembatalan atau pindah jadwal.
          </div>
        @endif
      </section>

      {{-- Grafik --}}
      <div class="grid grid-cols-1 md:grid-cols-5 gap-5">
        <section class="n-raised n-card md:col-span-3">
          <h2 class="judul-kartu mb-1">Booking 7 Hari Terakhir</h2>
          <p class="text-[13px] redup mb-3">Booking yang sudah dibayar, per hari.</p>
          <div style="height:230px"><canvas id="grafik-booking" role="img" aria-label="Grafik jumlah booking 7 hari terakhir"></canvas></div>
        </section>

        <section class="n-raised n-card md:col-span-2">
          <h2 class="judul-kartu mb-1">Booking per Layanan</h2>
          <p class="text-[13px] redup mb-3">Bulan ini.</p>
          @if (array_sum($layananData) > 0)
            <div style="height:150px"><canvas id="grafik-layanan" role="img" aria-label="Grafik booking per layanan bulan ini"></canvas></div>
            <ul class="mt-4 flex flex-col gap-2 text-[13px]">
              @foreach ($layananLabel as $i => $nama)
                <li class="flex items-center gap-2">
                  <span class="w-3 h-3 rounded-full" style="background: {{ $warnaDonat[$i % 5] }}"></span>
                  <span class="truncate">{{ $nama }}</span>
                  <span class="ml-auto font-bold">{{ $layananData[$i] }}</span>
                </li>
              @endforeach
            </ul>
          @else
            <div class="daftar-item redup text-[14px]">Belum ada booking bulan ini.</div>
          @endif
        </section>
      </div>
    </div>

    {{-- Kolom kanan --}}
    <div class="flex flex-col gap-5">
      <section class="n-raised n-card">
        <h2 class="judul-kartu mb-4">Jadwal Hari Ini</h2>
        <div class="flex flex-col gap-3">
          @forelse ($jadwalHariIni as $j)
            <div class="daftar-item">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="font-bold tabular-nums whitespace-nowrap">{{ $j['jam'] }}</span>
                <span class="badge {{ $j['badge'] }}">{{ $j['status'] }}</span>
              </div>
              <p class="text-[14px] mt-1"><strong>{{ $j['pc'] }}</strong> · {{ $j['layanan'] }}</p>
              <p class="text-[12px] redup font-mono">{{ $j['kode'] }}</p>
            </div>
          @empty
            <div class="daftar-item redup text-[14px] flex items-center gap-3">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">event_busy</span> Tidak ada jadwal hari ini.
            </div>
          @endforelse
        </div>
      </section>

      <section class="n-raised n-card">
        <h2 class="judul-kartu mb-4">Status PC Sekarang</h2>
        <div class="flex items-end justify-between mb-2">
          <p><span class="font-display text-[30px] font-bold">{{ $pc['dipakai'] }}</span> <span class="redup">dari {{ $pc['total'] }} PC dipakai</span></p>
          <span class="font-bold">{{ $pc['persen'] }}%</span>
        </div>
        <div class="trek" role="progressbar" aria-valuenow="{{ $pc['persen'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase PC yang sedang dipakai">
          <div class="isi" style="width: {{ $pc['persen'] }}%"></div>
        </div>
        <p class="text-[13px] redup mt-3">{{ $pc['offline'] }} PC offline.</p>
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

  var biru = '#2f6fe4';
  var elB = document.getElementById('grafik-booking');
  if (elB) {
    new Chart(elB, {
      type: 'line',
      data: { labels: @json($grafikLabel), datasets: [{ data: @json($grafikData), borderColor: biru, backgroundColor: 'rgba(47,111,228,.16)', fill: true, tension: .4, borderWidth: 3, pointRadius: 4, pointBackgroundColor: biru }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(86,101,128,.15)' } }, x: { grid: { display: false } } } }
    });
  }
  var elL = document.getElementById('grafik-layanan');
  if (elL) {
    new Chart(elL, {
      type: 'doughnut',
      data: { labels: @json($layananLabel), datasets: [{ data: @json($layananData), backgroundColor: @json($warnaPakai), borderWidth: 0 }] },
      options: { responsive: true, maintainAspectRatio: false, cutout: '66%', plugins: { legend: { display: false } } }
    });
  }
})();
</script>
@endpush