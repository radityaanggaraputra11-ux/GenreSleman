<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — Forum GenRe Sleman')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #f2f7fd;
            --surface: #ffffff;
            --border: #d8e6f5;
            --border-soft: #e2edf8;
            --navy: #0c3b7a;
            --blue: #1967d2;
            --blue-bright: #2b7de9;
            --blue-soft: #e3effd;
            --text: #0f2338;
            --muted: #5a728a;
            --radius-lg: 22px;
            --radius-md: 14px;
            --shadow-sm: 0 6px 20px rgba(12, 59, 122, 0.05);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--bg-page);
            color: var(--text);
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        .gs-adm-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 262px minmax(0, 1fr);
        }
        .gs-adm-side {
            background: linear-gradient(180deg, #0b3c8a 0%, #1565d8 100%);
            color: #fff;
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .gs-adm-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 0.98rem;
            padding: 4px 6px;
        }
        .gs-adm-nav { display: grid; gap: 4px; }
        .gs-adm-link {
            padding: 10px 13px;
            border-radius: 12px;
            font-size: 0.89rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.14s ease;
        }
        .gs-adm-link:hover, .gs-adm-link.is-active {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
            font-weight: 700;
        }
        .gs-adm-main { min-width: 0; display: flex; flex-direction: column; }
        .gs-adm-topbar {
            background: #fff;
            border-bottom: 1px solid var(--border-soft);
            padding: 12px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .gs-adm-burger {
            display: none;
            width: 38px;
            height: 38px;
            border-radius: 11px;
            border: 1px solid var(--border);
            background: #f8fbff;
            color: var(--navy);
            font-weight: 800;
            cursor: pointer;
        }
        .gs-adm-content {
            padding: 24px 22px 44px;
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
        }
        .gs-card {
            background: var(--surface);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            min-width: 0;
        }
        .gs-btn-primary {
            padding: 9px 16px;
            border-radius: 999px;
            border: 0;
            background: linear-gradient(135deg, #1967d2 0%, #2b7de9 100%);
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .gs-btn-ghost {
            padding: 9px 15px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--navy);
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .gs-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--navy);
            font-size: 0.76rem;
            font-weight: 700;
        }
        .gs-table-wrap { width: 100%; overflow-x: auto; }
        .gs-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        .gs-table th, .gs-table td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: top;
        }
        .gs-table th {
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
            font-weight: 800;
            background: #f8fbff;
        }
        .gs-empty-box { padding: 28px 18px; text-align: center; color: var(--muted); font-size: 0.9rem; }
        @media (max-width: 920px) {
            .gs-adm-shell { grid-template-columns: minmax(0, 1fr); }
            .gs-adm-side {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                width: 265px;
                z-index: 80;
                transform: translateX(-100%);
                transition: transform 0.2s ease;
            }
            .gs-adm-shell.is-open .gs-adm-side { transform: translateX(0); }
            .gs-adm-burger { display: grid; place-items: center; }
            .gs-adm-content { padding: 18px 14px 36px; }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $route = \Illuminate\Support\Facades\Route::class;
    $navItems = [
        ['route' => 'admin.dashboard', 'label' => 'Dashboard'],
        ['route' => 'admin.events.index', 'label' => 'Event'],
        ['route' => 'admin.shop.index', 'label' => 'GenRe Store'],
        ['route' => 'admin.layanan.index', 'label' => 'Layanan & Konseling'],
        ['route' => 'admin.konten.index', 'label' => 'Konten & Quiz'],
        ['route' => 'admin.berita-acara.index', 'label' => 'Berita Acara'],
        ['route' => 'admin.users.index', 'label' => 'Pengguna'],
    ];
@endphp

<div class="gs-adm-shell" id="gsAdmShell">
    <aside class="gs-adm-side">
        <div class="gs-adm-brand"><span>GenRe Admin</span></div>
        <nav class="gs-adm-nav" aria-label="Menu Admin">
            @foreach ($navItems as $item)
                @php $url = $route::has($item['route']) ? route($item['route']) : '#'; @endphp
                <a href="{{ $url }}" class="gs-adm-link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
        <div style="margin-top:auto; display:grid; gap:8px;">
            <a href="{{ route('beranda') }}" class="gs-adm-link">Lihat Portal Publik &rarr;</a>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="gs-adm-link" style="width:100%; border:1px solid rgba(255,255,255,0.28); background:rgba(255,255,255,0.1); cursor:pointer; font-family:inherit;">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="gs-adm-main">
        <header class="gs-adm-topbar">
            <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                <button type="button" class="gs-adm-burger" id="gsAdmBurger" aria-label="Buka menu">&#9776;</button>
                <div style="font-weight:800; font-size:0.98rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">@yield('header_title', 'Panel Admin')</div>
            </div>
            <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                <span class="gs-badge">{{ auth()->user()->username ?? 'Admin' }}</span>
            </div>
        </header>
        <main class="gs-adm-content">@yield('content')</main>
    </div>
</div>

<script>
(function () {
    const shell = document.getElementById('gsAdmShell');
    const burger = document.getElementById('gsAdmBurger');
    burger?.addEventListener('click', (e) => {
        e.stopPropagation();
        shell?.classList.toggle('is-open');
    });
    document.addEventListener('click', (e) => {
        if (shell?.classList.contains('is-open') && !e.target.closest('.gs-adm-side')) {
            shell.classList.remove('is-open');
        }
    });
})();
</script>
@stack('scripts')
</body>
</html>
