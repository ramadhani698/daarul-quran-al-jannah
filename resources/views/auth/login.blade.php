<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Dashboard | Daarul Qur'an Al-Jannah</title>

    {{-- Ganti path ini kalau nama/lokasi logo kamu beda --}}
    @php($logo = asset('images/logo2-removebg-preview.png'))
    <link rel="icon" href="{{ $logo }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Lora:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --maroon: #a70e13;
            --maroon-dark: #6f080c;
            --gold: #f4c430;
            --green: #4e733a;
            --cream: #fdf9f0;
            --ink: #2b1a14;
            --muted: #7a6a5c;
            --line: #e6dbc4;
            --ease: cubic-bezier(.2, .7, .2, 1);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body { height: 100%; margin: 0; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--ink);
            background: var(--cream);
            -webkit-font-smoothing: antialiased;
        }

        .dq-page {
            min-height: 100dvh;
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }

        /* ============ PANEL KIRI (tema pesantren) ============ */
        .dq-aside {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 32px;
            padding: 48px 56px;
            color: var(--cream);
            background: radial-gradient(120% 90% at 20% 10%, #c01c22 0%, var(--maroon) 42%, var(--maroon-dark) 100%);
        }

        /* pola bintang delapan (khatam) khas ornamen Islam */
        .dq-aside::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: .2;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='none' stroke='%23f4c430' stroke-width='1'%3E%3Crect x='20' y='20' width='40' height='40'/%3E%3Crect x='20' y='20' width='40' height='40' transform='rotate(45 40 40)'/%3E%3Ccircle cx='40' cy='40' r='6'/%3E%3C/g%3E%3C/svg%3E");
            -webkit-mask-image: radial-gradient(ellipse at 50% 45%, #000 15%, transparent 75%);
            mask-image: radial-gradient(ellipse at 50% 45%, #000 15%, transparent 75%);
        }

        /* garis emas tipis di tepi panel */
        .dq-aside::after {
            content: "";
            position: absolute;
            top: 0; right: 0; bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, transparent, var(--gold) 30%, var(--gold) 70%, transparent);
            opacity: .7;
        }

        .dq-aside > * { position: relative; z-index: 1; }

        .dq-bismillah {
            font-family: 'Amiri', serif;
            font-size: 1.9rem;
            line-height: 1.5;
            color: var(--gold);
            text-align: center;
            margin: 0;
        }

        .dq-brand { text-align: center; }

        .dq-emblem {
            position: relative;
            width: 176px;
            height: 176px;
            margin: 0 auto 28px;
            display: grid;
            place-items: center;
        }

        .dq-emblem svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            animation: dq-spin 90s linear infinite;
        }

        .dq-logo {
            width: 96px;
            height: 96px;
            padding: 12px;
            border-radius: 50%;
            background: var(--cream);
            box-shadow: 0 0 0 3px rgba(244, 196, 48, .55), 0 14px 30px rgba(0, 0, 0, .28);
            display: grid;
            place-items: center;
        }

        .dq-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }

        .dq-brand h1 {
            font-family: 'Lora', serif;
            font-weight: 700;
            font-size: clamp(1.7rem, 2.6vw, 2.3rem);
            line-height: 1.2;
            margin: 0 0 10px;
            letter-spacing: .2px;
        }

        .dq-brand p {
            margin: 0 auto;
            max-width: 34ch;
            font-size: .95rem;
            line-height: 1.7;
            color: rgba(253, 249, 240, .8);
        }

        .dq-verse {
            margin: 0;
            padding-top: 20px;
            text-align: center;
            border-top: 1px solid rgba(244, 196, 48, .35);
        }

        .dq-verse .ar {
            font-family: 'Amiri', serif;
            font-size: 1.45rem;
            line-height: 1.8;
            color: var(--gold);
            display: block;
        }

        .dq-verse .id {
            display: block;
            margin-top: 6px;
            font-family: 'Lora', serif;
            font-size: .95rem;
            line-height: 1.6;
            color: rgba(253, 249, 240, .9);
        }

        .dq-verse .src {
            display: block;
            margin-top: 4px;
            font-size: .8rem;
            color: rgba(253, 249, 240, .6);
        }

        /* ============ PANEL KANAN (form) ============ */
        .dq-main {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

        .dq-card { width: 100%; max-width: 400px; }

        .dq-card h2 {
            font-family: 'Lora', serif;
            font-weight: 700;
            font-size: 1.85rem;
            line-height: 1.25;
            margin: 0;
            color: var(--maroon);
        }

        .dq-rule {
            display: block;
            height: 3px;
            width: 56px;
            margin: 14px 0 16px;
            border-radius: 3px;
            background: linear-gradient(90deg, var(--gold), var(--maroon));
            transform-origin: left;
        }

        .dq-sub { margin: 0 0 28px; color: var(--muted); font-size: .95rem; line-height: 1.6; }

        .dq-group { margin-bottom: 18px; }

        .dq-label {
            display: block;
            margin-bottom: 7px;
            font-size: .88rem;
            font-weight: 600;
            color: var(--ink);
        }

        .dq-field { position: relative; }

        .dq-field .ico {
            position: absolute;
            left: 14px;
            top: 50%;
            width: 19px;
            height: 19px;
            transform: translateY(-50%);
            color: #b2a58f;
            pointer-events: none;
            transition: color .25s var(--ease);
        }

        .dq-input {
            width: 100%;
            height: 50px;
            padding: 0 46px 0 44px;
            font: inherit;
            font-size: .98rem;
            color: var(--ink);
            background: #fff;
            border: 1.5px solid var(--line);
            border-radius: 12px;
            outline: none;
            transition: border-color .25s var(--ease), box-shadow .25s var(--ease), background-color .25s var(--ease);
        }

        .dq-input::placeholder { color: #b9ad99; }

        .dq-input:hover { border-color: #d6c7a4; }

        .dq-input:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 4px rgba(244, 196, 48, .3);
        }

        .dq-field:focus-within .ico { color: var(--maroon); }

        .dq-input.is-invalid { border-color: var(--maroon); background: #fff7f5; }

        .dq-error {
            margin: 7px 0 0;
            font-size: .84rem;
            line-height: 1.5;
            color: var(--maroon);
            animation: dq-shake .4s var(--ease);
        }

        .dq-eye {
            position: absolute;
            right: 6px;
            top: 50%;
            width: 38px;
            height: 38px;
            transform: translateY(-50%);
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #a89a82;
            cursor: pointer;
            transition: color .2s, background-color .2s;
        }

        .dq-eye:hover { color: var(--maroon); background: rgba(167, 14, 19, .06); }
        .dq-eye svg { width: 20px; height: 20px; }
        .dq-eye .off { display: none; }
        .dq-eye.is-on .on { display: none; }
        .dq-eye.is-on .off { display: block; }

        .dq-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 4px 0 24px;
        }

        .dq-check {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: .88rem;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .dq-check input {
            appearance: none;
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            margin: 0;
            display: grid;
            place-items: center;
            border: 1.5px solid #cdbf9f;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            transition: background-color .2s var(--ease), border-color .2s var(--ease), transform .2s var(--ease);
        }

        .dq-check input::after {
            content: "";
            width: 5px;
            height: 10px;
            margin-top: -2px;
            border: solid #fff;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) scale(0);
            transition: transform .2s var(--ease);
        }

        .dq-check input:checked { background: var(--green); border-color: var(--green); }
        .dq-check input:checked::after { transform: rotate(45deg) scale(1); }
        .dq-check input:active { transform: scale(.92); }

        .dq-link {
            font-size: .88rem;
            font-weight: 500;
            color: var(--maroon);
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border-color .2s;
        }

        .dq-link:hover { border-bottom-color: var(--maroon); }

        .dq-btn {
            position: relative;
            width: 100%;
            height: 52px;
            overflow: hidden;
            border: 0;
            border-radius: 12px;
            font: inherit;
            font-weight: 600;
            font-size: 1rem;
            color: var(--cream);
            background: linear-gradient(135deg, #c01c22, var(--maroon) 55%, var(--maroon-dark));
            box-shadow: 0 10px 22px -8px rgba(167, 14, 19, .6);
            cursor: pointer;
            transition: transform .25s var(--ease), box-shadow .25s var(--ease), filter .25s var(--ease);
        }

        /* kilau emas pas hover */
        .dq-btn::before {
            content: "";
            position: absolute;
            top: 0; left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(244, 196, 48, .45), transparent);
            transform: skewX(-20deg);
            transition: left .7s var(--ease);
        }

        .dq-btn:hover { transform: translateY(-2px); box-shadow: 0 16px 28px -10px rgba(167, 14, 19, .65); }
        .dq-btn:hover::before { left: 120%; }
        .dq-btn:active { transform: translateY(0); filter: brightness(.95); }

        .dq-btn .spin {
            position: absolute;
            inset: 0;
            margin: auto;
            width: 22px;
            height: 22px;
            border: 2.5px solid rgba(253, 249, 240, .35);
            border-top-color: var(--gold);
            border-radius: 50%;
            opacity: 0;
            animation: dq-spin .8s linear infinite;
        }

        .dq-btn .label { transition: opacity .2s; }
        .dq-btn.is-loading { pointer-events: none; filter: brightness(.95); }
        .dq-btn.is-loading .label { opacity: 0; }
        .dq-btn.is-loading .spin { opacity: 1; }

        .dq-alert {
            margin-bottom: 20px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: .9rem;
            line-height: 1.5;
            color: #2f4a21;
            background: #eef4e8;
            border: 1px solid #cfe0c2;
        }

        .dq-foot {
            margin-top: 36px;
            text-align: center;
            font-size: .82rem;
            color: var(--muted);
        }

        .dq-foot a { margin-left: 4px; }

        /* focus keyboard tetap kelihatan */
        .dq-btn:focus-visible,
        .dq-eye:focus-visible,
        .dq-link:focus-visible,
        .dq-check input:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 2px;
        }

        /* ============ ANIMASI ============ */
        /* satu urutan masuk pas halaman dibuka */
        .dq-in { animation: dq-rise .9s var(--ease) both; animation-delay: var(--d, 0s); }
        .dq-rule { animation: dq-draw .9s var(--ease) .55s both; }

        @keyframes dq-rise {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: none; }
        }

        @keyframes dq-draw {
            from { transform: scaleX(0); }
            to   { transform: scaleX(1); }
        }

        @keyframes dq-spin { to { transform: rotate(360deg); } }

        @keyframes dq-shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-4px); }
            75% { transform: translateX(4px); }
        }

                /* Tombol Google Elegan */
        .dq-btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 13px 20px;
            border-radius: 999px;
            background: #ffffff;
            color: #374151;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid var(--line);
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
            transition: all 0.2s var(--ease);
        }
        .dq-btn-google:hover {
            background: #fafaf9;
            border-color: #d6cbba;
            color: #111827;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            text-decoration: none;
        }
        .dq-btn-google:active {
            transform: scale(0.99);
        }

        /* ============ RESPONSIF ============ */
        @media (max-width: 900px) {
            .dq-page { grid-template-columns: 1fr; }

            .dq-aside {
                gap: 14px;
                padding: calc(28px + env(safe-area-inset-top, 0px)) 24px 40px;
                border-radius: 0 0 28px 28px;
            }

            .dq-aside::after { display: none; }
            .dq-bismillah { font-size: 1.5rem; }
            .dq-emblem { width: 128px; height: 128px; margin-bottom: 16px; }
            .dq-logo { width: 72px; height: 72px; padding: 9px; }
            .dq-brand h1 { font-size: 1.5rem; margin-bottom: 0; }
            .dq-brand p, .dq-verse { display: none; }

            .dq-main { padding: 32px 22px calc(32px + env(safe-area-inset-bottom, 0px)); }
            .dq-card h2 { font-size: 1.6rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
<div class="dq-page">

    {{-- ===== Panel kiri: identitas pesantren ===== --}}
    <aside class="dq-aside" aria-hidden="false">
        <p class="dq-bismillah dq-in" style="--d:.05s">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>

        <div class="dq-brand">
            <div class="dq-emblem dq-in" style="--d:.15s">
                <svg viewBox="0 0 200 200" fill="none" stroke="#f4c430" stroke-width="1.4" aria-hidden="true">
                    <rect x="38" y="38" width="124" height="124" opacity=".85"/>
                    <rect x="38" y="38" width="124" height="124" transform="rotate(45 100 100)" opacity=".85"/>
                    <circle cx="100" cy="100" r="86" stroke-dasharray="2 6" opacity=".7"/>
                </svg>
                <div class="dq-logo">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo Daarul Qur'an Al-Jannah" onerror="this.style.display='none'">
                </div>
            </div>

            <h1 class="dq-in" style="--d:.3s">Daarul Qur'an Al-Jannah</h1>
            <p class="dq-in" style="--d:.4s">Panel pengelola website pesantren: berita, donasi, dan data santri dalam satu tempat.</p>
        </div>

        <blockquote class="dq-verse dq-in" style="--d:.5s">
            <span class="ar">خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ</span>
            <span class="id">Sebaik-baik kalian adalah yang belajar Al-Qur'an dan mengajarkannya.</span>
            <span class="src">HR. Bukhari</span>
        </blockquote>
    </aside>

    {{-- ===== Panel kanan: form login ===== --}}
    <main class="dq-main">
        <div class="dq-card">

            <h2 class="dq-in" style="--d:.2s">Assalamu'alaikum</h2>
            <span class="dq-rule" aria-hidden="true"></span>
            <p class="dq-sub dq-in" style="--d:.3s">Silakan masuk untuk mengelola dashboard pesantren.</p>

            @if (session('status'))
                <div class="dq-alert dq-in" style="--d:.3s" role="status">{{ session('status') }}</div>
            @endif

            {{-- Tambahkan alert error jika akun google tidak terdaftar --}}
            @if (session('error'))
                <div class="dq-alert dq-in" style="--d:.3s; background: #fee2e2; color: #991b1b; border: 1px solid #f87171;" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf

                <!-- Email -->
                <div class="dq-group dq-in" style="--d:.4s">
                    <label class="dq-label" for="email">Email</label>
                    <div class="dq-field">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 8 8 6 8-6"/></svg>
                        <input id="email" class="dq-input @error('email') is-invalid @enderror"
                               type="email" name="email" value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               required autofocus autocomplete="username"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    </div>
                    @error('email')
                        <p class="dq-error" id="email-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="dq-group dq-in" style="--d:.48s">
                    <label class="dq-label" for="password">Kata sandi</label>
                    <div class="dq-field">
                        <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        <input id="password" class="dq-input @error('password') is-invalid @enderror"
                               type="password" name="password"
                               placeholder="Masukkan kata sandi"
                               required autocomplete="current-password"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        <button type="button" class="dq-eye" id="togglePw" aria-label="Tampilkan kata sandi">
                            <svg class="on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 5.1A10.4 10.4 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.5 6.6A16.6 16.6 0 0 0 2 12s3.6 7 10 7a9.7 9.7 0 0 0 4.2-.9"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="dq-error" id="password-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember me + lupa password -->
                <div class="dq-row dq-in" style="--d:.56s">
                    <label for="remember_me" class="dq-check">
                        <input id="remember_me" type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>

                    <!-- @if (Route::has('password.request'))
                        <a class="dq-link" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif -->
                </div>

                <div class="dq-in" style="--d:.64s">
                    <button type="submit" class="dq-btn" id="loginBtn">
                        <span class="label">Masuk</span>
                        <span class="spin" aria-hidden="true"></span>
                    </button>
                </div>
            </form>

            {{-- Pembatas Garis 'atau' --}}
            <div class="dq-in" style="--d:.68s; display: flex; align-items: center; margin: 24px 0 16px; color: var(--muted); font-size: 0.85rem;">
                <span style="flex: 1; height: 1px; background: var(--line);"></span>
                <span style="padding: 0 12px;">atau</span>
                <span style="flex: 1; height: 1px; background: var(--line);"></span>
            </div>

            {{-- Tombol Lanjutkan dengan Google --}}
            <div class="dq-in" style="--d:.72s">
                <a href="{{ route('auth.google') }}" class="dq-btn-google">
                    <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </a>
            </div>

            <p class="dq-foot dq-in" style="--d:.72s">
                &copy; {{ date('Y') }} Daarul Qur'an Al-Jannah
                <a class="dq-link" href="{{ url('/') }}">Kembali ke website</a>
            </p>
        </div>
    </main>
</div>

<script>
    (function () {
        var form = document.getElementById('loginForm');
        var btn = document.getElementById('loginBtn');
        var pw = document.getElementById('password');
        var eye = document.getElementById('togglePw');

        // tampilkan / sembunyikan kata sandi
        eye.addEventListener('click', function () {
            var show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            eye.classList.toggle('is-on', show);
            eye.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });

        // status loading pas submit (cegah klik ganda)
        form.addEventListener('submit', function () {
            if (!form.checkValidity()) return;
            btn.classList.add('is-loading');
        });

        // balikin tombol kalau user tekan "back" dan halaman diambil dari cache
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) btn.classList.remove('is-loading');
        });
    })();
</script>
</body>
</html>