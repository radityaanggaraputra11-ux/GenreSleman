<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Forum GenRe Sleman')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f2f7fd;
            --surface: #ffffff;
            --surface-tint: #eef5fc;
            --border: #d8e6f5;
            --border-soft: #e2edf8;
            --navy: #0c3b7a;
            --blue: #1967d2;
            --blue-bright: #2b7de9;
            --blue-soft: #e3effd;
            --text: #0f2338;
            --muted: #5a728a;
            --radius-lg: 22px;
            --radius-md: 15px;
            --shadow-sm: 0 6px 20px rgba(12, 59, 122, 0.05);
            --shadow-md: 0 16px 36px rgba(12, 59, 122, 0.11);
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--bg-page);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }

        /* Navbar */
        .gs-nav-wrap,
        .gs-footer {
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }
        .gs-nav-wrap {
            position: sticky;
            top: 0;
            z-index: 60;
            background: linear-gradient(90deg, #0d47a1 0%, #1967d2 58%, #2e84f2 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 8px 24px rgba(13, 71, 161, 0.18);
        }
        .gs-nav-inner {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-width: 0;
        }
        .gs-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: -0.015em;
            white-space: nowrap;
            min-width: 0;
        }
        .gs-brand-text {
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .gs-brand-logo {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            object-fit: cover;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .gs-nav-collapse {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            flex: 1 1 auto;
            min-width: 0;
        }
        .gs-menu {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
            min-width: 0;
        }
        .gs-link {
            padding: 8px 13px;
            border-radius: 999px;
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.87rem;
            font-weight: 600;
            white-space: nowrap;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .gs-link:hover, .gs-link.is-active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }
        .gs-link:focus-visible,
        .gs-dd-btn:focus-visible,
        .gs-btn-nav:focus-visible,
        .gs-burger:focus-visible,
        .gs-btn-primary:focus-visible,
        .gs-btn-ghost:focus-visible,
        .gs-social-btn:focus-visible {
            outline: 2px solid #ffffff;
            outline-offset: 2px;
        }

        .gs-dd { position: relative; min-width: 0; }
        .gs-dd-btn {
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            padding: 8px 13px;
            border-radius: 999px;
            font-size: 0.87rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: inherit;
            white-space: nowrap;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .gs-dd-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.42);
        }
        .gs-dd-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 240px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 6px;
            box-shadow: var(--shadow-md);
            z-index: 90;
        }
        .gs-dd.is-open .gs-dd-menu { display: grid; gap: 2px; }
        .gs-dd-item {
            padding: 9px 12px;
            border-radius: 10px;
            font-size: 0.87rem;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            transition: background 0.14s ease, color 0.14s ease;
        }
        .gs-dd-item:hover {
            background: var(--blue-soft);
            color: var(--navy);
        }
        .gs-dd-divider { height: 1px; margin: 4px 8px; background: var(--border-soft); }

        .gs-auth-group { display: flex; align-items: center; gap: 8px; flex-shrink: 0; min-width: 0; }
        .gs-btn-nav {
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.45);
            background: transparent;
            color: #fff;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .gs-btn-nav:hover { background: rgba(255, 255, 255, 0.14); border-color: rgba(255, 255, 255, 0.7); }
        .gs-btn-nav--light { background: #fff; color: var(--navy); border-color: #fff; }
        .gs-btn-nav--light:hover { background: #eaf3ff; border-color: #eaf3ff; }

        .gs-mobile-bar { display: none; align-items: center; gap: 6px; flex: 0 0 auto; }
        .gs-burger {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            display: grid;
            place-items: center;
            cursor: pointer;
            font-family: inherit;
            flex-shrink: 0;
        }

        /* Layout & Reusable Components */
        .gs-main { flex: 1; min-width: 0; }
        .gs-container { max-width: 1200px; margin: 0 auto; padding: 32px 22px; }

        .gs-section { margin-top: 40px; scroll-margin-top: 86px; }
        .gs-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }
        .gs-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--navy);
        }
        .gs-section-title::before {
            content: "";
            width: 5px;
            height: 22px;
            border-radius: 999px;
            background: var(--blue);
        }

        .gs-card {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            min-width: 0;
        }
        .gs-card--interactive {
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }
        .gs-card--interactive:hover {
            transform: translateY(-3px);
            border-color: #c6def7;
            box-shadow: var(--shadow-md);
        }

        /* Reusable Squircle Icons */
        .gs-squircle {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: grid;
            place-items: center;
            flex-shrink: 0;
            transform: rotate(-3deg);
            transition: transform 0.18s ease;
        }
        .gs-squircle--sm { width: 40px; height: 40px; border-radius: 13px; }
        .gs-card--interactive:hover .gs-squircle { transform: rotate(0deg) scale(1.04); }
        .gs-squircle--blue   { background: #e6f0ff; color: #2563eb; }
        .gs-squircle--mint   { background: #e6f8ec; color: #16a34a; }
        .gs-squircle--violet { background: #f3e8ff; color: #9333ea; }
        .gs-squircle--amber  { background: #fff1e6; color: #ea580c; }
        .gs-squircle--teal   { background: #e0f7f6; color: #0f766e; }

        /* Reusable Grids & Headers */
        .gs-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 18px; }
        .gs-grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 18px; }
        .gs-grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(225px, 1fr)); gap: 16px; }

        .gs-page-head {
            margin-bottom: 24px;
            padding: 26px 28px;
            border-radius: var(--radius-lg);
            background: linear-gradient(135deg, #ffffff 0%, #edf5fe 100%);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }
        .gs-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 6px;
        }
        .gs-h1 { margin: 0 0 6px; font-size: clamp(1.55rem, 3vw, 2.15rem); font-weight: 800; letter-spacing: -0.02em; }
        .gs-lead { margin: 0; color: var(--muted); font-size: 0.96rem; line-height: 1.6; }
        .gs-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--navy);
            font-size: 0.76rem;
            font-weight: 700;
        }
        .gs-badge--po { background: #fff3e0; color: #b45309; }
        .gs-empty { padding: 34px 24px; text-align: center; grid-column: 1 / -1; }

        /* Forms & Buttons */
        .gs-input, .gs-select, .gs-textarea {
            width: 100%;
            max-width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #f9fcff;
            color: var(--text);
            font-family: inherit;
            font-size: 0.93rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }
        .gs-input:focus, .gs-select:focus, .gs-textarea:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(25, 103, 210, 0.14);
            background: #fff;
        }
        .gs-btn-primary {
            padding: 11px 20px;
            border-radius: 999px;
            border: 0;
            background: linear-gradient(135deg, #1967d2 0%, #2b7de9 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            box-shadow: 0 6px 18px rgba(25, 103, 210, 0.24);
            transition: filter 0.15s ease, transform 0.15s ease;
        }
        .gs-btn-primary:hover { filter: brightness(1.05); transform: translateY(-1px); }
        .gs-btn-ghost {
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--navy);
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.15s ease, border-color 0.15s ease;
        }
        .gs-btn-ghost:hover { background: var(--blue-soft); border-color: #bfd6f2; }

        .gs-flash-wrap { max-width: 1200px; margin: 18px auto 0; padding: 0 22px; }
        .gs-flash { padding: 12px 16px; border-radius: 14px; font-size: 0.9rem; font-weight: 600; border: 1px solid; }
        .gs-flash--ok { background: #eefaf3; border-color: #b7ebd0; color: #11663b; }
        .gs-flash--err { background: #fef2f2; border-color: #fecaca; color: #991b1b; }

        /* Footer */
        .gs-footer {
            margin-top: 56px;
            background: linear-gradient(90deg, #0b3c8a 0%, #1565d8 55%, #348bf5 100%);
            color: #fff;
        }
        .gs-footer-inner {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 26px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-width: 0;
        }
        .gs-footer-copy { font-size: 0.92rem; line-height: 1.55; }
        .gs-footer-sub { color: rgba(255, 255, 255, 0.84); font-size: 0.85rem; }
        .gs-socials { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .gs-social-btn {
            width: 40px;
            height: 40px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: grid;
            place-items: center;
            color: #fff;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .gs-social-btn:hover { transform: translateY(-2px); background: rgba(255, 255, 255, 0.3); }

        @media (max-width: 980px) {
            .gs-nav-inner {
                flex-wrap: wrap;
                padding: 10px 14px;
                gap: 10px;
            }
            .gs-brand {
                flex: 1 1 auto;
                min-width: 0;
                font-size: 0.92rem;
                gap: 8px;
            }
            .gs-brand-logo {
                width: 30px;
                height: 30px;
                border-radius: 9px;
            }
            .gs-mobile-bar {
                display: flex;
                flex: 0 0 auto;
                gap: 6px;
            }
            .gs-mobile-bar .gs-btn-nav {
                padding: 7px 11px;
                font-size: 0.78rem;
            }
            .gs-burger {
                width: 36px;
                height: 36px;
            }

            .gs-nav-collapse {
                display: none;
                flex: 0 0 100%;
                width: 100%;
                max-width: 100%;
                min-width: 0;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
                padding: 10px 0 4px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }
            .gs-nav-wrap.is-menu-open .gs-nav-collapse {
                display: flex;
            }

            .gs-menu,
            .gs-dd,
            .gs-nav-collapse .gs-auth-group {
                width: 100%;
                max-width: 100%;
                min-width: 0;
            }
            .gs-menu {
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }
            .gs-link {
                display: block;
                width: 100%;
                padding: 10px 12px;
                border-radius: 12px;
                white-space: normal;
            }
            .gs-link.is-active {
                background: #ffffff;
                color: var(--navy);
            }
            .gs-dd-btn {
                width: 100%;
                justify-content: space-between;
                border-radius: 12px;
                padding: 10px 12px;
                background: rgba(255, 255, 255, 0.16);
                border-color: rgba(255, 255, 255, 0.34);
            }
            .gs-dd-menu {
                position: static;
                width: 100%;
                min-width: 0;
                box-shadow: none;
                margin-top: 6px;
                background: #ffffff;
            }
            .gs-nav-collapse .gs-auth-group {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                padding-top: 8px;
                border-top: 1px solid rgba(255, 255, 255, 0.18);
            }
            .gs-nav-collapse .gs-btn-nav {
                width: 100%;
                justify-content: center;
                padding: 9px 10px;
            }

            .gs-container { padding: 22px 16px; }
            .gs-page-head { padding: 20px; }

            .gs-footer-inner {
                width: 100%;
                min-width: 0;
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 22px 14px;
                gap: 12px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $hasLogo = file_exists(public_path('images/logo-genre.png'));
        $isHome = request()->routeIs('beranda');
        $anchor = fn (string $id) => $isHome ? '#' . $id : route('beranda') . '#' . $id;

        $tentangUrl = \Illuminate\Support\Facades\Route::has('tentang-kami.index')
            ? route('tentang-kami.index')
            : $anchor('tentang-kami');
        $agendaUrl = \Illuminate\Support\Facades\Route::has('agenda-aksi.index')
            ? route('agenda-aksi.index')
            : $anchor('agenda-aksi');
        $jejakUrl = \Illuminate\Support\Facades\Route::has('jejak-momen.index')
            ? route('jejak-momen.index')
            : $anchor('jejak-momen');
        $timUrl = \Illuminate\Support\Facades\Route::has('tim-solid.index')
            ? route('tim-solid.index')
            : $anchor('tim-solid');
    @endphp

    <header class="gs-nav-wrap" id="gsNavWrap">
        <div class="gs-nav-inner">
            <a href="{{ route('beranda') }}" class="gs-brand">
                @if ($hasLogo)
                    <img src="{{ asset('images/logo-genre.png') }}" alt="Logo Forum GenRe Sleman" class="gs-brand-logo">
                @else
                    <span class="gs-brand-logo" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M12 3l7 4v5c0 5-3.2 8.2-7 9-3.8-.8-7-4-7-9V7l7-4z"/>
                        </svg>
                    </span>
                @endif
                <span class="gs-brand-text">Forum GenRe Sleman</span>
            </a>

            <div class="gs-mobile-bar">
                @auth
                    <a href="{{ route('profil.index') }}" class="gs-btn-nav gs-btn-nav--light">Akun</a>
                @else
                    <a href="{{ route('login') }}" class="gs-btn-nav">Masuk</a>
                @endauth
                <button type="button" class="gs-burger" id="gsBurgerBtn" aria-expanded="false" aria-controls="gsNavCollapse" aria-label="Buka menu navigasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>

            <div class="gs-nav-collapse" id="gsNavCollapse">
                <nav class="gs-menu" aria-label="Navigasi Utama">
                    <a href="{{ route('beranda') }}" class="gs-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}">Beranda</a>
                    <a href="{{ route('event.index') }}" class="gs-link {{ request()->routeIs('event.*') ? 'is-active' : '' }}">Event</a>
                    <a href="{{ route('shop.index') }}" class="gs-link {{ request()->routeIs('shop.*') ? 'is-active' : '' }}">Shop</a>
                    <a href="{{ route('layanan.index') }}" class="gs-link {{ request()->routeIs('layanan.*') ? 'is-active' : '' }}">Layanan</a>
                    <a href="{{ route('berita-acara.index') }}" class="gs-link {{ request()->routeIs('berita-acara.*') ? 'is-active' : '' }}">Berita Acara</a>

                    <div class="gs-dd" data-gs-dd>
                        <button type="button" class="gs-dd-btn" aria-expanded="false">
                            Jelajah
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                                <path d="M6 9l6 6 6-6"/>
                            </svg>
                        </button>
                        <div class="gs-dd-menu">
                            <a href="{{ $tentangUrl }}" class="gs-dd-item"><span>Tentang Kami</span><span>&rarr;</span></a>
                            <a href="{{ $agendaUrl }}" class="gs-dd-item"><span>Agenda Aksi (Proker)</span><span>&rarr;</span></a>
                            <a href="{{ $jejakUrl }}" class="gs-dd-item"><span>Jejak Momen (GDrive)</span><span>&rarr;</span></a>
                            <a href="{{ $timUrl }}" class="gs-dd-item"><span>Tim Solid</span><span>&rarr;</span></a>
                            <div class="gs-dd-divider" role="separator"></div>
                            <a href="{{ $anchor('quiz-seru') }}" class="gs-dd-item"><span>Quiz Seru &amp; Peringkat</span><span>#</span></a>
                            <a href="{{ $anchor('dampak-statistik') }}" class="gs-dd-item"><span>Dampak &amp; Statistik</span><span>#</span></a>
                        </div>
                    </div>
                </nav>

                <div class="gs-auth-group">
                    @auth
                        <a href="{{ route('profil.index') }}" class="gs-btn-nav">Akun</a>
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="gs-btn-nav" style="width:100%;">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="gs-btn-nav">Masuk</a>
                        <a href="{{ route('register') }}" class="gs-btn-nav gs-btn-nav--light">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status') || session('success'))
        <div class="gs-flash-wrap">
            <div class="gs-flash gs-flash--ok">{{ session('status') ?? session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="gs-flash-wrap">
            <div class="gs-flash gs-flash--err">{{ session('error') }}</div>
        </div>
    @endif

    <main class="gs-main">@yield('content')</main>

    <footer class="gs-footer">
        <div class="gs-footer-inner">
            <div class="gs-footer-copy">
                <div>&copy; {{ date('Y') }} <strong>Forum GenRe Sleman</strong></div>
                <div class="gs-footer-sub"> <strong>Website created by Raditya Anggara Putra</strong></div>
            </div>

            <div class="gs-socials" aria-label="Media Sosial">
                {{-- Ganti href="#" dengan link medsos resmi saat sudah siap --}}
                <a href="#" class="gs-social-btn" aria-label="Instagram" title="Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                    </svg>
                </a>
                <a href="#" class="gs-social-btn" aria-label="WhatsApp" title="WhatsApp">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.5 11.9a8.5 8.5 0 0 1-12.7 7.4L3 20.5l1.3-4.6A8.5 8.5 0 1 1 20.5 11.9z"/>
                    </svg>
                </a>
                <a href="#" class="gs-social-btn" aria-label="YouTube" title="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 0 0 2.4 7.2 28.4 28.4 0 0 0 2 12a28.4 28.4 0 0 0 .4 4.8 2.7 2.7 0 0 0 1.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 0 0 1.9-1.9A28.4 28.4 0 0 0 22 12a28.4 28.4 0 0 0-.4-4.8zM10 15.2V8.8l5.5 3.2L10 15.2z"/>
                    </svg>
                </a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const navWrap = document.getElementById('gsNavWrap');
            const burgerBtn = document.getElementById('gsBurgerBtn');
            const collapse = document.getElementById('gsNavCollapse');

            burgerBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = navWrap?.classList.toggle('is-menu-open') ?? false;
                burgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            collapse?.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    navWrap?.classList.remove('is-menu-open');
                    burgerBtn?.setAttribute('aria-expanded', 'false');
                });
            });

            const dropdowns = Array.from(document.querySelectorAll('[data-gs-dd]'));
            dropdowns.forEach((dd) => {
                const btn = dd.querySelector('.gs-dd-btn');
                btn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = !dd.classList.contains('is-open');
                    dropdowns.forEach((other) => {
                        other.classList.remove('is-open');
                        other.querySelector('.gs-dd-btn')?.setAttribute('aria-expanded', 'false');
                    });
                    if (willOpen) {
                        dd.classList.add('is-open');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                });
                dd.querySelectorAll('.gs-dd-item').forEach((link) => {
                    link.addEventListener('click', () => {
                        dd.classList.remove('is-open');
                        btn?.setAttribute('aria-expanded', 'false');
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (!navWrap?.contains(e.target)) {
                    navWrap?.classList.remove('is-menu-open');
                    burgerBtn?.setAttribute('aria-expanded', 'false');
                }
                dropdowns.forEach((dd) => {
                    dd.classList.remove('is-open');
                    dd.querySelector('.gs-dd-btn')?.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>