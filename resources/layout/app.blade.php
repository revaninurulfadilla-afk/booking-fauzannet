<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Booking PC') — Fauzan Net</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex flex-col">

  <header class="sticky top-0 z-30 bg-light-surface-bright border-b border-light-outline-variant shadow-sm">
    <div class="max-w-6xl mx-auto px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
      <a href="{{ route('booking.index') }}" class="flex items-center gap-gutter-sm rounded-DEFAULT">
        <span class="inline-flex items-center justify-center w-9 h-9 rounded-DEFAULT bg-light-primary-container text-light-on-primary-container shadow-sm">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">wifi</span>
        </span>
        <span class="flex flex-col leading-tight">
          <span class="font-headline text-title-md text-light-on-surface">Fauzan Net</span>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Gaming &amp; Internet</span>
        </span>
      </a>

      <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-lg">
        <a href="{{ route('booking.index') }}" class="font-label text-label-lg text-light-primary border-b-2 border-light-primary py-1">Booking</a>
        <span class="font-label text-label-lg text-light-on-surface-variant py-1 cursor-not-allowed" title="Segera hadir">Cek Status Booking</span>
        <span class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded-DEFAULT bg-navy-hero text-on-navy-hero font-label text-label-lg opacity-60 cursor-not-allowed" title="Segera hadir">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span> Login
        </span>
      </nav>

      <button type="button" id="btn-mobile-menu" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT border border-light-outline-variant bg-light-surface-bright text-light-on-surface hover:bg-light-surface-container cursor-pointer">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
      </button>
    </div>

    <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-light-outline-variant bg-light-surface-bright px-gutter-lg py-gutter-md">
      <nav aria-label="Navigasi Ponsel" class="flex flex-col gap-gutter-sm">
        <a href="{{ route('booking.index') }}" class="px-gutter-md py-2.5 rounded-DEFAULT bg-info-container text-on-info-container font-label text-label-lg">Booking</a>
        <span class="px-gutter-md py-2.5 rounded-DEFAULT font-label text-label-lg text-light-on-surface-variant">Cek Status Booking (segera hadir)</span>
        <span class="w-full inline-flex items-center justify-center px-gutter-md py-2.5 rounded-DEFAULT bg-navy-hero text-on-navy-hero font-label text-label-lg opacity-60">Login (segera hadir)</span>
      </nav>
    </div>
  </header>

  <section class="bg-navy-hero text-on-navy-hero pt-gutter-xl pb-24">
    <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col gap-gutter-md">
      <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs font-body text-body-sm text-navy-hero-muted">
        <span>Home</span><span aria-hidden="true">/</span>
        <span class="text-navy-hero-accent font-label">@yield('breadcrumb')</span>
      </nav>
      <div class="flex flex-col gap-gutter-sm max-w-2xl">
        <p class="font-label text-label-sm text-navy-hero-accent uppercase tracking-widest">@yield('eyebrow')</p>
        <h1 class="font-display text-display-lg text-on-navy-hero text-balance">@yield('heading')</h1>
        <p class="font-body text-body-lg text-navy-hero-muted text-pretty">@yield('deskripsi')</p>
      </div>
      @yield('hero-extra')
    </div>
  </section>

  <main class="flex-1 max-w-6xl w-full mx-auto px-gutter-lg -mt-14 pb-section flex flex-col gap-gutter-lg">
    @if (session('sukses'))
      <div class="rounded-md bg-success-container border border-success p-gutter-md flex items-start gap-gutter-sm text-on-success-container">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
        <p class="font-label text-label-md">{{ session('sukses') }}</p>
      </div>
    @endif
    @if ($errors->any())
      <div class="rounded-md bg-light-error-container border border-light-error p-gutter-md flex items-start gap-gutter-sm text-light-on-error-container" role="alert">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
        <ul class="font-label text-label-md flex flex-col gap-1">
          @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="bg-light-surface-bright border-t border-light-outline-variant py-gutter-lg mt-auto">
    <div class="max-w-6xl mx-auto px-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-body-sm text-light-on-surface-variant">
      <span>© {{ date('Y') }} Fauzan Net — Booking PC Online</span>
      <span>Pembayaran masih berupa simulasi</span>
    </div>
  </footer>

  <script>
    (function () {
      var b = document.getElementById('btn-mobile-menu'), d = document.getElementById('mobile-nav-drawer');
      if (!b) return;
      b.addEventListener('click', function () {
        var hidden = d.classList.contains('hidden');
        d.classList.toggle('hidden', !hidden);
        b.setAttribute('aria-expanded', String(hidden));
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
