@extends('layouts.app', ['aktif' => 'booking'])
@section('title', 'Booking PC')
@section('breadcrumb', 'Booking PC')
@section('eyebrow', 'RESERVASI WARNET ONLINE')
@section('heading', 'Booking PC')
@section('deskripsi', 'Pesan PC untuk paket prioritas atau reguler dengan jadwal yang lebih teratur, dan pantau status reservasi secara online.')

@section('content')
@php
  $memberJs = $member ? ['nama' => $member->nama, 'id_member' => $member->id_member, 'saldo' => (int) $member->saldo, 'saldo_label' => $member->saldo_label, 'cukup' => $member->saldo >= $minSaldo] : null;
  $inputCls = 'w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface-bright px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20';
@endphp

<form id="booking-form" method="POST" action="{{ route('booking.store') }}" class="flex flex-col gap-gutter-lg" novalidate>
  @csrf
  <input type="hidden" name="kategori_layanan_id" id="f-kategori" value="{{ old('kategori_layanan_id') }}">
  <input type="hidden" name="pc_id" id="f-pc" value="{{ old('pc_id') }}">

  {{-- LANGKAH 1: Melihat kategori layanan --}}
  <section id="step-kategori" class="bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-md p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
    <header class="flex items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-sm">
        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-info-container text-on-info-container font-label text-label-md">1</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">Pilih Kategori Layanan</h2>
      </div>
      <span id="selected-category-pill" class="hidden px-3 py-1 rounded-full bg-info-container text-on-info-container font-label text-label-sm"></span>
    </header>

    <div id="category-grid" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md items-stretch">
      @foreach ($kategori as $k)
        <button type="button" data-cat-id="{{ $k->id }}" data-cat-name="{{ $k->nama }}" data-cat-rate="{{ $k->tarif_per_jam }}" data-cat-rate-label="{{ $k->tarif_label }}" data-cat-member="{{ $k->isMember() ? 1 : 0 }}"
                class="category-card text-left bg-light-surface-bright rounded-md border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change shadow-sm cursor-pointer">
          <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-start justify-between gap-gutter-sm">
              <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT {{ $k->isPrioritas() ? 'bg-warning-container text-on-warning-container' : 'bg-info-container text-on-info-container' }}" @if ($k->isMember()) style="background:#f1e4ff;color:#7a1fd0" @endif>
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $k->isMember() ? 'person' : ($k->isPrioritas() ? 'workspace_premium' : 'confirmation_number') }}</span>
              </span>
              <span class="px-2.5 py-0.5 rounded-sm font-label text-label-sm {{ $k->isPrioritas() ? 'bg-warning-container text-on-warning-container' : 'bg-light-surface-container text-light-on-surface-variant' }}">{{ strtoupper($k->tipe) }}</span>
            </div>
            <h3 class="font-headline text-title-md text-light-on-surface">{{ $k->nama }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">
              @if ($k->isPrioritas())
                <span class="px-1.5 py-0.5 rounded-sm bg-warning-container text-on-warning-container font-label text-label-sm mr-1">Eksklusif</span>
              @endif
              {{ $k->deskripsi }}
            </p>
          </div>
          <div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
            <span class="font-label text-label-lg tabular-nums {{ $k->isPrioritas() ? 'text-light-tertiary' : 'text-light-primary' }}">Tarif: {{ $k->tarif_label }}</span>
            <span class="active-check hidden material-symbols-outlined text-[20px] text-light-primary" aria-hidden="true">check_circle</span>
          </div>
        </button>
      @endforeach
    </div>
  </section>

  {{-- LANGKAH 2: Jadwal & PC --}}
  <section id="step-jadwal" class="hidden bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg panel-reveal">
    <header class="flex items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-sm">
        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-info-container text-on-info-container font-label text-label-md">2</span>
        <h2 class="font-headline text-headline-md text-light-on-surface">Tentukan Jadwal &amp; PC</h2>
      </div>
      <span id="jadwal-cat-info" class="font-label text-label-md text-light-primary"></span>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface uppercase tracking-wide">Tanggal</span>
        <input id="input-tanggal" name="tanggal" type="date" min="{{ now()->format('Y-m-d') }}" max="{{ now()->addDays(14)->format('Y-m-d') }}" value="{{ old('tanggal', now()->format('Y-m-d')) }}" class="{{ $inputCls }}">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface uppercase tracking-wide">Jam Mulai</span>
        <input id="input-jam" name="jam_mulai" type="time" value="{{ old('jam_mulai', '19:00') }}" class="{{ $inputCls }}">
      </label>
      <label id="wrap-durasi" class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface uppercase tracking-wide">Durasi Jam</span>
        <select id="input-durasi" name="durasi_jam" class="{{ $inputCls }}">
          @foreach ([1, 2, 3, 4] as $d)
            <option value="{{ $d }}" @selected(old('durasi_jam', 2) == $d)>{{ $d }} Jam</option>
          @endforeach
        </select>
      </label>
    </div>

    <div id="info-member-durasi" class="hidden rounded-md p-gutter-md items-start gap-gutter-sm" style="background:#f8f1ff;border:1px solid #e6d3fb">
      <span class="inline-grid place-items-center w-11 h-11 rounded-xl shrink-0 text-white" style="background:#9333ea"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">workspace_premium</span></span>
      <div class="flex flex-col gap-1">
        <p class="font-headline text-title-md" style="color:#4a1272">Booking member tidak memakai durasi.</p>
        <p class="font-body text-body-sm" style="color:#7a1fd0">Pilih tanggal, jam, dan 1 PC. Saat booking, saldo dipotong uang muka Rp 6.000. Saat self-check-in, waktu bermain mengikuti sisa saldo member di server.</p>
      </div>
    </div>

    <div class="rounded-DEFAULT bg-info-container border border-info-border p-gutter-md flex items-start gap-gutter-sm">
      <span class="material-symbols-outlined text-[20px] text-on-info-container mt-0.5" aria-hidden="true">info</span>
      <div class="flex flex-col gap-1">
        <p class="font-label text-label-md text-on-info-container">Aturan jadwal booking</p>
        <p class="font-body text-body-sm text-on-info-container">
          Reguler minimal 30 menit sebelumnya; Eksklusif/Prioritas minimal 2 jam sebelumnya. Jadwal dapat dipilih maksimal 14 hari ke depan. Datang 15 menit lebih awal; PC dilepas bila belum check-in 30 menit setelah jadwal dan waktu selesai tidak bergeser.
        </p>
      </div>
    </div>

    <button type="button" id="btn-tampilkan-denah" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-DEFAULT bg-navy-hero text-on-navy-hero font-label text-label-lg hover:bg-light-primary transition-colors duration-state-change cursor-pointer">
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
      <span>Tampilkan Denah PC</span>
    </button>

    <div id="denah-pc-container" class="hidden flex-col gap-gutter-md pt-gutter-md border-t border-light-outline-variant panel-reveal">
      <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <h3 class="font-headline text-title-md text-light-on-surface">Pilih Unit PC</h3>
        <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-success"></span> Tersedia</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-warning"></span> Digunakan</span>
          <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-light-error"></span> Offline</span>
        </div>
      </div>
      <p id="denah-error" class="hidden rounded-DEFAULT bg-light-error-container text-light-on-error-container px-gutter-md py-2 font-label text-label-md"></p>
      <div id="pc-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md"></div>
    </div>
  </section>

  {{-- LANGKAH 3: Detail pemesan & pembayaran --}}
  <section id="step-detail" class="hidden bg-light-surface-bright rounded-lg border border-light-outline-variant shadow-sm p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg panel-reveal">
    <header class="flex items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-sm">
        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-info-container text-on-info-container font-label text-label-md">3</span>
        <h2 id="judul-detail" class="font-headline text-headline-md text-light-on-surface">Detail &amp; Pembayaran</h2>
      </div>
      <span id="pill-bayar" class="px-2.5 py-1 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">Pembayaran via Midtrans</span>
    </header>

    <div id="form-error" class="hidden rounded-md bg-light-error-container border border-light-error p-gutter-md text-light-on-error-container font-label text-label-md flex flex-col gap-1" role="alert"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
      <div class="lg:col-span-7 flex flex-col gap-gutter-md">
        @if ($member)
          <div class="rounded-md p-gutter-md flex items-start gap-gutter-sm" style="background:#f8f1ff;border:1px solid #e6d3fb;color:#5b1d8f">
            <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">verified_user</span>
            <p class="font-body text-body-sm">Masuk sebagai member <strong>{{ $member->nama }}</strong> ({{ $member->id_member }}). Data pemesan diisi otomatis dari akun member.</p>
          </div>
        @endif
        <div id="blok-kontak" class="flex flex-col gap-gutter-md">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Nama Lengkap</span>
          <input id="input-nama" name="nama" type="text" required value="{{ old('nama', $member->nama ?? '') }}" @readonly((bool) $member) placeholder="Contoh: Raka Pratama" class="{{ $inputCls }}">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Nomor WhatsApp</span>
          <input id="input-wa" name="no_hp" type="tel" required value="{{ old('no_hp', $member->no_hp ?? '') }}" @readonly((bool) $member) placeholder="Contoh: 0812-0000-1122" class="{{ $inputCls }}">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Email</span>
          <input id="input-email" name="email" type="email" required value="{{ old('email', $member->email ?? '') }}" @readonly((bool) $member) placeholder="nama&#64;contoh.id" class="{{ $inputCls }}">
        </label>
        <div class="rounded-DEFAULT bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-start gap-gutter-sm">
          <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant mt-0.5" aria-hidden="true">lock</span>
          <p class="font-body text-body-sm text-light-on-surface-variant">
            Pembayaran diproses aman oleh Midtrans (QRIS, GoPay, virtual account, dan lainnya). Voucher diterbitkan setelah pembayaran dikonfirmasi. Simpan kode booking dan nomor WhatsApp Anda untuk mengecek status.
          </p>
        </div>
      </div>

        {{-- Otentikasi Member (khusus kategori Booking Member) --}}
        <div id="blok-member" class="hidden flex-col gap-gutter-md">
          <h3 class="font-headline text-title-md" style="color:#7a1fd0">Otentikasi Member</h3>
          <div id="member-belum" class="flex flex-col gap-gutter-md">
            <div class="rounded-md px-gutter-md py-2 flex items-center gap-gutter-sm font-body text-body-sm" style="background:#f8f1ff;border:1px solid #e6d3fb;color:#7a1fd0">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span> Silakan verifikasi akun Anda. Data akan ditarik otomatis.
            </div>
            <p id="member-galat" class="hidden rounded-DEFAULT bg-light-error-container text-light-on-error-container px-gutter-md py-2 font-label text-label-md" role="alert"></p>
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface uppercase">ID Member / No HP</span>
              <input id="member-ident" type="text" autocomplete="username" class="{{ $inputCls }}">
            </label>
            <label class="flex flex-col gap-1.5">
              <span class="font-label text-label-md text-light-on-surface uppercase">Password</span>
              <input id="member-pass" type="password" autocomplete="current-password" class="{{ $inputCls }}">
            </label>
            <button type="button" id="btn-verifikasi-member" class="w-full px-gutter-lg py-3 rounded-DEFAULT text-white font-label text-label-lg cursor-pointer" style="background:#9333ea">Verifikasi Data Saya</button>
          </div>
          <div id="member-sudah" class="hidden rounded-md p-gutter-md flex items-start gap-gutter-sm" style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46">
            <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">verified</span>
            <div class="font-body text-body-sm">
              <p class="font-label text-label-md">Member terverifikasi: <span id="member-nama"></span> (<span id="member-id"></span>)</p>
              <p>Saldo saat ini: <strong id="member-saldo"></strong></p>
              <p id="member-kurang" class="hidden mt-1" style="color:#b91c1c">Saldo belum mencukupi. Saldo minimal {{ 'Rp ' . number_format($minSaldo, 0, ',', '.') }} (uang muka) untuk membuat Booking Member.</p>
            </div>
          </div>
        </div>
      </div>

      <aside class="lg:col-span-5 bg-light-surface-container-low rounded-md border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-md">
          <h3 class="font-headline text-title-md text-light-on-surface">Ringkasan Booking</h3>
          <dl class="flex flex-col gap-gutter-sm font-body text-body-md">
            <div class="flex items-center justify-between gap-gutter-sm"><dt class="text-light-on-surface-variant">Kategori</dt><dd id="sum-kategori" class="font-label text-light-on-surface text-right">-</dd></div>
            <div class="flex items-center justify-between gap-gutter-sm"><dt class="text-light-on-surface-variant">Jadwal</dt><dd id="sum-jadwal" class="font-label text-light-on-surface text-right tabular-nums">-</dd></div>
            <div id="baris-durasi" class="flex items-center justify-between gap-gutter-sm"><dt class="text-light-on-surface-variant">Durasi</dt><dd id="sum-durasi" class="font-label text-light-on-surface text-right tabular-nums">-</dd></div>
            <div class="flex items-center justify-between gap-gutter-sm"><dt class="text-light-on-surface-variant">Unit PC</dt><dd id="sum-pc" class="font-label text-light-primary text-right">-</dd></div>
            <div id="blok-self-checkin" class="hidden rounded-md p-gutter-md" style="background:#f5eaff;border:1px solid #e3c9fb;color:#5b1d8f">
              <p class="font-label text-label-md flex items-center gap-1"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span> Self-check-in aktif</p>
              <p class="font-body text-body-sm mt-1">Login langsung di PC yang dipilih. Saat booking, saldo dipotong uang muka <strong>{{ 'Rp ' . number_format($minSaldo, 0, ',', '.') }}</strong>; durasi bermain mengikuti sisa saldo. Batal atau ubah jadwal lewat pengajuan, sisa dana kembali ke saldo.</p>
            </div>
            <div id="baris-total" class="pt-gutter-sm mt-gutter-xs border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
              <dt id="lbl-total" class="font-headline text-title-md text-light-on-surface">Total Biaya</dt>
              <dd id="sum-total" class="font-headline text-headline-md text-light-primary tabular-nums">Rp 0</dd>
            </div>
          </dl>
        </div>
        <button type="submit" id="btn-bayar" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change cursor-pointer shadow-sm">
          <span id="ikon-bayar" class="material-symbols-outlined text-[20px]" aria-hidden="true">payments</span>
          <span id="btn-bayar-label">Bayar — Rp 0</span>
        </button>
      </aside>
    </div>
  </section>
</form>

{{-- Notifikasi sebelum pembayaran Midtrans --}}
<div id="modal-bayar" class="hidden fixed inset-0 z-50 bg-navy-hero/60 items-center justify-center p-gutter-md">
  <div class="bg-light-surface-bright rounded-lg shadow-lg max-w-md w-full p-gutter-xl flex flex-col items-center gap-gutter-md text-center panel-reveal">
    <span class="inline-flex items-center justify-center w-16 h-16 rounded-full border-4 border-navy-hero-accent text-navy-hero-accent">
      <span class="material-symbols-outlined text-[36px]" aria-hidden="true">info</span>
    </span>
    <h2 class="font-headline text-headline-lg text-light-on-surface">Lanjutkan Pembayaran</h2>
    <p class="font-body text-body-md text-light-on-surface-variant">
      Simpan kode booking <strong id="modal-kode" class="font-mono text-light-on-surface"></strong>.
      Reservasi ini berisi 1 PC, mendapat satu voucher setelah pembayaran dikonfirmasi.
    </p>
    <button type="button" id="btn-lanjut-bayar" class="px-gutter-xl py-3 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors cursor-pointer">Lanjut Bayar</button>
    <button type="button" id="btn-tutup-modal" class="font-label text-label-md text-light-on-surface-variant hover:text-light-on-surface cursor-pointer">Tutup</button>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
(function () {
  const urlPc = @json(route('booking.pc'));
  const oldKategori = @json(old('kategori_layanan_id'));
  const oldPc = @json(old('pc_id'));
  const state = { category: null, selectedPc: null, pcs: [], member: @json($memberJs) };
  const urlMember = @json(route('member.verifikasi'));
  const MIN_SALDO = @json($minSaldo);
  const formatRp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
  const $ = (id) => document.getElementById(id);

  const stepJadwal = $('step-jadwal'), stepDetail = $('step-detail'), denah = $('denah-pc-container');
  const pcGrid = $('pc-grid'), denahError = $('denah-error');
  const inTanggal = $('input-tanggal'), inJam = $('input-jam'), inDurasi = $('input-durasi');

  function resetPc() {
    state.selectedPc = null; $('f-pc').value = '';
    stepDetail.classList.add('hidden');
    denah.classList.add('hidden'); denah.classList.remove('flex');
  }

  function renderPcGrid() {
    pcGrid.innerHTML = '';
    state.pcs.forEach((pc) => {
      const ok = pc.status === 'tersedia';
      const sel = state.selectedPc && state.selectedPc.id === pc.id;
      const btn = document.createElement('button');
      btn.type = 'button'; btn.disabled = !ok;
      let card = 'rounded-md border p-gutter-md flex flex-col gap-1.5 text-left transition-colors duration-state-change ';
      let badge = 'self-start px-2 py-0.5 rounded-full font-label text-label-sm ';
      let label = 'Tersedia';
      if (!ok) {
        card += 'bg-light-surface-container border-light-outline-variant opacity-60 cursor-not-allowed';
        if (pc.status === 'digunakan') { badge += 'bg-warning-container text-on-warning-container'; label = 'Digunakan'; }
        else { badge += 'bg-light-error-container text-light-on-error-container'; label = 'Offline'; }
      } else if (sel) {
        card += 'bg-info-container border-2 border-light-primary shadow-sm cursor-pointer';
        badge += 'bg-light-primary text-light-on-primary'; label = 'Dipilih';
      } else {
        card += 'bg-light-surface-bright border-light-outline-variant hover:border-light-primary cursor-pointer';
        badge += 'bg-success-container text-on-success-container';
      }
      btn.className = card;
      btn.innerHTML = `
        <div class="flex items-center justify-between w-full">
          <span class="font-headline text-title-md text-light-on-surface">${pc.kode}</span>
          <span class="material-symbols-outlined text-[18px] ${sel ? 'text-light-primary' : 'text-light-on-surface-variant'}" aria-hidden="true">desktop_windows</span>
        </div>
        <span class="font-body text-body-sm text-light-on-surface-variant">${pc.zona}</span>
        <span class="${badge}">${label}</span>`;
      if (ok) btn.addEventListener('click', () => {
        state.selectedPc = pc; $('f-pc').value = pc.id;
        renderPcGrid(); updateSummary();
        stepDetail.classList.remove('hidden');
        stepDetail.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
      pcGrid.appendChild(btn);
    });
  }

  function updateSummary() {
    if (!state.category || !state.selectedPc) return;
    const durasi = parseInt(inDurasi.value, 10) || 1;
    const total = state.category.rate * durasi;
    $('sum-kategori').textContent = state.category.name;
    $('sum-jadwal').textContent = `${inTanggal.value} · ${inJam.value} WIB`;
    if (state.category.member) {
      $('sum-pc').textContent = `${state.selectedPc.kode} (${state.selectedPc.zona})`;
      const siap = !!(state.member && state.member.cukup);
      $('btn-bayar-label').textContent = !state.member ? 'Verifikasi Member Dahulu' : (siap ? 'Booking Member — potong ' + formatRp(MIN_SALDO) : 'Saldo Belum Cukup');
      $('ikon-bayar').textContent = siap ? 'how_to_reg' : 'lock';
      btnBayar.disabled = !siap;
      btnBayar.classList.toggle('opacity-60', !siap);
      return;
    }
    btnBayar.disabled = false; btnBayar.classList.remove('opacity-60');
    $('ikon-bayar').textContent = 'payments';
    $('sum-durasi').textContent = `${durasi} Jam`;
    $('sum-pc').textContent = `${state.selectedPc.kode} (${state.selectedPc.zona})`;
    $('sum-total').textContent = formatRp(total);
    $('btn-bayar-label').textContent = `Bayar — ${formatRp(total)}`;
  }

  const tampil = (el, on, tipe) => { el.classList.toggle('hidden', !on); if (tipe) el.classList.toggle(tipe, on); };

  /** Mengatur tampilan sesuai kategori: Booking Member (tanpa durasi, otentikasi) atau berbayar (Midtrans). */
  function aturModeMember() {
    const m = !!(state.category && state.category.member);
    tampil($('wrap-durasi'), !m);
    tampil($('info-member-durasi'), m, 'flex');
    tampil($('blok-member'), m, 'flex');
    tampil($('blok-kontak'), !m);
    tampil($('blok-self-checkin'), m);
    tampil($('baris-durasi'), !m);
    $('lbl-total').textContent = m ? 'Uang muka (dari saldo)' : 'Total Biaya';
    if (m) $('sum-total').textContent = formatRp(MIN_SALDO);
    $('pill-bayar').textContent = m ? 'Saldo member' : 'Pembayaran via Midtrans';
    $('judul-detail').textContent = m ? 'Detail & Otentikasi' : 'Detail & Pembayaran';
    if (m) inDurasi.value = '1';
    tampilMember();
    if (state.selectedPc) updateSummary();
  }

  function tampilMember() {
    const ok = !!state.member;
    tampil($('member-belum'), !ok);
    tampil($('member-sudah'), ok);
    if (ok) {
      $('member-nama').textContent = state.member.nama;
      $('member-id').textContent = state.member.id_member;
      $('member-saldo').textContent = state.member.saldo_label;
      tampil($('member-kurang'), !state.member.cukup);
    }
  }

  function pilihKategori(card, scroll) {
    document.querySelectorAll('.category-card').forEach((c) => {
      c.classList.remove('border-2', 'border-light-primary', 'bg-info-container/40');
      c.classList.add('border', 'border-light-outline-variant', 'bg-light-surface-bright');
      c.querySelector('.active-check').classList.add('hidden');
    });
    card.classList.remove('border', 'border-light-outline-variant', 'bg-light-surface-bright');
    card.classList.add('border-2', 'border-light-primary', 'bg-info-container/40');
    card.querySelector('.active-check').classList.remove('hidden');

    state.category = { id: card.dataset.catId, name: card.dataset.catName, rate: parseInt(card.dataset.catRate, 10), rateLabel: card.dataset.catRateLabel, member: card.dataset.catMember === '1' };
    aturModeMember();
    $('f-kategori').value = state.category.id;
    $('selected-category-pill').textContent = `Dipilih: ${state.category.name}`;
    $('selected-category-pill').classList.remove('hidden');
    $('jadwal-cat-info').textContent = `${state.category.name} (${state.category.rateLabel})`;
    stepJadwal.classList.remove('hidden');
    if (scroll) stepJadwal.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  async function muatDenah(pcLama) {
    denahError.classList.add('hidden');
    const q = new URLSearchParams({ kategori_layanan_id: state.category.id, tanggal: inTanggal.value, jam: inJam.value, durasi: (state.category && state.category.member) ? '1' : inDurasi.value });
    denah.classList.remove('hidden'); denah.classList.add('flex');
    try {
      const res = await fetch(urlPc + '?' + q.toString(), { headers: { 'Accept': 'application/json' } });
      const json = await res.json();
      if (!res.ok) {
        state.pcs = []; pcGrid.innerHTML = '';
        denahError.textContent = json.error || (json.errors ? Object.values(json.errors).flat().join(' ') : 'Gagal memuat denah PC.');
        denahError.classList.remove('hidden');
        return;
      }
      state.pcs = json.pcs;
      if (pcLama) {
        const f = state.pcs.find((p) => String(p.id) === String(pcLama) && p.status === 'tersedia');
        if (f) { state.selectedPc = f; $('f-pc').value = f.id; updateSummary(); stepDetail.classList.remove('hidden'); }
      }
      renderPcGrid();
    } catch (e) {
      denahError.textContent = 'Gagal memuat denah PC. Periksa koneksi Anda.';
      denahError.classList.remove('hidden');
    }
  }

  document.querySelectorAll('.category-card').forEach((card) => {
    card.addEventListener('click', () => { pilihKategori(card, true); resetPc(); });
  });
  [inTanggal, inJam, inDurasi].forEach((el) => el.addEventListener('change', resetPc));
  $('btn-tampilkan-denah').addEventListener('click', () => muatDenah(null));

  // ---- Kirim booking -> notifikasi -> popup pembayaran Midtrans ----
  const form = $('booking-form'), formError = $('form-error'), modal = $('modal-bayar'), btnBayar = $('btn-bayar');
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const urlBooking = @json(url('/booking'));
  let kodeAktif = null, tokenAktif = null;

  const tampilError = (pesan) => {
    formError.innerHTML = pesan.map((m) => `<p>${m}</p>`).join('');
    formError.classList.remove('hidden');
    formError.scrollIntoView({ behavior: 'smooth', block: 'center' });
  };
  const tutupModal = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    formError.classList.add('hidden');
    if (!state.selectedPc) { tampilError(['Silakan pilih unit PC terlebih dahulu.']); return; }
    btnBayar.disabled = true; btnBayar.classList.add('opacity-60');
    try {
      const res = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: new FormData(form) });
      const json = await res.json();
      if (!res.ok) { tampilError(json.errors ? Object.values(json.errors).flat() : [json.message || 'Terjadi kesalahan.']); return; }
      if (json.redirect) { window.location.href = json.redirect; return; }
      kodeAktif = json.kode_booking; tokenAktif = json.snap_token;
      $('modal-kode').textContent = kodeAktif;
      modal.classList.remove('hidden'); modal.classList.add('flex');
    } catch (err) {
      tampilError(['Gagal terhubung ke server. Coba lagi.']);
    } finally {
      btnBayar.disabled = false; btnBayar.classList.remove('opacity-60');
    }
  });

  async function konfirmasi() {
    try {
      const res = await fetch(`${urlBooking}/${kodeAktif}/konfirmasi`, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf } });
      const json = await res.json();
      window.location.href = json.redirect;
    } catch (err) { tampilError(['Pembayaran tercatat, tetapi gagal memuat status. Buka menu Cek Status Booking.']); }
  }

  $('btn-lanjut-bayar').addEventListener('click', () => {
    tutupModal();
    if (!window.snap) { tampilError(['Midtrans gagal dimuat. Periksa MIDTRANS_CLIENT_KEY dan koneksi internet.']); return; }
    window.snap.pay(tokenAktif, {
      onSuccess: konfirmasi,
      onPending: konfirmasi,
      onError: () => tampilError(['Pembayaran gagal. Silakan coba lagi lewat menu Cek Status Booking.']),
      onClose: () => tampilError(['Pembayaran belum diselesaikan. PC ditahan 15 menit; lanjutkan lewat menu Cek Status Booking.']),
    });
  });
  $('btn-tutup-modal').addEventListener('click', tutupModal);

  // ---- Verifikasi member (ID member / No HP + password) ----
  $('btn-verifikasi-member').addEventListener('click', async () => {
    const galat = $('member-galat'); galat.classList.add('hidden');
    const fd = new FormData();
    fd.append('ident', $('member-ident').value); fd.append('password', $('member-pass').value);
    try {
      const res = await fetch(urlMember, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: fd });
      const json = await res.json();
      if (!res.ok) {
        galat.textContent = json.errors ? Object.values(json.errors).flat().join(' ') : (json.message || 'Verifikasi gagal.');
        galat.classList.remove('hidden'); return;
      }
      state.member = json; $('member-pass').value = '';
      tampilMember(); updateSummary();
    } catch (e) { galat.textContent = 'Gagal terhubung ke server.'; galat.classList.remove('hidden'); }
  });

  // pulihkan pilihan jika validasi server gagal
  if (oldKategori) {
    const card = document.querySelector(`.category-card[data-cat-id="${oldKategori}"]`);
    if (card) { pilihKategori(card, false); if (oldPc) muatDenah(oldPc); }
  }
})();
</script>
@endpush