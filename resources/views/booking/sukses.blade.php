@extends('layouts.app')
@section('title', 'Pembayaran Berhasil')
@section('breadcrumb', 'Pembayaran Berhasil')
@section('eyebrow', 'RESERVASI WARNET ONLINE')
@section('heading', 'Pembayaran Berhasil')
@section('deskripsi', 'Simpan kode booking dan kode voucher Anda untuk mengecek status booking.')

@section('content')
<section class="bg-light-surface-bright rounded-lg border-2 border-success shadow-md p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg panel-reveal">
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
    <div class="flex items-start gap-gutter-md">
      <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-success-container text-on-success-container shrink-0">
        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">check_circle</span>
      </span>
      <div class="flex flex-col gap-1">
        <h2 class="font-headline text-headline-lg text-light-on-surface">Pembayaran Berhasil</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">Terima kasih, {{ $booking->pelanggan->nama }}. Booking Anda sudah terkonfirmasi.</p>
      </div>
    </div>
    <span class="self-start px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-md">{{ $booking->status_label }}</span>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div class="rounded-md bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-1">
      <span class="font-label text-label-sm text-light-on-surface-variant uppercase">Kode Booking</span>
      <span class="font-mono text-headline-md text-light-on-surface tabular-nums">{{ $booking->kode_booking }}</span>
    </div>
    <div class="rounded-md bg-info-container border border-info-border p-gutter-md flex flex-col gap-1">
      <span class="font-label text-label-sm text-on-info-container uppercase">Kode Voucher</span>
      <span class="font-mono text-headline-md text-on-info-container tabular-nums">{{ $voucher?->kode ?? '-' }}</span>
    </div>
  </div>

  <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md font-body text-body-md rounded-md bg-light-surface-container-low border border-light-outline-variant p-gutter-lg">
    <div><dt class="text-light-on-surface-variant text-body-sm">Kategori</dt><dd class="font-label text-light-on-surface">{{ $booking->kategori->nama }}</dd></div>
    <div><dt class="text-light-on-surface-variant text-body-sm">Unit PC</dt><dd class="font-label text-light-on-surface">{{ $booking->pc->kode_pc }} ({{ $booking->pc->zona }})</dd></div>
    <div><dt class="text-light-on-surface-variant text-body-sm">Jadwal</dt><dd class="font-label text-light-on-surface tabular-nums">{{ $booking->mulai_at->format('Y-m-d') }} · {{ $booking->mulai_at->format('H:i') }} – {{ $booking->selesai_at->format('H:i') }} WIB</dd></div>
    <div><dt class="text-light-on-surface-variant text-body-sm">Total Dibayar</dt><dd class="font-label text-light-primary tabular-nums">{{ $booking->total_label }}</dd></div>
  </dl>

  <div class="flex flex-wrap items-center gap-gutter-md">
    <a href="{{ route('status.form') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-DEFAULT bg-navy-hero text-on-navy-hero font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span> Buka Cek Status Booking
    </a>
    <a href="{{ route('booking.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 rounded-DEFAULT border border-light-outline-variant bg-light-surface-bright text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change">Booking Lainnya</a>
  </div>
</section>
@endsection