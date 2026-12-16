<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') — Fauzan Net</title>
  @include('partials.head-assets')
  <style>
    /* ===== Neumorphism panel: satu warna dasar, cahaya dari kiri-atas ===== */
    :root {
      --bg: #e4e9f1; --sd: #c1c9d9; --sl: #ffffff;
      --ink: #1c2740; --mute: #566580; --blue: #2f6fe4; --blue-d: #1f55bd;
    }
    body.panel { background: var(--bg); color: var(--ink); }

    .n-raised    { background: var(--bg); box-shadow: 10px 10px 22px var(--sd), -10px -10px 22px var(--sl); }
    .n-raised-sm { background: var(--bg); box-shadow: 6px 6px 14px var(--sd), -6px -6px 14px var(--sl); }
    .n-inset     { background: var(--bg); box-shadow: inset 5px 5px 11px var(--sd), inset -5px -5px 11px var(--sl); }
    .n-card      { border-radius: 24px; padding: 22px; }

    /* kartu ringkasan dengan warna lembut */
    .tint-blue  { background: linear-gradient(145deg, #eaf1fd, #d8e4f9); }
    .tint-green { background: linear-gradient(145deg, #e6f5ee, #d3ecdf); }
    .tint-amber { background: linear-gradient(145deg, #fbf3de, #f3e6c3); }
    .tint-rose  { background: linear-gradient(145deg, #fbe9ed, #f3d3da); }
    .ikon-tile  { width: 52px; height: 52px; border-radius: 16px; display: grid; place-items: center; background: var(--bg);
                  box-shadow: 5px 5px 11px rgba(120,134,160,.35), -5px -5px 11px rgba(255,255,255,.85); }
    .ikon-blue { color: #2f6fe4; } .ikon-green { color: #1f9d63; } .ikon-amber { color: #c58a00; } .ikon-rose { color: #d6455d; }

    /* sidebar pastel */
    .sidebar { width: 280px; flex-shrink: 0;
               background: linear-gradient(165deg, #e4edfd 0%, #d6e2f8 52%, #e5dff8 100%);
               box-shadow: 10px 10px 24px #b8c5e2, -10px -10px 24px #ffffff; }
    .nav-item { display: flex; align-items: center; gap: 12px; padding: 9px 12px; border-radius: 18px; font-weight: 600; font-size: 15px; color: #4a5a78; white-space: nowrap;
                transition: box-shadow .15s ease, background .15s ease, color .15s ease; }
    a.nav-item:hover { color: var(--blue-d); background: rgba(255,255,255,.45); box-shadow: 4px 4px 10px #c3cfe8, -4px -4px 10px #ffffff; }
    .nav-item.aktif { color: var(--blue-d); background: linear-gradient(145deg, #fbfdff, #e1ebfc); box-shadow: 6px 6px 14px #b8c5e2, -6px -6px 14px #ffffff; }
    .nav-item.nonaktif { opacity: .72; cursor: not-allowed; }
    .nav-ikon { width: 38px; height: 38px; border-radius: 13px; display: grid; place-items: center; flex-shrink: 0;
                box-shadow: 3px 3px 7px rgba(150,165,200,.45), -3px -3px 7px rgba(255,255,255,.9); }
    .ik-blue  { background: #d5e4fd; color: #2f6fe4; } .ik-rose  { background: #f8dbe2; color: #d6455d; }
    .ik-amber { background: #f7e9c2; color: #b57d00; } .ik-green { background: #cfeedc; color: #1f9d63; }
    .pill-soon { margin-left: auto; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; color: #5a6a88; background: rgba(255,255,255,.55);
                 box-shadow: inset 2px 2px 4px rgba(150,165,200,.4), inset -2px -2px 4px rgba(255,255,255,.9); }
    .kartu-pel { background: linear-gradient(145deg, #f0f5ff, #dce7fa); box-shadow: 6px 6px 14px #b8c5e2, -6px -6px 14px #ffffff; border-radius: 20px; }
    .sidebar .btn-n { background: linear-gradient(145deg, #f2f6ff, #dbe5fa); box-shadow: 5px 5px 12px #b8c5e2, -5px -5px 12px #ffffff; }
    .sidebar .btn-n:active { box-shadow: inset 3px 3px 7px #b8c5e2, inset -3px -3px 7px #ffffff; }
    .nav-item:focus-visible, .btn-n:focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; }

    .btn-n { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 0; border-radius: 14px; padding: 10px 16px; cursor: pointer;
             font-weight: 700; font-size: 14px; color: var(--ink); background: var(--bg);
             box-shadow: 6px 6px 13px var(--sd), -6px -6px 13px var(--sl); transition: box-shadow .15s ease; }
    .btn-n:active { box-shadow: inset 3px 3px 7px var(--sd), inset -3px -3px 7px var(--sl); }

    @media (min-width: 1024px) { #btn-menu { display: none; } }
    @media (max-width: 1023px) {
      .sidebar { position: fixed; top: 12px; bottom: 12px; left: 12px; z-index: 50; transform: translateX(-125%); transition: transform .25s ease; }
      .sidebar.buka { transform: none; }
      .tabir { position: fixed; inset: 0; z-index: 40; background: rgba(28,39,64,.35); display: none; }
      .tabir.buka { display: block; }
    }
    @media (prefers-reduced-motion: reduce) { .sidebar { transition: none; } }

    /* lencana status */
    .badge { display: inline-block; padding: 3px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .b-amber { background: #fcefc9; color: #6f4a00; } .b-green { background: #d6f0e2; color: #0b5a31; }
    .b-red   { background: #fadce2; color: #84192a; } .b-blue  { background: #dbe7fb; color: #153f92; }
    .b-gray  { background: #dfe4ec; color: #38435c; }

    /* daftar baris (pengganti tabel) */
    .baris-kepala, .baris { display: grid; gap: 10px 14px; align-items: center; }
    .baris-kepala { display: none; font-size: 12px; text-transform: uppercase; letter-spacing: .6px; color: var(--mute); font-weight: 700; padding: 0 16px 8px; }
    .baris { padding: 13px 16px; border-radius: 16px; font-size: 14px; box-shadow: inset 3px 3px 8px var(--sd), inset -3px -3px 8px var(--sl); grid-template-columns: 1fr 1fr; }
    .baris + .baris { margin-top: 10px; }
    .baris .kode { white-space: nowrap; }
    .baris .sel-label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; color: var(--mute); font-weight: 700; }
    @media (min-width: 768px) {
      .baris-kepala { display: grid; }
      .baris .sel-label { display: none; }
      .kol-pengajuan { grid-template-columns: 1.1fr 1.2fr 1fr 1fr auto; }
      .kol-booking { grid-template-columns: 1.5fr 1.1fr 1.3fr 1fr auto; }
    }

    /* batang kemajuan */
    .trek { height: 14px; border-radius: 999px; box-shadow: inset 3px 3px 7px var(--sd), inset -3px -3px 7px var(--sl); overflow: hidden; }
    .isi  { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #5a98fb, #2f6fe4); }

    .daftar-item { padding: 12px 14px; border-radius: 16px; box-shadow: inset 3px 3px 8px var(--sd), inset -3px -3px 8px var(--sl); }
    .judul-kartu { font-family: 'Archivo', sans-serif; font-weight: 700; font-size: 18px; color: var(--ink); }
    .redup { color: var(--mute); }
  </style>
</head>
<body class="panel font-body min-h-screen">

@php
  $user = auth()->user();
  $peran = $user->role;
  $menu = $peran === 'owner'
    ? [['Dashboard', 'space_dashboard', 'owner.beranda', true, 'blue'], ['Laporan', 'analytics', null, false, 'green']]
    : [['Dashboard', 'space_dashboard', 'admin.beranda', true, 'blue'], ['Pengajuan', 'assignment_turned_in', null, false, 'rose'], ['Data Booking', 'event_note', null, false, 'amber'], ['Data PC', 'computer', null, false, 'green']];
  $inisial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="tabir" id="tabir"></div>

<div class="flex min-h-screen p-3 lg:p-4 gap-4">

  {{-- ===== Sidebar ===== --}}
  <aside class="sidebar n-raised rounded-[28px] p-5 flex flex-col gap-6 lg:sticky lg:top-4 lg:h-[calc(100vh-2rem)]" id="sidebar" aria-label="Menu panel">
    <div class="flex items-center gap-3 px-1">
      <span class="inline-grid place-items-center w-11 h-11 rounded-2xl text-white" style="background:linear-gradient(145deg,#3c7cf0,#1f55bd);box-shadow:5px 5px 11px var(--sd),-5px -5px 11px var(--sl)">
        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">wifi</span>
      </span>
      <div class="leading-tight">
        <p class="font-headline text-[19px] font-bold">Fauzan Net</p>
        <p class="text-[11px] font-bold tracking-widest uppercase redup">Panel {{ $peran === 'owner' ? 'Owner' : 'Admin' }}</p>
      </div>
    </div>

    <nav class="flex flex-col gap-2" aria-label="Navigasi panel">
      @foreach ($menu as [$nama, $ikon, $rute, $tersedia, $warna])
        @if ($tersedia)
          <a href="{{ route($rute) }}" class="nav-item {{ request()->routeIs($rute) ? 'aktif' : '' }}" @if (request()->routeIs($rute)) aria-current="page" @endif>
            <span class="nav-ikon ik-{{ $warna }}"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $ikon }}</span></span> {{ $nama }}
          </a>
        @else
          <span class="nav-item nonaktif" aria-disabled="true" title="Segera hadir">
            <span class="nav-ikon ik-{{ $warna }}"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $ikon }}</span></span> {{ $nama }}
            <span class="pill-soon">Segera</span>
          </span>
        @endif
      @endforeach
    </nav>

    <div class="mt-auto flex flex-col gap-3">
      <a href="{{ route('booking.index') }}" class="kartu-pel p-4 flex items-center gap-3 text-[14px] font-semibold hover:text-[#1f55bd]">
        <span class="nav-ikon ik-blue"><span class="material-symbols-outlined text-[22px]" aria-hidden="true">storefront</span></span>
        <span>Lihat halaman<br>pelanggan</span>
      </a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-n w-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span> Keluar</button>
      </form>
    </div>
  </aside>

  {{-- ===== Konten utama ===== --}}
  <div class="flex-1 min-w-0 flex flex-col gap-5">
    <header class="n-raised rounded-[24px] px-4 sm:px-6 py-3 flex items-center gap-3">
      <button type="button" id="btn-menu" class="btn-n lg:hidden !px-3" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
      </button>
      <div class="leading-tight">
        <p class="font-headline text-[18px] font-bold">@yield('title', 'Dashboard')</p>
        <p class="text-[13px] redup">{{ $tanggal ?? '' }}</p>
      </div>
      <div class="ml-auto flex items-center gap-3">
        <div class="hidden sm:block text-right leading-tight">
          <p class="text-[14px] font-bold">{{ $user->name }}</p>
          <p class="text-[12px] redup capitalize">{{ $peran }}</p>
        </div>
        <span class="inline-grid place-items-center w-11 h-11 rounded-full font-bold text-white" style="background:linear-gradient(145deg,#3c7cf0,#1f55bd);box-shadow:4px 4px 9px var(--sd),-4px -4px 9px var(--sl)" aria-hidden="true">{{ $inisial }}</span>
      </div>
    </header>

    <main class="flex flex-col gap-5">
      @yield('content')
    </main>

    <p class="text-center text-[12px] redup pb-2">Fauzan Net · Panel {{ $peran === 'owner' ? 'Owner' : 'Admin' }}</p>
  </div>
</div>

<script>
  (function () {
    var sb = document.getElementById('sidebar'), tb = document.getElementById('tabir'), bt = document.getElementById('btn-menu');
    function atur(buka) { sb.classList.toggle('buka', buka); tb.classList.toggle('buka', buka); bt.setAttribute('aria-expanded', buka ? 'true' : 'false'); }
    bt.addEventListener('click', function () { atur(!sb.classList.contains('buka')); });
    tb.addEventListener('click', function () { atur(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') atur(false); });
  })();
</script>
@stack('scripts')
</body>
</html>