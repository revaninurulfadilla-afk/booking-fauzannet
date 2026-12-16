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

  @php
    $navDasar = 'inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded-full font-label text-label-lg transition-colors duration-state-change';
    $navOn = $navDasar . ' bg-info-container text-light-primary shadow-sm';
    $navOff = $navDasar . ' text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-primary';
    $mobDasar = 'flex items-center gap-gutter-sm px-gutter-md py-3 rounded-md font-label text-label-lg';
    $mobOn = $mobDasar . ' bg-info-container text-light-primary';
    $mobOff = $mobDasar . ' text-light-on-surface hover:bg-light-surface-container';
  @endphp

  <header class="sticky top-0 z-30 bg-light-surface-bright/90 backdrop-blur border-b border-light-outline-variant shadow-sm">
    <div class="max-w-6xl mx-auto px-gutter-lg h-[72px] flex items-center justify-between gap-gutter-md">

      <a href="{{ route('booking.index') }}" class="flex items-center gap-gutter-md rounded-md">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-gradient-to-br from-light-primary-container to-light-primary text-light-on-primary shadow-md">
          <span class="material-symbols-outlined text-[24px]" aria-hidden="true">wifi</span>
        </span>
        <span class="flex flex-col leading-tight">
          <span class="font-headline text-headline-md text-light-on-surface">Fauzan Net</span>
          <span class="font-label text-label-sm text-light-primary uppercase tracking-widest">Gaming &amp; Internet</span>
        </span>
      </a>

      <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-sm">
        <div class="flex items-center gap-gutter-xs p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
          <a href="{{ route('booking.index') }}" class="{{ request()->routeIs('booking.*') ? $navOn : $navOff }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">desktop_windows</span> Booking
          </a>
          <a href="{{ route('status.form') }}" class="{{ request()->routeIs('status.*') ? $navOn : $navOff }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">receipt_long</span> Cek Status Booking
          </a>
        </div>
        @auth
          <a href="{{ auth()->user()->role === 'owner' ? route('owner.beranda') : route('admin.beranda') }}" class="ml-gutter-sm inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-navy-hero text-on-navy-hero font-label text-label-lg shadow-md hover:bg-light-primary transition-colors">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_circle</span> {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}
          </a>
        @else
          <a href="{{ route('login') }}" class="ml-gutter-sm inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-navy-hero text-on-navy-hero font-label text-label-lg shadow-md hover:bg-light-primary transition-colors">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span> Login
          </a>
        @endauth
      </nav>

      <button type="button" id="btn-mobile-menu" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-md border border-light-outline-variant bg-light-surface-bright text-light-on-surface hover:bg-light-surface-container cursor-pointer">
        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">menu</span>
      </button>
    </div>

    <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-light-outline-variant bg-light-surface-bright px-gutter-lg py-gutter-md shadow-md">
      <nav aria-label="Navigasi Ponsel" class="flex flex-col gap-gutter-sm">
        <a href="{{ route('booking.index') }}" class="{{ request()->routeIs('booking.*') ? $mobOn : $mobOff }}">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">desktop_windows</span> Booking
        </a>
        <a href="{{ route('status.form') }}" class="{{ request()->routeIs('status.*') ? $mobOn : $mobOff }}">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">receipt_long</span> Cek Status Booking
        </a>
        @auth
          <a href="{{ auth()->user()->role === 'owner' ? route('owner.beranda') : route('admin.beranda') }}" class="flex items-center justify-center gap-gutter-sm px-gutter-md py-3 rounded-md bg-navy-hero text-on-navy-hero font-label text-label-lg">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_circle</span> Dashboard {{ auth()->user()->role }}
          </a>
        @else
          <a href="{{ route('login') }}" class="flex items-center justify-center gap-gutter-sm px-gutter-md py-3 rounded-md bg-navy-hero text-on-navy-hero font-label text-label-lg">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span> Login
          </a>
        @endauth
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
      <span>Pembayaran aman via Midtrans</span>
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