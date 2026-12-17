@extends('layouts.panel')
@section('title', 'Detail ' . $kode)

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-3 px-1">
    <div>
      <a href="{{ $kembali }}" class="inline-flex items-center gap-1 text-[14px] font-semibold redup hover:underline">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span> Kembali ke daftar booking
      </a>
      <h1 class="font-display text-[26px] leading-9 font-bold mt-1">{{ $kode }}</h1>
    </div>
    <span class="badge {{ $badge }} !text-[14px] !px-4 !py-1.5">{{ $status }}</span>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    <section class="n-raised n-card" aria-labelledby="h-info">
      <h2 id="h-info" class="judul-kartu mb-2">Data Booking</h2>
      <div class="info-baris"><span class="k">Pelanggan</span><span class="v">{{ $info['pelanggan'] }}</span></div>
      <div class="info-baris"><span class="k">No. HP</span><span class="v">{{ $info['hp'] }}</span></div>
      <div class="info-baris"><span class="k">Email</span><span class="v break-all">{{ $info['email'] }}</span></div>
      <div class="info-baris"><span class="k">Layanan</span><span class="v">{{ $info['layanan'] }}</span></div>
      <div class="info-baris"><span class="k">Jadwal</span><span class="v">{{ $info['jadwal'] }}</span></div>
      <div class="info-baris"><span class="k">Durasi</span><span class="v">{{ $info['durasi'] }}</span></div>
      <div class="info-baris"><span class="k">PC</span><span class="v">{{ $info['pc'] }}</span></div>
      <div class="info-baris"><span class="k">Total</span><span class="v">{{ $info['total'] }}</span></div>
      <div class="info-baris"><span class="k">Dibuat</span><span class="v">{{ $info['dibuat'] }}</span></div>
    </section>

    <div class="flex flex-col gap-5">
      <section class="n-raised n-card" aria-labelledby="h-bayar">
        <h2 id="h-bayar" class="judul-kartu mb-2">Pembayaran</h2>
        @forelse ($pembayaran as $p)
          <div class="daftar-item mb-3 last:mb-0">
            <div class="flex items-center justify-between gap-2">
              <p class="font-bold">{{ $p['jumlah'] }}</p>
              <span class="badge b-gray">{{ $p['status'] }}</span>
            </div>
            <p class="text-[13px] redup">{{ $p['metode'] }} · {{ $p['order'] }}</p>
            <p class="text-[12px] redup">{{ $p['waktu'] }}</p>
          </div>
        @empty
          <p class="redup text-[14px]">Belum ada data pembayaran.</p>
        @endforelse
      </section>

      <section class="n-raised n-card" aria-labelledby="h-voucher">
        <h2 id="h-voucher" class="judul-kartu mb-2">Voucher Login PC</h2>
        @forelse ($voucher as $v)
          <div class="daftar-item mb-3 last:mb-0 flex items-center justify-between gap-3 flex-wrap">
            <div>
              <p class="font-bold tracking-wide">{{ $v['kode'] }}</p>
              <p class="text-[13px] redup">Password: <span class="font-bold" style="color:var(--ink)">{{ $v['password'] ?: '-' }}</span></p>
            </div>
            <span class="badge {{ $v['aktif'] ? 'b-green' : 'b-gray' }}">{{ $v['status'] }}</span>
          </div>
        @empty
          <p class="redup text-[14px]">Voucher belum terbit (muncul setelah pembayaran sukses).</p>
        @endforelse
      </section>
    </div>
  </div>

  @if (count($pengajuan) > 0)
    <section class="n-raised n-card" aria-labelledby="h-pengajuan">
      <h2 id="h-pengajuan" class="judul-kartu mb-2">Riwayat Pengajuan</h2>
      @foreach ($pengajuan as $p)
        <div class="daftar-item mb-3 last:mb-0 flex items-center justify-between gap-3 flex-wrap">
          <div>
            <p class="font-bold">{{ $p['nomor'] }}</p>
            <p class="text-[13px] redup">{{ $p['jenis'] }} · {{ $p['status'] }}</p>
          </div>
          <a href="{{ $p['url'] }}" class="btn-n">Buka</a>
        </div>
      @endforeach
    </section>
  @endif

  @if ($bisaSelesai)
    <section class="n-raised n-card flex flex-wrap items-center justify-between gap-4">
      <div>
        <p class="font-bold">Jadwal sudah berakhir</p>
        <p class="redup text-[14px]">Tandai booking ini selesai agar PC kembali tercatat tersedia.</p>
      </div>
      <form method="POST" action="{{ $urlSelesai }}" onsubmit="return confirm('Tandai booking ini selesai?');">
        @csrf
        <button type="submit" class="btn-n btn-utama"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">task_alt</span> Tandai selesai</button>
      </form>
    </section>
  @endif
@endsection