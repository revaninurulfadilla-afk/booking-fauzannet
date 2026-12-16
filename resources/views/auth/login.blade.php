<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login — Fauzan Net</title>
  @include('partials.head-assets')
  <style>
    /* ===== Neumorphism: satu warna dasar, cahaya dari kiri-atas ===== */
    :root {
      --bg: #e4e9f1;
      --shadow-dark: #c1c9d9;
      --shadow-light: #ffffff;
      --ink: #1c2740;
      --mute: #566580;
      --blue: #2f6fe4;
      --blue-deep: #1f55bd;
      --panel: #d9e5f8;
      --panel-dark: #b3c3de;
      --panel-light: #f1f6ff;
      --danger: #b3261e;
    }
    body.neu { background: var(--bg); color: var(--ink); }

    .neu-card   { background: var(--bg); border-radius: 36px; box-shadow: 20px 20px 44px var(--shadow-dark), -20px -20px 44px var(--shadow-light); overflow: hidden; }
    .neu-panel  { background: linear-gradient(150deg, #dfe9fa, #c9d9f3); }
    .neu-raised { background: var(--bg); box-shadow: 9px 9px 20px var(--shadow-dark), -9px -9px 20px var(--shadow-light); }
    .neu-inset  { background: var(--bg); box-shadow: inset 6px 6px 12px var(--shadow-dark), inset -6px -6px 12px var(--shadow-light); }

    /* bentuk pada panel kiri memakai bayangan bernuansa biru */
    .shape { position: absolute; display: grid; place-items: center; background: linear-gradient(145deg, #e6effc, #cddcf4);
             box-shadow: 10px 10px 22px var(--panel-dark), -10px -10px 22px var(--panel-light); color: var(--blue); }
    .shape-ring { background: transparent; box-shadow: inset 9px 9px 18px var(--panel-dark), inset -9px -9px 18px var(--panel-light); }
    @keyframes melayang { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
    .melayang   { animation: melayang 6s ease-in-out infinite; }
    .melayang-2 { animation: melayang 7.5s ease-in-out infinite reverse; }
    @media (prefers-reduced-motion: reduce) { .melayang, .melayang-2 { animation: none; } }

    /* !important dipakai karena plugin "forms" milik Tailwind ikut menimpa gaya <input> */
    .neu-input,
    input.neu-input[type="text"],
    input.neu-input[type="password"] {
      display: block; width: 100%;
      border: 0 !important; border-radius: 16px !important;
      background-color: var(--bg) !important; color: var(--ink);
      padding: 15px 54px 15px 52px !important; font-size: 15px; line-height: 22px;
      box-shadow: inset 6px 6px 12px var(--shadow-dark), inset -6px -6px 12px var(--shadow-light) !important;
    }
    .neu-input::placeholder { color: #66758f; opacity: 1; }
    .neu-input:focus,
    input.neu-input[type="text"]:focus,
    input.neu-input[type="password"]:focus {
      outline: 2px solid var(--blue) !important; outline-offset: 3px !important;
      box-shadow: inset 6px 6px 12px var(--shadow-dark), inset -6px -6px 12px var(--shadow-light) !important;
    }
    .neu-input.invalid { outline: 2px solid var(--danger) !important; outline-offset: 3px !important; }
    .ikon-input { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); pointer-events: none; color: var(--mute); }

    .neu-btn { border: 0; border-radius: 16px; color: #fff; font-weight: 700; letter-spacing: .2px; cursor: pointer;
               background: linear-gradient(145deg, #3c7cf0, var(--blue-deep));
               box-shadow: 9px 9px 18px var(--shadow-dark), -9px -9px 18px var(--shadow-light);
               transition: box-shadow .15s ease, transform .15s ease; }
    .neu-btn:hover  { transform: translateY(-1px); }
    .neu-btn:active { transform: translateY(0); box-shadow: inset 5px 5px 10px #1a47a0, inset -5px -5px 10px #4a86f5; }
    .neu-btn:focus-visible, .neu-link:focus-visible, .neu-eye:focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; }

    .neu-link { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 16px; color: var(--ink); font-weight: 600;
                background: var(--bg); box-shadow: 7px 7px 15px var(--shadow-dark), -7px -7px 15px var(--shadow-light); transition: box-shadow .15s ease; }
    .neu-link:active { box-shadow: inset 4px 4px 9px var(--shadow-dark), inset -4px -4px 9px var(--shadow-light); }

    .neu-eye { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border: 0; border-radius: 12px;
               display: grid; place-items: center; color: var(--mute); background: var(--bg); cursor: pointer;
               box-shadow: 4px 4px 9px var(--shadow-dark), -4px -4px 9px var(--shadow-light); }
    .neu-eye:active { box-shadow: inset 3px 3px 6px var(--shadow-dark), inset -3px -3px 6px var(--shadow-light); }

    .neu-check input { position: absolute; opacity: 0; width: 1px; height: 1px; }
    .neu-check .kotak { width: 24px; height: 24px; border-radius: 8px; display: grid; place-items: center; color: transparent;
                        background: var(--bg); box-shadow: inset 3px 3px 6px var(--shadow-dark), inset -3px -3px 6px var(--shadow-light); transition: color .15s; }
    .neu-check input:checked + .kotak { color: var(--blue); }
    .neu-check input:focus-visible + .kotak { outline: 2px solid var(--blue); outline-offset: 3px; }
  </style>
</head>
<body class="neu font-body min-h-screen">

<main class="min-h-screen flex items-center justify-center px-4 py-10">
  <div class="neu-card w-full max-w-5xl grid md:grid-cols-2">

    {{-- ===== Panel kiri: ilustrasi timbul ===== --}}
    <section class="neu-panel relative hidden md:flex flex-col justify-between p-10 min-h-[560px]" aria-hidden="true">
      <div>
        <div class="flex items-center gap-3">
          <span class="inline-grid place-items-center w-11 h-11 rounded-2xl text-white" style="background:linear-gradient(145deg,#3c7cf0,#1f55bd);box-shadow:5px 5px 12px var(--panel-dark),-5px -5px 12px var(--panel-light)">
            <span class="material-symbols-outlined text-[24px]">wifi</span>
          </span>
          <span class="font-headline text-[22px] font-bold" style="color:var(--ink)">Fauzan Net</span>
        </div>
        <p class="mt-4 font-body text-[15px] leading-6" style="color:var(--mute)">Panel pengelola layanan warnet<br>untuk Admin dan Owner.</p>
      </div>

      {{-- gugus bentuk timbul (ilustrasi asli, bukan gambar tempelan) --}}
      <div class="relative mx-auto w-full max-w-[340px] h-[290px]">
        <span class="shape shape-ring rounded-full" style="width:230px;height:230px;left:55px;top:30px"></span>
        <span class="shape rounded-full melayang" style="width:150px;height:150px;left:95px;top:70px"><span class="material-symbols-outlined" style="font-size:72px">wifi</span></span>
        <span class="shape rounded-[26px] melayang-2" style="width:96px;height:96px;left:0;top:10px"><span class="material-symbols-outlined" style="font-size:44px">desktop_windows</span></span>
        <span class="shape rounded-[26px] melayang" style="width:86px;height:86px;right:0;bottom:10px"><span class="material-symbols-outlined" style="font-size:40px">sports_esports</span></span>
        <span class="shape rounded-full melayang-2" style="width:150px;height:58px;left:8px;bottom:8px;border-radius:999px"><span class="material-symbols-outlined" style="font-size:32px">keyboard</span></span>
        <span class="shape rounded-full melayang" style="width:58px;height:58px;right:18px;top:0"><span class="material-symbols-outlined" style="font-size:28px">bolt</span></span>
      </div>

      <p class="font-body text-[14px]" style="color:var(--mute)">
        Pelanggan?
        <a href="{{ route('booking.index') }}" class="font-bold underline underline-offset-4" style="color:var(--blue-deep)">Booking PC di sini</a>
      </p>
    </section>

    {{-- ===== Panel kanan: formulir ===== --}}
    <section class="p-7 sm:p-12 flex flex-col justify-center">
      <div class="md:hidden flex items-center gap-3 mb-8">
        <span class="inline-grid place-items-center w-11 h-11 rounded-2xl text-white" style="background:linear-gradient(145deg,#3c7cf0,#1f55bd)"><span class="material-symbols-outlined text-[24px]">wifi</span></span>
        <span class="font-headline text-[20px] font-bold">Fauzan Net</span>
      </div>

      <h1 class="font-display text-[40px] leading-[46px] font-bold" style="color:var(--ink)">Login</h1>
      <p class="mt-2 mb-8 text-[15px]" style="color:var(--mute)">Khusus Admin dan Owner Fauzan Net.</p>

      @if ($errors->any())
        <div role="alert" class="neu-inset rounded-2xl px-4 py-3 mb-6 flex items-start gap-3 text-[14px]" style="color:var(--danger)">
          <span class="material-symbols-outlined text-[20px] mt-0.5" aria-hidden="true">error</span>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form method="POST" action="{{ route('login.proses') }}" class="flex flex-col gap-6" novalidate>
        @csrf

        <div class="flex flex-col gap-2">
          <label for="username" class="text-[14px] font-bold">Username</label>
          <div class="relative">
            <span class="material-symbols-outlined ikon-input text-[22px]" aria-hidden="true">person</span>
            <input id="username" name="username" type="text" autocomplete="username" autofocus required
                   value="{{ old('username') }}" placeholder="Contoh: admin"
                   class="neu-input {{ $errors->has('username') ? 'invalid' : '' }}">
          </div>
        </div>

        <div class="flex flex-col gap-2">
          <label for="password" class="text-[14px] font-bold">Password</label>
          <div class="relative">
            <span class="material-symbols-outlined ikon-input text-[22px]" aria-hidden="true">lock</span>
            <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan password"
                   class="neu-input {{ $errors->has('password') ? 'invalid' : '' }}">
            <button type="button" id="btn-lihat" class="neu-eye" aria-label="Tampilkan password" aria-pressed="false">
              <span class="material-symbols-outlined text-[20px]" id="ikon-lihat" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <label class="neu-check inline-flex items-center gap-3 cursor-pointer self-start text-[14px]" style="color:var(--mute)">
          <input type="checkbox" name="ingat" value="1" @checked(old('ingat'))>
          <span class="kotak"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span></span>
          Ingat saya di perangkat ini
        </label>

        <button type="submit" class="neu-btn w-full py-4 text-[16px]">Masuk</button>
      </form>

      <div class="flex items-center gap-4 my-6" aria-hidden="true">
        <span class="flex-1 h-px" style="background:#c8d0de"></span>
        <span class="text-[13px]" style="color:var(--mute)">atau</span>
        <span class="flex-1 h-px" style="background:#c8d0de"></span>
      </div>

      <a href="{{ route('booking.index') }}" class="neu-link w-full py-3.5 text-[15px]">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">desktop_windows</span> Kembali ke Booking PC
      </a>
    </section>
  </div>
</main>

<script>
  (function () {
    const input = document.getElementById('password');
    const tombol = document.getElementById('btn-lihat');
    const ikon = document.getElementById('ikon-lihat');
    tombol.addEventListener('click', function () {
      const tampil = input.type === 'password';
      input.type = tampil ? 'text' : 'password';
      ikon.textContent = tampil ? 'visibility_off' : 'visibility';
      tombol.setAttribute('aria-pressed', tampil ? 'true' : 'false');
      tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
  })();
</script>
</body>
</html>