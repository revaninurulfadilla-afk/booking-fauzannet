@extends('layouts.app')
@section('title', 'Cek Status Reservasi')
@section('breadcrumb', 'Status')
@section('eyebrow', 'PANTAU RESERVASI')
@section('heading', 'Cek Status Reservasi')
@section('deskripsi', 'Pantau jadwal main, lihat detail PC yang disiapkan, ubah jadwal, atau batalkan booking Anda.')

@section('hero-extra')
  <div class="flex flex-wrap gap-gutter-sm">
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-DEFAULT border border-white/20 bg-white/5 font-label text-label-sm text-on-navy-hero">
      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">confirmation_number</span> Kode booking
    </span>
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-DEFAULT border border-white/20 bg-white/5 font-label text-label-sm text-on-navy-hero">
      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chat</span> Nomor WhatsApp
    </span>
    <a href="{{ route('booking.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-DEFAULT border border-navy-hero-accent/50 bg-white/5 font-label text-label-sm text-navy-hero-accent hover:bg-white/10">
      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">add_circle</span> Booking baru
    </a>
  </div>
@endsection

@section('content')
@php
  $inputCls = 'w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-bright pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20';
  $inputPlain = 'w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-bright px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20';
  $bukaForm = $booking && old('jenis');
  $jenisAwal = old('jenis', 'refund');
@endphp

<div class="w-full max-w-2xl mx-auto flex flex-col gap-gutter-lg">

  {{-- Kartu pencarian --}}
  <section class="bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-md p-gutter-lg flex flex-col gap-gutter-md">
    <p class="text-center font-label text-label-sm text-light-on-surface-variant uppercase tracking-widest">Masukkan data booking</p>
    <form method="POST" action="{{ route('status.verifikasi') }}" class="flex flex-col gap-gutter-md">
      @csrf
      <label class="relative block">
        <span class="material-symbols-outlined text-[18px] absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant" aria-hidden="true">confirmation_number</span>
        <input name="kode_booking" type="text" required value="{{ old('kode_booking', $booking->kode_booking ?? '') }}" placeholder="Kode booking, contoh: FZN-261214-0042" aria-label="Kode booking" class="{{ $inputCls }} font-mono text-mono-md uppercase">
      </label>
      <label class="relative block">
        <span class="material-symbols-outlined text-[18px] absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant" aria-hidden="true">chat</span>
        <input name="no_hp" type="tel" required value="{{ old('no_hp', $booking->pelanggan->no_hp ?? '') }}" placeholder="Nomor WhatsApp, contoh: 081234567890" aria-label="Nomor WhatsApp" class="{{ $inputCls }}">
      </label>
      <button type="submit" class="self-end inline-flex items-center justify-center gap-gutter-xs px-gutter-xl py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors cursor-pointer">
        Cek Status
      </button>
    </form>
  </section>

  {{-- Member: masuk / riwayat booking --}}
  @if (!$booking)
    @if ($member)
      <section class="bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-md p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md flex-wrap">
          <div>
            <p class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-widest">Akun member</p>
            <p class="font-headline text-title-md text-light-on-surface">{{ $member->nama }} <span class="font-mono text-mono-md text-light-on-surface-variant">· {{ $member->id_member }}</span></p>
            <p class="font-body text-body-md text-light-on-surface-variant">Saldo: <strong class="text-light-on-surface">{{ $member->saldo_label }}</strong></p>
          </div>
          <form method="POST" action="{{ route('member.keluar') }}">@csrf
            <button type="submit" class="px-gutter-md py-2 rounded-DEFAULT border border-light-outline-variant font-label text-label-md text-light-on-surface hover:bg-light-surface-container cursor-pointer">Keluar</button>
          </form>
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <p class="font-label text-label-md text-light-on-surface">Riwayat booking saya</p>
          @forelse ($riwayat as $r)
            <a href="{{ route('status.show', $r->kode_booking) }}" class="flex items-center justify-between gap-gutter-md p-gutter-md rounded-md border border-light-outline-variant hover:border-light-primary transition-colors">
              <div class="min-w-0">
                <p class="font-mono text-mono-md text-light-on-surface font-bold">{{ $r->kode_booking }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $r->kategori->nama }} · {{ $r->pc->kode_pc }} · {{ $r->mulai_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
              </div>
              <span class="shrink-0 px-2.5 py-1 rounded-full font-label text-label-sm {{ $r->status_badge }}">{{ $r->status_label }}</span>
            </a>
          @empty
            <p class="font-body text-body-sm text-light-on-surface-variant">Belum ada booking.</p>
          @endforelse
        </div>
      </section>
    @else
      <section class="bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-sm p-gutter-lg flex flex-col gap-gutter-md">
        <p class="font-headline text-title-md text-light-on-surface">Sudah jadi member?</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Masuk untuk melihat riwayat booking dan mengajukan refund ke saldo member.</p>
        @if ($errors->has('member'))
          <p class="rounded-DEFAULT bg-light-error-container text-light-on-error-container px-gutter-md py-2 font-label text-label-md" role="alert">{{ $errors->first('member') }}</p>
        @endif
        <form method="POST" action="{{ route('member.masuk') }}" class="flex flex-col gap-gutter-md">
          @csrf
          <input name="ident" type="text" required value="{{ old('ident') }}" placeholder="ID member atau nomor HP" aria-label="ID member atau nomor HP" class="{{ $inputPlain }}">
          <input name="password" type="password" required placeholder="Password" aria-label="Password" class="{{ $inputPlain }}">
          <button type="submit" class="self-end px-gutter-xl py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors cursor-pointer">Masuk Member</button>
        </form>
      </section>
    @endif
  @endif

  @if ($booking)
  @php
    $st = $booking->status;
    $isMemberBooking = $isMemberBooking ?? false;
    $judul = [
      'menunggu_pembayaran' => 'MENUNGGU PEMBAYARAN', 'aktif' => 'TERJADWAL', 'diajukan_batal' => 'PENGAJUAN DIPROSES',
      'dibatalkan' => 'DIBATALKAN', 'pindah_jadwal' => 'JADWAL DIPINDAH', 'selesai' => 'SELESAI', 'kedaluwarsa' => 'KEDALUWARSA',
    ][$st] ?? strtoupper($booking->status_label);
    $gradien = [
      'menunggu_pembayaran' => 'linear-gradient(135deg,#475569,#1e293b)',
      'diajukan_batal' => 'linear-gradient(135deg,#d97706,#92400e)',
      'dibatalkan' => 'linear-gradient(135deg,#dc2626,#7f1d1d)',
      'kedaluwarsa' => 'linear-gradient(135deg,#dc2626,#7f1d1d)',
      'selesai' => 'linear-gradient(135deg,#64748b,#334155)',
    ][$st] ?? 'linear-gradient(135deg,#0ea5e9,#2563eb)';
    $lencanaStyle = $st === 'menunggu_pembayaran' ? 'background:#fbbf24;color:#451a03' : 'background:#ffffff;color:#0f172a';
    $belumBayar = in_array($st, ['menunggu_pembayaran', 'kedaluwarsa']);
    $dibayar = $belumBayar ? 0 : $booking->total_bayar;
    $sisa = $booking->total_bayar - $dibayar;
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $samar = mb_substr($booking->pelanggan->nama, 0, 1) . '****';
    $mulai = $booking->mulai_at;
    $statusPc = now()->lt($mulai) ? 'Belum mulai' : (now()->lt($booking->selesai_at) ? 'Sedang berjalan' : 'Selesai');
  @endphp

    {{-- Tiket reservasi --}}
    <section class="relative bg-light-surface-bright rounded-lg shadow-lg overflow-hidden panel-reveal">
      <div class="relative px-gutter-lg pt-gutter-lg pb-gutter-xl text-white" style="background: {{ $gradien }}">
        <div class="flex flex-wrap items-start justify-between gap-gutter-sm">
          <span class="inline-block px-3 py-1 rounded-full border border-white/40 bg-white/15 font-label text-label-sm uppercase tracking-wide">{{ $booking->kategori->nama }} · {{ $booking->durasi_jam }} jam</span>
          <span class="inline-block px-3 py-1 rounded-DEFAULT font-label text-label-sm uppercase tracking-wide" style="{{ $lencanaStyle }}">{{ $judul }}</span>
        </div>
        <h3 class="mt-gutter-md font-headline text-headline-lg tabular-nums break-all">#{{ $booking->kode_booking }}</h3>
        <p class="font-body text-body-sm text-white/80">{{ $samar }}</p>
        {{-- lekukan tiket --}}
        <span class="absolute -bottom-3 -left-3 w-6 h-6 rounded-full bg-light-surface" aria-hidden="true"></span>
        <span class="absolute -bottom-3 -right-3 w-6 h-6 rounded-full bg-light-surface" aria-hidden="true"></span>
      </div>

      <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant uppercase">Tanggal main</span>
            <span class="font-headline text-title-md text-light-on-surface">{{ $mulai->copy()->locale('id')->translatedFormat('d F Y') }}</span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant uppercase">Jam &amp; durasi</span>
            <span class="font-headline text-title-md text-light-primary tabular-nums">{{ $mulai->format('H:i') }} WIB <span class="text-light-on-surface">({{ $booking->durasi_jam }} Jam)</span></span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="font-label text-label-sm text-light-on-surface-variant uppercase">PC disiapkan</span>
            <span class="font-headline text-title-md text-light-on-surface">{{ $booking->pc->kode_pc }}</span>
            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $booking->pc->zona }}</span>
          </div>
        </div>

        {{-- Rincian biaya --}}
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between font-body text-body-md text-light-on-surface-variant"><span>Total Biaya Reservasi</span><span class="text-light-on-surface font-label tabular-nums">{{ $rp($booking->total_bayar) }}</span></div>
          <div class="flex items-center justify-between font-body text-body-md text-light-on-surface-variant"><span>Telah Dibayar</span><span class="text-success font-label tabular-nums">{{ $rp($dibayar) }}</span></div>
          <div class="flex items-center justify-between pt-gutter-sm border-t border-light-outline-variant">
            <span class="font-label text-label-sm text-light-on-surface uppercase">Sisa tagihan</span>
            <span class="font-headline text-title-lg tabular-nums {{ $sisa > 0 ? 'text-light-error' : 'text-light-on-surface' }}">{{ $rp($sisa) }}</span>
          </div>
        </div>

        {{-- Menunggu pembayaran --}}
        @if ($st === 'menunggu_pembayaran')
          <div class="rounded-md p-gutter-md font-body text-body-sm" style="background:#fffbeb;border:1px solid #fde68a;color:#92400e">
            @if ($snapToken)
              Waktu Anda hampir habis. Segera selesaikan pembayaran untuk mengamankan PC Anda sebelum jadwal dibatalkan otomatis oleh sistem.
            @else
              Batas waktu pembayaran sudah habis. Silakan buat booking baru.
            @endif
          </div>
          @if ($snapToken)
            <button type="button" id="btn-lanjut-bayar" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md font-label text-label-lg text-white cursor-pointer hover:opacity-90" style="background:#f59e0b">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span> Selesaikan Pembayaran Sekarang
            </button>
          @else
            <a href="{{ route('booking.index') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-md bg-navy-hero text-on-navy-hero font-label text-label-lg">Buat Booking Baru</a>
          @endif
        @endif

        @if ($st === 'kedaluwarsa')
          <div class="rounded-md p-gutter-md font-body text-body-sm bg-light-error-container text-light-on-error-container">Pembayaran tidak selesai atau sudah kedaluwarsa. PC sudah dilepas, silakan buat booking baru.</div>
        @endif

        {{-- Voucher per PC --}}
        @if ($voucher)
          <div class="rounded-md overflow-hidden" style="border:1px solid #a7f3d0;background:#ecfdf5">
            <p class="px-gutter-md py-gutter-sm font-headline text-title-md" style="color:#064e3b;border-bottom:1px solid #a7f3d0">Voucher per PC (1 PC)</p>
            <div class="p-gutter-md flex flex-col gap-gutter-sm">
              <div class="bg-light-surface-bright rounded-md border border-light-outline-variant p-gutter-md max-w-xs">
                <p class="font-headline text-title-md text-light-on-surface">{{ $booking->pc->kode_pc }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $statusPc }}</p>
                <p class="mt-gutter-sm font-body text-body-sm text-light-on-surface-variant">Kode: <span class="font-mono text-mono-md text-light-on-surface font-bold">{{ $voucher->kode }}</span></p>
                <p class="font-body text-body-sm text-light-on-surface-variant">Password: <span class="font-mono text-mono-md text-light-on-surface font-bold">{{ $voucher->password ?? '-' }}</span></p>
              </div>
              <p class="font-body text-body-sm" style="color:#065f46">Gunakan kode dan password di PC penugasannya untuk login. Semua unit mengikuti jadwal {{ $mulai->format('Y-m-d H:i') }} sampai {{ $booking->selesai_at->format('H:i') }} WIB.</p>
            </div>
          </div>
        @endif

        {{-- Booking Member: self-check-in --}}
        @if ($isMemberBooking && in_array($st, ['aktif', 'selesai'], true))
          <div class="rounded-md p-gutter-md" style="background:#f5eaff;border:1px solid #e3c9fb;color:#5b1d8f">
            <p class="font-label text-label-md flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span> Self-check-in aktif</p>
            <p class="font-body text-body-sm mt-1">Login langsung di {{ $booking->pc->kode_pc }} dengan akun member Anda. Uang muka Rp {{ number_format($booking->total_bayar, 0, ',', '.') }} sudah dipotong dari saldo; durasi bermain mengikuti sisa saldo. Datang 15 menit lebih awal; PC dilepas bila belum check-in 30 menit setelah jadwal.</p>
          </div>
        @endif

        {{-- Ubah jadwal / batalkan --}}
        @if ($booking->bisaDibatalkan())
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
            <button type="button" id="btn-open-reschedule" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 rounded-md border border-light-outline-variant bg-light-surface-bright text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_repeat</span> Ubah Jadwal
            </button>
            <button type="button" id="btn-open-cancel" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 rounded-md bg-light-error-container text-light-on-error-container font-label text-label-lg hover:opacity-90 transition-opacity cursor-pointer">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">cancel</span> Batalkan Booking
            </button>
          </div>
        @endif
      </div>
    </section>

    {{-- Formulir pembatalan / refund / pindah jadwal --}}
    @if ($booking->bisaDibatalkan())
      <section id="action-form-section" class="{{ $bukaForm ? '' : 'hidden' }} bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg panel-reveal">
        <header class="flex items-center justify-between gap-gutter-md">
          <h2 id="action-form-title" class="font-headline text-headline-md text-light-on-surface">Pengajuan Pembatalan Booking</h2>
          <button type="button" id="btn-close-action" class="text-light-on-surface-variant hover:text-light-on-surface font-label text-label-md cursor-pointer">Tutup</button>
        </header>

        @if ($aturan)
          <div class="rounded-DEFAULT bg-warning-container text-on-warning-container p-gutter-md flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">policy</span>
            <div class="font-body text-body-sm flex flex-col gap-1">
              @php
                $totalMenit = (int) round($aturan['jam_tersisa'] * 60);
                $hari = intdiv($totalMenit, 1440);
                $jamSisa = intdiv($totalMenit % 1440, 60);
                $menitSisa = $totalMenit % 60;
                $sisaTeks = trim(($hari ? $hari . ' hari ' : '') . ($jamSisa ? $jamSisa . ' jam ' : '') . ($menitSisa ? $menitSisa . ' menit' : '')) ?: 'kurang dari 1 menit';
              @endphp
              <p>Jadwal Anda dimulai <strong>{{ $sisaTeks }}</strong> lagi. {{ $aturan['aturan']->keterangan }}.</p>
              @if ($aturan['aturan']->boleh_refund)
                <p>Perkiraan refund: <strong>Rp {{ number_format($aturan['estimasi_refund'], 0, ',', '.') }}</strong> (potongan {{ rtrim(rtrim(number_format($aturan['persen'], 2, ',', '.'), '0'), ',') }}%). Nominal akhir dikonfirmasi oleh Admin Fauzan Net.</p>
              @else
                <p>Refund tidak tersedia pada waktu ini. Anda masih dapat memindahkan jadwal.</p>
              @endif
            </div>
          </div>
        @endif

        <form method="POST" action="{{ route('pengajuan.store', $booking->kode_booking) }}" class="flex flex-col gap-gutter-md" novalidate>
          @csrf
          <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Alasan Pembatalan / Perubahan</span>
            <textarea name="alasan" rows="2" required maxlength="255" placeholder="Contoh: Berhalangan hadir karena jadwal ujian bergeser" class="{{ $inputPlain }}">{{ old('alasan') }}</textarea>
          </label>

          <div class="flex flex-col gap-2">
            <span class="font-label text-label-md text-light-on-surface">Pilih Opsi Pengajuan</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex items-center gap-gutter-sm p-gutter-md rounded-md border border-light-outline-variant hover:border-light-primary {{ $aturan && !$aturan['aturan']->boleh_refund ? 'opacity-50' : 'cursor-pointer' }}">
                <input type="radio" name="jenis" value="refund" @checked($jenisAwal === 'refund') @disabled($aturan && !$aturan['aturan']->boleh_refund)>
                <span class="font-label text-label-lg text-light-on-surface">Ajukan Refund</span>
              </label>
              <label class="flex items-center gap-gutter-sm p-gutter-md rounded-md border border-light-outline-variant cursor-pointer hover:border-light-primary">
                <input type="radio" name="jenis" value="pindah_jadwal" @checked($jenisAwal === 'pindah_jadwal')>
                <span class="font-label text-label-lg text-light-on-surface">Pindah Jadwal</span>
              </label>
            </div>
          </div>

          {{-- Panel refund --}}
          <div id="panel-refund" class="flex flex-col gap-gutter-md p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant">
            @if ($memberMilik ?? false)
              {{-- Member: refund selalu ke saldo, setelah pengajuan dikonfirmasi admin --}}
              <input type="hidden" name="tujuan_refund" value="saldo">
              <div class="rounded-md p-gutter-md flex items-start gap-gutter-sm" style="background:#f8f1ff;border:1px solid #e6d3fb;color:#5b1d8f">
                <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">account_balance_wallet</span>
                <p class="font-body text-body-sm">Dana refund dikembalikan ke <strong>saldo member</strong> setelah pengajuan dikonfirmasi admin.</p>
              </div>
            @endif
            <div id="bank-fields" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md {{ ($memberMilik ?? false) ? 'hidden' : '' }}">
              <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Bank / E-Wallet</span>
                <input type="text" name="nama_bank" value="{{ old('nama_bank') }}" placeholder="Contoh: BCA" class="{{ $inputPlain }}"></label>
              <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Nomor Rekening Tujuan</span>
                <input type="text" name="no_rekening" value="{{ old('no_rekening') }}" placeholder="Contoh: 1234567890" class="{{ $inputPlain }} font-mono text-mono-md"></label>
              <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Atas Nama</span>
                <input type="text" name="atas_nama" value="{{ old('atas_nama') }}" class="{{ $inputPlain }}"></label>
            </div>
          </div>

          {{-- Panel pindah jadwal --}}
          <div id="panel-reschedule" class="hidden flex-col gap-gutter-md p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Tanggal Baru</span>
                <input id="resched-tanggal" type="date" name="tanggal_baru" min="{{ now()->format('Y-m-d') }}" max="{{ now()->addDays(14)->format('Y-m-d') }}" value="{{ old('tanggal_baru', $booking->mulai_at->format('Y-m-d')) }}" class="{{ $inputPlain }}"></label>
              <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Jam Baru</span>
                <input id="resched-jam" type="time" name="jam_baru" value="{{ old('jam_baru', $booking->mulai_at->format('H:i')) }}" class="{{ $inputPlain }}"></label>
            </div>

            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-md">Pilih PC Baru</span>
              <input type="hidden" id="resched-pc" name="pc_baru_id" value="{{ old('pc_baru_id') }}">
              <div id="resched-pc-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm">
                <p class="col-span-full font-body text-body-sm text-light-on-surface-variant">Memuat PC tersedia...</p>
              </div>
              <p id="pc-info" class="hidden font-label text-label-md"></p>
            </div>

            <p class="font-body text-body-sm text-light-on-surface-variant">Daftar PC otomatis diperbarui saat tanggal atau jam diubah. Durasi tetap {{ $booking->durasi_jam }} jam. Tidak ada biaya tambahan untuk pindah jadwal.</p>
          </div>

          <button type="submit" class="self-start inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-DEFAULT bg-navy-hero text-on-navy-hero font-label text-label-lg hover:bg-light-primary transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
            <span>Kirim Pengajuan</span>
          </button>
        </form>
      </section>
    @endif

    {{-- Status pengajuan & tinjauan admin --}}
    @if ($pengajuan)
    @php
      $ps = $pengajuan->status;
      $pGrad = ['menunggu' => 'linear-gradient(135deg,#f59e0b,#b45309)', 'disetujui' => 'linear-gradient(135deg,#10b981,#047857)', 'ditolak' => 'linear-gradient(135deg,#ef4444,#991b1b)'][$ps];
      $pJudul = ['menunggu' => 'MENUNGGU TINJAUAN ADMIN', 'disetujui' => 'DISETUJUI', 'ditolak' => 'DITOLAK'][$ps];
      $nomorReq = 'REQ-' . $pengajuan->created_at->format('Y') . '-' . str_pad($pengajuan->id, 3, '0', STR_PAD_LEFT);
      $isRefund = $pengajuan->jenis === 'refund';
      $rf = $pengajuan->refund;
      $langkah = [
        ['Pengajuan dikirim', $pengajuan->created_at->format('d/m H:i'), 'selesai'],
        ['Ditinjau Admin', $ps === 'menunggu' ? 'Sedang diproses' : 'Selesai', $ps === 'menunggu' ? 'berjalan' : 'selesai'],
        ['Keputusan', $ps === 'menunggu' ? 'Belum ada' : ($ps === 'disetujui' ? 'Disetujui' : 'Ditolak'), $ps === 'menunggu' ? 'tunggu' : ($ps === 'ditolak' ? 'gagal' : 'selesai')],
      ];
      if ($isRefund && $ps !== 'ditolak') {
        $langkah[] = ['Dana kembali', $rf && $rf->status === 'selesai' ? 'Sudah dikembalikan' : 'Menunggu', $rf && $rf->status === 'selesai' ? 'selesai' : 'tunggu'];
      }
      $warnaLangkah = ['selesai' => '#10b981', 'berjalan' => '#f59e0b', 'gagal' => '#ef4444', 'tunggu' => '#cbd5e1'];
      $ikonLangkah = ['selesai' => 'check', 'berjalan' => 'more_horiz', 'gagal' => 'close', 'tunggu' => 'schedule'];
    @endphp
      <section class="relative bg-light-surface-bright rounded-lg shadow-lg overflow-hidden panel-reveal">
        <div class="px-gutter-lg pt-gutter-lg pb-gutter-lg text-white" style="background: {{ $pGrad }}">
          <div class="flex flex-wrap items-start justify-between gap-gutter-sm">
            <span class="inline-block px-3 py-1 rounded-full border border-white/40 bg-white/15 font-label text-label-sm uppercase tracking-wide">
              {{ $isRefund ? 'Pembatalan & Refund' : 'Pindah Jadwal' }}
            </span>
            <span class="inline-block px-3 py-1 rounded-DEFAULT font-label text-label-sm uppercase tracking-wide" style="background:#ffffff;color:#0f172a">{{ $pJudul }}</span>
          </div>
          <p class="mt-gutter-md font-label text-label-sm uppercase tracking-widest text-white/80">Nomor pengajuan</p>
          <h3 class="font-headline text-headline-lg tabular-nums">{{ $nomorReq }}</h3>
        </div>

        <div class="px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
          {{-- Progres pengajuan --}}
          <ol class="grid gap-gutter-sm" style="grid-template-columns: repeat({{ count($langkah) }}, minmax(0, 1fr))">
            @foreach ($langkah as $i => [$nama, $ket, $kond])
              <li class="flex flex-col items-center text-center gap-1">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-white" style="background: {{ $warnaLangkah[$kond] }}">
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $ikonLangkah[$kond] }}</span>
                </span>
                <span class="font-label text-label-sm text-light-on-surface leading-tight">{{ $nama }}</span>
                <span class="font-body text-[11px] leading-tight text-light-on-surface-variant">{{ $ket }}</span>
              </li>
            @endforeach
          </ol>

          {{-- Rincian pengajuan --}}
          <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm">
            @if ($isRefund)
              <div class="flex items-start justify-between gap-gutter-md font-body text-body-md">
                @if ($pengajuan->tujuan_refund === 'saldo')
                  <span class="text-light-on-surface-variant">Tujuan refund</span>
                  <span class="text-right text-light-on-surface font-label">Saldo member</span>
                @else
                  <span class="text-light-on-surface-variant">Rekening tujuan</span>
                  <span class="text-right text-light-on-surface font-label">{{ $pengajuan->nama_bank }} · {{ $pengajuan->no_rekening }}<br><span class="font-body text-body-sm text-light-on-surface-variant">a.n. {{ $pengajuan->atas_nama }}</span></span>
                @endif
              </div>
              <div class="flex items-center justify-between gap-gutter-md font-body text-body-md">
                <span class="text-light-on-surface-variant">Potongan</span>
                <span class="text-light-on-surface font-label">{{ rtrim(rtrim(number_format($pengajuan->persen_potongan, 2, ',', '.'), '0'), ',') }}%</span>
              </div>
              @if ($rf)
                <div class="flex items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                  <span class="font-label text-label-sm text-light-on-surface uppercase">Dana refund</span>
                  <span class="font-headline text-title-lg tabular-nums text-success">Rp {{ number_format($rf->jumlah_refund, 0, ',', '.') }}</span>
                </div>
              @endif
            @else
              <div class="flex items-center justify-between gap-gutter-md font-body text-body-md">
                <span class="text-light-on-surface-variant">Jadwal baru</span>
                <span class="text-light-on-surface font-label">{{ $pengajuan->mulai_baru_at->copy()->locale('id')->translatedFormat('d F Y') }} · {{ $pengajuan->mulai_baru_at->format('H:i') }} WIB</span>
              </div>
              <div class="flex items-center justify-between gap-gutter-md font-body text-body-md">
                <span class="text-light-on-surface-variant">PC baru</span>
                <span class="text-light-on-surface font-label">{{ $pengajuan->pcBaru?->kode_pc ?? '-' }}</span>
              </div>
            @endif
          </div>

          {{-- Catatan admin --}}
          <div class="rounded-md p-gutter-md flex items-start gap-gutter-sm"
               style="{{ $ps === 'ditolak' ? 'background:#fef2f2;border:1px solid #fecaca;color:#7f1d1d' : ($ps === 'disetujui' ? 'background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46' : 'background:#fffbeb;border:1px solid #fde68a;color:#92400e') }}">
            <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">{{ $ps === 'ditolak' ? 'report' : ($ps === 'disetujui' ? 'verified' : 'hourglass_top') }}</span>
            <div class="font-body text-body-sm">
              <p class="font-label text-label-md">Catatan Admin</p>
              <p>
                @if ($ps === 'ditolak')
                  {{ $pengajuan->alasan_penolakan ?: 'Pengajuan ditolak oleh Admin.' }}
                @elseif ($ps === 'disetujui')
                  {{ $isRefund ? ($pengajuan->tujuan_refund === 'saldo' ? 'Pengajuan disetujui. Dana refund sudah ditambahkan ke saldo member Anda.' : 'Pengajuan disetujui. Dana refund akan dikembalikan ke rekening Anda.') : 'Pengajuan disetujui. Jadwal dan PC Anda sudah diperbarui.' }}
                @else
                  Pengajuan Anda sedang ditinjau oleh Admin. Cek halaman ini secara berkala untuk melihat keputusannya.
                @endif
              </p>
            </div>
          </div>
        </div>
      </section>
    @endif
  @endif

</div>
@endsection

@push('scripts')
@if ($booking ?? null)
<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
(function () {
  const $ = (id) => document.getElementById(id);
  const urlPc = @json(route('booking.pc'));
  const kategoriId = @json($booking->kategori_layanan_id);
  const durasi = @json($booking->durasi_jam);
  const kecuali = @json($booking->id);
  const pcLama = @json(old('pc_baru_id'));

  // Lanjutkan pembayaran Midtrans (booking yang belum dibayar)
  const btnBayar = $('btn-lanjut-bayar');
  if (btnBayar) {
    const token = @json($snapToken ?? null);
    btnBayar.addEventListener('click', () => {
      const selesai = () => {
        fetch(@json(url('/booking') . '/' . $booking->kode_booking . '/konfirmasi'), {
          method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        }).then((r) => r.json()).then((j) => { window.location.href = j.redirect; });
      };
      window.snap.pay(token, { onSuccess: selesai, onPending: selesai });
    });
  }

  const section = $('action-form-section');
  if (!section) return;
  const panelRefund = $('panel-refund'), panelResched = $('panel-reschedule');

  function sinkron(val) {
    panelRefund.classList.toggle('hidden', val !== 'refund');
    panelResched.classList.toggle('hidden', val !== 'pindah_jadwal');
    panelResched.classList.toggle('flex', val === 'pindah_jadwal');
    $('action-form-title').textContent = val === 'refund' ? 'Pengajuan Pembatalan Booking' : 'Pengajuan Pindah Jadwal';
    if (val === 'pindah_jadwal' && window.muatPcBaru) window.muatPcBaru();
  }
  document.querySelectorAll('input[name="jenis"]').forEach((r) => r.addEventListener('change', (e) => sinkron(e.target.value)));

  function buka(val) {
    const radio = document.querySelector(`input[name="jenis"][value="${val}"]`);
    if (radio && !radio.disabled) radio.checked = true;
    sinkron((document.querySelector('input[name="jenis"]:checked') || {}).value || 'refund');
    section.classList.remove('hidden');
    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  if ($('btn-open-cancel')) $('btn-open-cancel').addEventListener('click', () => buka('refund'));
  if ($('btn-open-reschedule')) $('btn-open-reschedule').addEventListener('click', () => buka('pindah_jadwal'));
  $('btn-close-action').addEventListener('click', () => section.classList.add('hidden'));
  sinkron((document.querySelector('input[name="jenis"]:checked') || {}).value || 'refund');

  // Muat PC tersedia untuk jadwal baru (otomatis)
  const grid = $('resched-pc-grid'), hidden = $('resched-pc'), info = $('pc-info');
  let timer = null, urutan = 0;

  function pilihPc(id) {
    hidden.value = id;
    grid.querySelectorAll('button[data-id]').forEach((btn) => {
      const aktif = btn.dataset.id === String(id);
      btn.style.background = aktif ? '#0f172a' : '';
      btn.style.color = aktif ? '#ffffff' : '';
      btn.style.borderColor = aktif ? '#0f172a' : '';
      btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
    });
  }

  function pesan(teks, error) {
    info.textContent = teks;
    info.className = 'font-label text-label-md ' + (error ? 'text-light-error' : 'text-success');
  }

  async function muatPc() {
    const saya = ++urutan;
    info.className = 'hidden';
    grid.innerHTML = '<p class="col-span-full font-body text-body-sm text-light-on-surface-variant">Memuat PC tersedia...</p>';
    if (!$('resched-tanggal').value || !$('resched-jam').value) {
      grid.innerHTML = '<p class="col-span-full font-body text-body-sm text-light-on-surface-variant">Isi tanggal dan jam baru terlebih dahulu.</p>';
      return;
    }
    const q = new URLSearchParams({ kategori_layanan_id: kategoriId, tanggal: $('resched-tanggal').value, jam: $('resched-jam').value, durasi: durasi, kecuali_booking: kecuali });
    try {
      const res = await fetch(urlPc + '?' + q, { headers: { 'Accept': 'application/json' } });
      const json = await res.json();
      if (saya !== urutan) return;
      hidden.value = '';
      grid.innerHTML = '';
      if (!res.ok) {
        grid.innerHTML = '<p class="col-span-full font-body text-body-sm text-light-on-surface-variant">PC tidak dapat ditampilkan.</p>';
        pesan(json.error || (json.errors ? Object.values(json.errors).flat().join(' ') : 'Gagal memuat PC.'), true);
        return;
      }
      let tersedia = 0;
      json.pcs.forEach((p) => {
        const ok = p.status === 'tersedia';
        if (ok) tersedia++;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.dataset.id = p.id;
        btn.disabled = !ok;
        btn.className = 'flex flex-col items-center gap-0.5 px-3 py-3 rounded-md border border-light-outline-variant bg-light-surface-bright font-label text-label-lg transition-colors ' + (ok ? 'cursor-pointer hover:border-light-primary' : 'opacity-50 cursor-not-allowed');
        btn.innerHTML = `<span class="material-symbols-outlined text-[22px]" aria-hidden="true">desktop_windows</span><span>${p.kode}</span><span class="font-body text-[11px]">${ok ? 'Tersedia' : (p.status === 'offline' ? 'Offline' : 'Terisi')}</span>`;
        if (ok) btn.addEventListener('click', () => pilihPc(p.id));
        grid.appendChild(btn);
      });
      if (!tersedia) {
        pesan('Tidak ada PC tersedia pada jadwal tersebut. Coba tanggal atau jam lain.', true);
      } else {
        pesan(`${tersedia} PC tersedia. Klik salah satu untuk memilih.`, false);
        if (pcLama && grid.querySelector(`button[data-id="${pcLama}"]:not([disabled])`)) pilihPc(pcLama);
      }
    } catch (e) {
      if (saya !== urutan) return;
      grid.innerHTML = '<p class="col-span-full font-body text-body-sm text-light-on-surface-variant">PC tidak dapat ditampilkan.</p>';
      pesan('Gagal memuat PC. Periksa koneksi Anda.', true);
    }
  }
  window.muatPcBaru = () => { clearTimeout(timer); timer = setTimeout(muatPc, 300); };
  $('resched-tanggal').addEventListener('change', window.muatPcBaru);
  $('resched-jam').addEventListener('change', window.muatPcBaru);
})();
</script>
@endif
@endpush