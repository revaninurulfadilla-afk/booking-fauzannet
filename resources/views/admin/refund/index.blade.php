@extends('layouts.panel')
@section('title', 'Pengajuan Refund')

@section('content')
  <div class="px-1">
    <h1 class="font-display text-[26px] leading-9 font-bold">Pengajuan Refund</h1>
    <p class="redup text-[15px]">Transfer dana ke rekening pelanggan, lalu tandai sudah dikembalikan.</p>
  </div>

  <nav class="n-raised-sm rounded-2xl p-2 flex flex-wrap gap-1" aria-label="Filter status">
    @foreach ($tab as $t)
      <a href="{{ $t['url'] }}" class="tab {{ $t['aktif'] ? 'aktif' : '' }}" @if($t['aktif']) aria-current="page" @endif>
        {{ $t['label'] }} <span class="jml">{{ $t['jumlah'] }}</span>
      </a>
    @endforeach
  </nav>

  <section class="flex flex-col gap-4" aria-label="Daftar refund">
    @forelse ($baris as $r)
      <article class="n-raised n-card">
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div>
            <p class="font-bold text-[16px]">{{ $r['pelanggan'] }}</p>
            <p class="text-[13px] redup">
              <a href="{{ $r['url_pengajuan'] }}" class="underline">{{ $r['nomor'] }}</a> · {{ $r['kode'] }}
            </p>
          </div>
          <span class="badge {{ $r['badge'] }}">{{ $r['status'] }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
          <div class="daftar-item">
            <p class="text-[11px] uppercase tracking-wide font-bold redup">Rekening tujuan</p>
            <p class="font-semibold">{{ $r['bank'] }}</p>
            <div class="flex items-center gap-2 flex-wrap">
              <span class="font-display text-[20px] font-bold tracking-wide" id="rek-{{ $r['id'] }}">{{ $r['rekening'] }}</span>
              <button type="button" class="btn-n !py-1.5 !px-3 text-[13px] salin" data-target="rek-{{ $r['id'] }}">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">content_copy</span> Salin
              </button>
            </div>
            <p class="text-[13px] redup">a.n. {{ $r['atas_nama'] }}</p>
          </div>

          <div class="daftar-item">
            <div class="info-baris !py-1.5"><span class="k">Dibayar</span><span class="v">{{ $r['dibayar'] }}</span></div>
            <div class="info-baris !py-1.5"><span class="k">Potongan</span><span class="v">− {{ $r['potongan'] }}</span></div>
            <div class="info-baris !py-1.5"><span class="k font-bold">Transfer</span><span class="v" style="color:#0b5a31">{{ $r['refund'] }}</span></div>
          </div>
        </div>

        @if ($r['selesai'])
          <p class="text-[13px] redup mt-4">
            Dikembalikan {{ $r['waktu'] }}@if($r['catatan']) · Catatan: {{ $r['catatan'] }}@endif
          </p>
        @else
          <form method="POST" action="{{ $r['url_selesai'] }}" onsubmit="return confirm('Pastikan dana sudah ditransfer. Tandai selesai?');" class="mt-4 flex flex-col sm:flex-row gap-3">
            @csrf
            <label for="catatan-{{ $r['id'] }}" class="sr-only">Catatan (opsional)</label>
            <input id="catatan-{{ $r['id'] }}" type="text" name="catatan" maxlength="200" class="n-field" placeholder="Catatan (opsional), mis. no. referensi transfer">
            <button type="submit" class="btn-n btn-utama whitespace-nowrap">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">task_alt</span> Tandai sudah dikembalikan
            </button>
          </form>
        @endif
      </article>
    @empty
      <div class="n-raised n-card text-center py-12">
        <span class="material-symbols-outlined text-[48px] redup" aria-hidden="true">payments</span>
        <p class="font-bold mt-2">Tidak ada refund di sini</p>
        <p class="redup text-[14px]">Refund muncul setelah pengajuan pembatalan disetujui.</p>
      </div>
    @endforelse

    @if ($halaman['terakhir'] > 1)
      <div class="flex items-center justify-between gap-3">
        <p class="text-[13px] redup">Halaman {{ $halaman['sekarang'] }} dari {{ $halaman['terakhir'] }} · {{ $halaman['total'] }} data</p>
        <div class="flex gap-2">
          @if ($halaman['sebelumnya'])<a href="{{ $halaman['sebelumnya'] }}" class="btn-n">Sebelumnya</a>@endif
          @if ($halaman['berikutnya'])<a href="{{ $halaman['berikutnya'] }}" class="btn-n">Berikutnya</a>@endif
        </div>
      </div>
    @endif
  </section>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.salin').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = document.getElementById(b.dataset.target).textContent.trim();
      (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(function () {
        var s = b.innerHTML; b.textContent = 'Tersalin ✓'; setTimeout(function () { b.innerHTML = s; }, 1500);
      }).catch(function () { window.prompt('Salin nomor rekening:', t); });
    });
  });
</script>
@endpush