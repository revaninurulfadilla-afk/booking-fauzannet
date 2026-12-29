@extends('layouts.panel')
@section('title', 'Detail ' . $nomor)

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-3 px-1">
    <div>
      <a href="{{ $kembali }}" class="inline-flex items-center gap-1 text-[14px] font-semibold redup hover:underline">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span> Kembali ke daftar
      </a>
      <h1 class="font-display text-[26px] leading-9 font-bold mt-1">{{ $nomor }}</h1>
      <p class="redup text-[15px]">{{ $jenisLabel }}</p>
    </div>
    <span class="badge {{ $badge }} !text-[14px] !px-4 !py-1.5">{{ $status }}</span>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    <section class="n-raised n-card" aria-labelledby="h-booking">
      <h2 id="h-booking" class="judul-kartu mb-2">Data Booking</h2>
      <div class="info-baris"><span class="k">Kode booking</span><span class="v">{{ $booking['kode'] }}</span></div>
      <div class="info-baris"><span class="k">Pelanggan</span><span class="v">{{ $booking['pelanggan'] }}</span></div>
      <div class="info-baris"><span class="k">No. HP</span><span class="v">{{ $booking['hp'] }}</span></div>
      <div class="info-baris"><span class="k">Email</span><span class="v break-all">{{ $booking['email'] }}</span></div>
      <div class="info-baris"><span class="k">Layanan</span><span class="v">{{ $booking['layanan'] }}</span></div>
      <div class="info-baris"><span class="k">Jadwal</span><span class="v">{{ $booking['jadwal'] }}</span></div>
      <div class="info-baris"><span class="k">Durasi</span><span class="v">{{ $booking['durasi'] }}</span></div>
      <div class="info-baris"><span class="k">PC</span><span class="v">{{ $booking['pc'] }}</span></div>
      <div class="info-baris"><span class="k">Total dibayar</span><span class="v">{{ $booking['total'] }}</span></div>
    </section>

    <section class="n-raised n-card" aria-labelledby="h-pengajuan">
      <h2 id="h-pengajuan" class="judul-kartu mb-2">Isi Pengajuan</h2>
      <div class="info-baris"><span class="k">Diajukan</span><span class="v">{{ $pengajuan['diajukan'] }}</span></div>
      <div class="info-baris"><span class="k">Alasan</span><span class="v">{{ $pengajuan['alasan'] ?: '-' }}</span></div>
      @if ($isRefund)
        <div class="info-baris"><span class="k">{{ $pengajuan['ke_saldo'] ? 'Tujuan' : 'Bank' }}</span><span class="v">{{ $pengajuan['bank'] }}</span></div>
        <div class="info-baris"><span class="k">{{ $pengajuan['ke_saldo'] ? 'ID member' : 'No. rekening' }}</span><span class="v">{{ $pengajuan['rekening'] }}</span></div>
        <div class="info-baris"><span class="k">Atas nama</span><span class="v">{{ $pengajuan['atas_nama'] }}</span></div>
        <div class="info-baris"><span class="k">Potongan ({{ $pengajuan['persen'] }})</span><span class="v">{{ $pengajuan['potongan'] }}</span></div>
        <div class="info-baris"><span class="k">Dana dikembalikan</span><span class="v" style="color:#0b5a31">{{ $pengajuan['refund'] }}</span></div>
      @else
        <div class="info-baris"><span class="k">Jadwal baru</span><span class="v">{{ $pengajuan['jadwal_baru'] }}</span></div>
        <div class="info-baris"><span class="k">PC baru</span><span class="v">{{ $pengajuan['pc_baru'] }}</span></div>
      @endif
    </section>
  </div>

  @if ($menunggu)
    @if ($bentrok)
      <div role="alert" class="n-raised-sm rounded-2xl px-5 py-3 flex items-start gap-3 text-[14px] font-semibold" style="color:#84192a">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">warning</span>
        <span>PC dan jadwal yang diminta sudah dipakai booking lain. Pengajuan ini sebaiknya ditolak (atau minta pelanggan memilih PC lain).</span>
      </div>
    @endif

    <section class="n-raised n-card" aria-labelledby="h-keputusan">
      <h2 id="h-keputusan" class="judul-kartu mb-1">Keputusan Admin</h2>
      <p class="redup text-[14px] mb-4">
        @if ($isRefund)
          @if ($pengajuan['ke_saldo'])
            Jika disetujui, booking dibatalkan dan dana refund langsung ditambahkan ke saldo member (tidak perlu transfer manual).
          @else
            Jika disetujui, booking dibatalkan dan data refund masuk ke menu Pengajuan Refund untuk ditransfer.
          @endif
        @else
          Jika disetujui, jadwal dan PC booking diganti dan voucher baru diterbitkan untuk pelanggan.
        @endif
      </p>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <form method="POST" action="{{ $urlSetujui }}" onsubmit="return confirm('Setujui pengajuan ini?');" class="daftar-item flex flex-col justify-between gap-3">
          @csrf
          <div>
            <p class="font-bold">Setujui</p>
            <p class="redup text-[13px]">{{ $isRefund ? 'Batalkan booking dan buat data refund.' : 'Pindahkan ke jadwal dan PC baru.' }}</p>
          </div>
          <button type="submit" class="btn-n btn-utama" @if($bentrok) disabled @endif>
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span> Setujui pengajuan
          </button>
        </form>

        <form method="POST" action="{{ $urlTolak }}" onsubmit="return confirm('Tolak pengajuan ini?');" class="daftar-item flex flex-col gap-3">
          @csrf
          <div>
            <label for="alasan_penolakan" class="font-bold">Tolak</label>
            <p class="redup text-[13px]">Tulis alasan agar pelanggan tahu kenapa ditolak.</p>
          </div>
          <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" required class="n-field" placeholder="Contoh: jadwal sudah terlewat / data rekening tidak valid">{{ old('alasan_penolakan') }}</textarea>
          <button type="submit" class="btn-n btn-bahaya">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">cancel</span> Tolak pengajuan
          </button>
        </form>
      </div>
    </section>
  @else
    <section class="n-raised n-card" aria-labelledby="h-hasil">
      <h2 id="h-hasil" class="judul-kartu mb-2">Hasil Keputusan</h2>
      <div class="info-baris"><span class="k">Status</span><span class="v">{{ $status }}</span></div>
      <div class="info-baris"><span class="k">Diproses oleh</span><span class="v">{{ $keputusan['oleh'] ?? '-' }}</span></div>
      <div class="info-baris"><span class="k">Waktu</span><span class="v">{{ $keputusan['waktu'] }}</span></div>
      @if ($keputusan['alasan_tolak'])
        <div class="info-baris"><span class="k">Alasan penolakan</span><span class="v">{{ $keputusan['alasan_tolak'] }}</span></div>
      @endif
      @if ($keputusan['refund_status'])
        <div class="info-baris"><span class="k">Refund</span><span class="v">{{ $keputusan['refund_jumlah'] }} · {{ $keputusan['refund_status'] }}</span></div>
        <div class="mt-4"><a href="{{ $urlRefund }}" class="btn-n">Buka Pengajuan Refund</a></div>
      @endif
    </section>
  @endif
@endsection