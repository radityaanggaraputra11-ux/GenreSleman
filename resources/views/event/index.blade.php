@php
    $db = \Illuminate\Support\Facades\DB::class;
    $str = \Illuminate\Support\Str::class;

    $search = trim((string) ($search ?? request('q', '')));
    $statusParam = trim((string) ($statusFilter ?? request('status', 'Aktif')));
    $statusFilter = in_array($statusParam, ['all', 'Aktif', 'Selesai'], true) ? $statusParam : 'Aktif';
    $counts = $counts ?? ['all' => 0, 'Aktif' => 0, 'Selesai' => 0];

    if (isset($events)) {
        $eventList = collect($events);
    } else {
        $eventList = collect();
        if (\Illuminate\Support\Facades\Schema::hasTable('events')) {
            $hasStatus = \Illuminate\Support\Facades\Schema::hasColumn('events', 'status');
            $rows = $db::table('events')->orderByDesc('id')->get();
            $publicRows = $hasStatus
                ? $rows->filter(fn ($r) => in_array((string) ($r->status ?? 'Aktif'), ['Aktif', 'Selesai'], true))
                : $rows;

            $counts = [
                'all' => $publicRows->count(),
                'Aktif' => $hasStatus ? $publicRows->where('status', 'Aktif')->count() : $publicRows->count(),
                'Selesai' => $hasStatus ? $publicRows->where('status', 'Selesai')->count() : 0,
            ];

            if ($hasStatus && $statusFilter !== 'all') {
                $publicRows = $publicRows->where('status', $statusFilter);
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $publicRows = $publicRows->filter(function ($r) use ($needle) {
                    $hay = mb_strtolower(($r->title ?? '') . ' ' . ($r->location ?? '') . ' ' . ($r->description ?? ''));
                    return str_contains($hay, $needle);
                });
            }
            $eventList = $publicRows->values();
        }
    }

    $pickUrl = function ($row): string {
        foreach (['external_registration_url', 'registration_url', 'register_url', 'external_url', 'registration_link'] as $col) {
            if (!empty($row->{$col})) {
                return (string) $row->{$col};
            }
        }
        return '';
    };

    $pickPhotoSrc = function ($row) use ($str): ?string {
        $raw = $row->photo_path ?? ($row->image_path ?? null);
        if (!$raw) {
            return null;
        }
        $raw = (string) $raw;
        if ($str::startsWith($raw, ['http://', 'https://'])) {
            return $raw;
        }
        $norm = ltrim($raw, '/');
        if ($str::startsWith($norm, 'storage/')) {
            return asset($norm);
        }
        return asset('storage/' . $norm);
    };

    $formatDate = function (?string $raw): string {
        if (!$raw) {
            return 'Segera diumumkan';
        }
        try {
            return \Illuminate\Support\Carbon::parse($raw)->locale('id')->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return substr($raw, 0, 10);
        }
    };

    $filterUrl = function (string $st) use ($search): string {
        $params = ['status' => $st];
        if ($search !== '') {
            $params['q'] = $search;
        }
        return route('event.index', $params);
    };

    $heroCandidates = [
        'images/hero-beranda.jpg',
        'images/hero-beranda.png',
        'images/hero-beranda.webp',
        'images/hero-genre.jpg',
        'images/hero-genre.png',
        'images/bg-hero.jpg',
        'images/bg-hero.png',
        'images/banner-event.jpg',
        'images/banner-event.png',
    ];
    $heroBgFile = collect($heroCandidates)->first(fn ($rel) => file_exists(public_path($rel)));
    $heroBgUrl = $heroBgFile ? asset($heroBgFile) : null;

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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Event — Forum GenRe Sleman</title>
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

        /* Navbar Portal */
        .gs-nav-wrap, .gs-footer { width: 100%; max-width: 100%; overflow-x: clip; }
        .gs-nav-wrap {
            position: sticky; top: 0; z-index: 60;
            background: linear-gradient(90deg, #0d47a1 0%, #1967d2 58%, #2e84f2 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 8px 24px rgba(13, 71, 161, 0.18);
        }
        .gs-nav-inner {
            max-width: 1200px; width: 100%; margin: 0 auto; padding: 12px 20px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; min-width: 0;
        }
        .gs-brand {
            display: inline-flex; align-items: center; gap: 10px; color: #fff;
            font-weight: 800; font-size: 1rem; letter-spacing: -0.015em; white-space: nowrap; min-width: 0;
        }
        .gs-brand-text { overflow: hidden; text-overflow: ellipsis; }
        .gs-brand-logo {
            width: 36px; height: 36px; border-radius: 11px; object-fit: cover;
            background: rgba(255, 255, 255, 0.18); border: 1px solid rgba(255, 255, 255, 0.35);
            display: grid; place-items: center; flex-shrink: 0;
        }
        .gs-nav-collapse {
            display: flex; align-items: center; justify-content: flex-end; gap: 14px; flex: 1 1 auto; min-width: 0;
        }
        .gs-menu { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; min-width: 0; }
        .gs-link {
            padding: 8px 13px; border-radius: 999px; color: rgba(255, 255, 255, 0.92);
            font-size: 0.87rem; font-weight: 600; white-space: nowrap; transition: background 0.15s ease, color 0.15s ease;
        }
        .gs-link:hover, .gs-link.is-active { background: rgba(255, 255, 255, 0.18); color: #fff; }
        .gs-dd { position: relative; min-width: 0; }
        .gs-dd-btn {
            border: 1px solid rgba(255, 255, 255, 0.25); background: rgba(255, 255, 255, 0.12);
            color: #fff; padding: 8px 13px; border-radius: 999px; font-size: 0.87rem; font-weight: 700;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-family: inherit; white-space: nowrap;
        }
        .gs-dd-menu {
            display: none; position: absolute; top: calc(100% + 8px); right: 0; min-width: 240px;
            background: var(--surface); border: 1px solid var(--border); border-radius: 16px;
            padding: 6px; box-shadow: var(--shadow-md); z-index: 90;
        }
        .gs-dd.is-open .gs-dd-menu { display: grid; gap: 2px; }
        .gs-dd-item {
            padding: 9px 12px; border-radius: 10px; font-size: 0.87rem; font-weight: 600;
            color: var(--text); display: flex; align-items: center; justify-content: space-between; gap: 8px;
        }
        .gs-dd-item:hover { background: var(--blue-soft); color: var(--navy); }
        .gs-dd-divider { height: 1px; margin: 4px 8px; background: var(--border-soft); }
        .gs-auth-group { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .gs-btn-nav {
            padding: 8px 14px; border-radius: 999px; font-size: 0.85rem; font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.45); background: transparent; color: #fff;
            cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; white-space: nowrap;
        }
        .gs-btn-nav--light { background: #fff; color: var(--navy); border-color: #fff; }
        .gs-mobile-bar { display: none; align-items: center; gap: 6px; }
        .gs-burger {
            width: 38px; height: 38px; border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.14); color: #fff; display: grid; place-items: center; cursor: pointer;
        }

        /* Konten */
        .gs-main { flex: 1; min-width: 0; }
        .gs-container { max-width: 1200px; margin: 0 auto; padding: 32px 22px; }

        /* Hero dengan Foto Background ala Beranda */
        .gs-page-head {
            position: relative;
            overflow: hidden;
            margin-bottom: 22px;
            padding: 36px 30px;
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow: var(--shadow-md);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            color: #ffffff;
            background:
                linear-gradient(115deg, rgba(9, 47, 109, 0.88) 0%, rgba(21, 101, 216, 0.78) 58%, rgba(12, 59, 122, 0.85) 100%),
                var(--gs-hero-bg, linear-gradient(135deg, #0b3c8a 0%, #1967d2 100%)) center / cover no-repeat;
        }
        .gs-eyebrow {
            display: inline-flex; align-items: center; gap: 6px; font-size: 0.76rem;
            font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase;
            color: #dbeafe; background: rgba(255, 255, 255, 0.16);
            padding: 5px 12px; border-radius: 999px; margin-bottom: 8px;
        }
        .gs-h1 { margin: 0 0 6px; font-size: clamp(1.55rem, 3vw, 2.15rem); font-weight: 800; letter-spacing: -0.02em; color: #fff; }
        .gs-lead { margin: 0; color: rgba(255, 255, 255, 0.92); font-size: 0.96rem; line-height: 1.6; }

        .gs-ev-stats { display: flex; flex-wrap: wrap; gap: 10px; }
        .gs-ev-stat-pill {
            background: rgba(255, 255, 255, 0.16); backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.28); border-radius: 16px;
            padding: 10px 16px; min-width: 104px;
        }
        .gs-ev-stat-num { font-size: 1.3rem; font-weight: 800; color: #fff; line-height: 1.1; }
        .gs-ev-stat-lbl { font-size: 0.76rem; color: rgba(255, 255, 255, 0.88); font-weight: 700; margin-top: 2px; }

        .gs-ev-toolbar {
            background: var(--surface); border: 1px solid var(--border-soft); border-radius: var(--radius-lg);
            padding: 14px 16px; margin-bottom: 22px; box-shadow: var(--shadow-sm);
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
        }
        .gs-ev-tabs { display: flex; flex-wrap: wrap; gap: 8px; }
        .gs-ev-tab {
            padding: 8px 15px; border-radius: 999px; border: 1px solid var(--border);
            background: #f6faff; color: var(--muted); font-size: 0.86rem; font-weight: 700;
            display: inline-flex; align-items: center; gap: 7px; transition: all 0.15s ease;
        }
        .gs-ev-tab:hover { color: var(--navy); border-color: #b9d5f4; background: var(--blue-soft); }
        .gs-ev-tab.is-active {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-bright) 100%);
            color: #fff; border-color: transparent; box-shadow: 0 6px 16px rgba(25, 103, 210, 0.24);
        }
        .gs-ev-tab-count {
            font-size: 0.74rem; padding: 2px 7px; border-radius: 999px; background: rgba(12, 59, 122, 0.09);
        }
        .gs-ev-tab.is-active .gs-ev-tab-count { background: rgba(255, 255, 255, 0.24); color: #fff; }

        .gs-ev-search { display: flex; flex-wrap: wrap; gap: 8px; flex: 1 1 280px; max-width: 430px; }
        .gs-input {
            flex: 1 1 180px; width: 100%; padding: 10px 16px; border-radius: 999px;
            border: 1px solid var(--border); background: #f9fcff; color: var(--text); font-family: inherit; font-size: 0.88rem;
        }
        .gs-input:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(25, 103, 210, 0.14); }

        .gs-btn-primary {
            padding: 10px 18px; border-radius: 999px; border: 0;
            background: linear-gradient(135deg, #1967d2 0%, #2b7de9 100%); color: #fff;
            font-weight: 700; font-size: 0.86rem; cursor: pointer; font-family: inherit;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        }
        .gs-btn-ghost {
            padding: 10px 16px; border-radius: 999px; border: 1px solid var(--border);
            background: #fff; color: var(--navy); font-weight: 700; font-size: 0.86rem;
            cursor: pointer; font-family: inherit; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        }
        .gs-btn-ghost:hover { background: var(--blue-soft); }

        .gs-grid-3 { display: grid; grid-template-columns: repeat(auto-fill, minmax(295px, 1fr)); gap: 20px; }
        .gs-card {
            background: var(--surface); border: 1px solid var(--border-soft); border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm); overflow: hidden; display: flex; flex-direction: column;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }
        .gs-card:hover { transform: translateY(-3px); border-color: #c6def7; box-shadow: var(--shadow-md); }
        .gs-ev-media { position: relative; aspect-ratio: 16 / 10; background: var(--blue-soft); overflow: hidden; }
        .gs-ev-poster { width: 100%; height: 100%; object-fit: cover; display: block; }
        .gs-ev-poster-empty {
            width: 100%; height: 100%; background: linear-gradient(135deg, #dcebfa 0%, #eef5fc 100%);
            display: flex; align-items: center; justify-content: center; color: var(--navy); font-weight: 800; font-size: 0.92rem;
        }
        .gs-ev-status {
            position: absolute; top: 12px; right: 12px; padding: 5px 11px; border-radius: 999px;
            font-size: 0.74rem; font-weight: 800; box-shadow: 0 4px 12px rgba(15, 35, 56, 0.12);
        }
        .gs-ev-status.is-aktif { background: #dcfce7; color: #166534; }
        .gs-ev-status.is-selesai { background: #e2e8f0; color: #334155; }
        .gs-ev-body { padding: 18px 20px 20px; display: flex; flex-direction: column; flex: 1; gap: 10px; }
        .gs-ev-meta { display: flex; flex-wrap: wrap; gap: 6px 12px; font-size: 0.8rem; font-weight: 700; color: var(--muted); }
        .gs-ev-title { margin: 0; font-size: 1.12rem; font-weight: 800; color: var(--text); line-height: 1.35; }
        .gs-ev-desc { margin: 0; font-size: 0.89rem; color: #475569; line-height: 1.58; flex: 1; }
        .gs-ev-actions { display: flex; flex-wrap: wrap; gap: 8px; padding-top: 8px; }
        .gs-ev-actions .gs-btn-primary, .gs-ev-actions .gs-btn-ghost { flex: 1 1 130px; }

        .gs-empty { padding: 40px 24px; text-align: center; background: var(--surface); border: 1px solid var(--border-soft); border-radius: var(--radius-lg); }

        /* Modal */
        .gs-ev-modal[hidden] { display: none; }
        .gs-ev-modal {
            position: fixed; inset: 0; z-index: 120; background: rgba(12, 35, 56, 0.56);
            backdrop-filter: blur(4px); display: grid; place-items: center; padding: 18px;
        }
        .gs-ev-modal-card {
            width: 100%; max-width: 620px; max-height: 90vh; overflow-y: auto;
            background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);
        }
        .gs-ev-modal-poster { width: 100%; max-height: 300px; object-fit: cover; display: block; background: var(--blue-soft); }
        .gs-ev-modal-body { padding: 22px; display: grid; gap: 12px; }
        .gs-badge { display: inline-flex; align-items: center; padding: 4px 11px; border-radius: 999px; background: var(--blue-soft); color: var(--navy); font-size: 0.76rem; font-weight: 700; }

        /* Footer Portal */
        .gs-footer {
            margin-top: 56px; background: linear-gradient(90deg, #0b3c8a 0%, #1565d8 55%, #348bf5 100%); color: #fff;
        }
        .gs-footer-inner {
            max-width: 1200px; width: 100%; margin: 0 auto; padding: 26px 20px;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 18px;
        }
        .gs-footer-copy { font-size: 0.92rem; line-height: 1.55; }
        .gs-footer-sub { color: rgba(255, 255, 255, 0.84); font-size: 0.85rem; }
        .gs-socials { display: flex; align-items: center; gap: 10px; }
        .gs-social-btn {
            width: 40px; height: 40px; border-radius: 999px; background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28); display: grid; place-items: center; color: #fff;
        }

        @media (max-width: 980px) {
            .gs-mobile-bar { display: flex; }
            .gs-nav-collapse {
                display: none; flex: 0 0 100%; width: 100%; flex-direction: column; align-items: stretch;
                padding: 10px 0 4px; border-top: 1px solid rgba(255, 255, 255, 0.2);
            }
            .gs-nav-wrap.is-menu-open .gs-nav-collapse { display: flex; }
            .gs-menu { flex-direction: column; align-items: stretch; }
            .gs-dd-menu { position: static; width: 100%; box-shadow: none; margin-top: 6px; }
        }
    </style>
</head>
<body>
    <header class="gs-nav-wrap" id="gsNavWrap">
        <div class="gs-nav-inner">
            <a href="{{ route('beranda') }}" class="gs-brand">
                @if ($hasLogo)
                    <img src="{{ asset('images/logo-genre.png') }}" alt="Logo Forum GenRe Sleman" class="gs-brand-logo">
                @else
                    <span class="gs-brand-logo" aria-hidden="true">GS</span>
                @endif
                <span class="gs-brand-text">Forum GenRe Sleman</span>
            </a>

            <div class="gs-mobile-bar">
                @auth
                    <a href="{{ route('profil.index') }}" class="gs-btn-nav gs-btn-nav--light">Akun</a>
                @else
                    <a href="{{ route('login') }}" class="gs-btn-nav">Masuk</a>
                @endauth
                <button type="button" class="gs-burger" id="gsBurgerBtn" aria-expanded="false" aria-label="Buka menu navigasi">&#9776;</button>
            </div>

            <div class="gs-nav-collapse" id="gsNavCollapse">
                <nav class="gs-menu" aria-label="Navigasi Utama">
                    <a href="{{ route('beranda') }}" class="gs-link">Beranda</a>
                    <a href="{{ route('event.index') }}" class="gs-link is-active">Event</a>
                    <a href="{{ route('shop.index') }}" class="gs-link">Shop</a>
                    <a href="{{ route('layanan.index') }}" class="gs-link">Layanan</a>
                    <a href="{{ route('berita-acara.index') }}" class="gs-link">Berita Acara</a>

                    <div class="gs-dd" data-gs-dd>
                        <button type="button" class="gs-dd-btn" aria-expanded="false">Jelajah &#9662;</button>
                        <div class="gs-dd-menu">
                            <a href="{{ $tentangUrl }}" class="gs-dd-item"><span>Tentang Kami</span><span>&rarr;</span></a>
                            <a href="{{ $agendaUrl }}" class="gs-dd-item"><span>Agenda Aksi (Proker)</span><span>&rarr;</span></a>
                            <a href="{{ $jejakUrl }}" class="gs-dd-item"><span>Jejak Momen (GDrive)</span><span>&rarr;</span></a>
                            <a href="{{ $timUrl }}" class="gs-dd-item"><span>Tim Solid</span><span>&rarr;</span></a>
                            <div class="gs-dd-divider"></div>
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
                            <button type="submit" class="gs-btn-nav">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="gs-btn-nav">Masuk</a>
                        <a href="{{ route('register') }}" class="gs-btn-nav gs-btn-nav--light">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="gs-main">
        <div class="gs-container">
            <section
                class="gs-page-head"
                @if ($heroBgUrl)
                    style="--gs-hero-bg: url('{{ $heroBgUrl }}');"
                @endif
            >
                <div style="max-width: 680px;">
                    <div class="gs-eyebrow">Portal Kegiatan &amp; Kepemudaan</div>
                    <h1 class="gs-h1">Event GenRe Sleman</h1>
                    <p class="gs-lead">Agenda seminar, kompetisi, dan aksi remaja di Kabupaten Sleman. Filter berdasarkan status untuk melihat event aktif maupun riwayat yang sudah selesai.</p>
                </div>

                <div class="gs-ev-stats">
                    <div class="gs-ev-stat-pill">
                        <div class="gs-ev-stat-num">{{ $counts['Aktif'] ?? 0 }}</div>
                        <div class="gs-ev-stat-lbl">Aktif</div>
                    </div>
                    <div class="gs-ev-stat-pill">
                        <div class="gs-ev-stat-num">{{ $counts['Selesai'] ?? 0 }}</div>
                        <div class="gs-ev-stat-lbl">Selesai</div>
                    </div>
                </div>
            </section>

            <section class="gs-ev-toolbar" aria-label="Filter dan Pencarian Event">
                <div class="gs-ev-tabs">
                    <a href="{{ $filterUrl('all') }}" class="gs-ev-tab {{ $statusFilter === 'all' ? 'is-active' : '' }}">
                        <span>Semua</span>
                        <span class="gs-ev-tab-count">{{ $counts['all'] ?? 0 }}</span>
                    </a>
                    <a href="{{ $filterUrl('Aktif') }}" class="gs-ev-tab {{ $statusFilter === 'Aktif' ? 'is-active' : '' }}">
                        <span>Aktif</span>
                        <span class="gs-ev-tab-count">{{ $counts['Aktif'] ?? 0 }}</span>
                    </a>
                    <a href="{{ $filterUrl('Selesai') }}" class="gs-ev-tab {{ $statusFilter === 'Selesai' ? 'is-active' : '' }}">
                        <span>Selesai</span>
                        <span class="gs-ev-tab-count">{{ $counts['Selesai'] ?? 0 }}</span>
                    </a>
                </div>

                <form method="GET" action="{{ route('event.index') }}" class="gs-ev-search">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="text" name="q" value="{{ $search }}" class="gs-input" placeholder="Cari judul, lokasi, atau deskripsi...">
                    <button type="submit" class="gs-btn-primary">Cari</button>
                    @if ($search !== '' || $statusFilter !== 'Aktif')
                        <a href="{{ route('event.index') }}" class="gs-btn-ghost">Reset</a>
                    @endif
                </form>
            </section>

            @if ($eventList->isEmpty())
                <div class="gs-empty">
                    <h2 style="margin:0 0 6px; font-size:1.08rem; color:var(--navy);">Belum ada event yang cocok</h2>
                    <p class="gs-lead" style="margin:0; color:var(--muted);">Coba pilih tab status lain atau ubah kata kunci pencarian.</p>
                </div>
            @else
                <section class="gs-grid-3" aria-label="Daftar Event">
                    @foreach ($eventList as $ev)
                        @php
                            $title = $ev->title ?? 'Event GenRe';
                            $status = (string) ($ev->status ?? 'Aktif');
                            $photoSrc = $pickPhotoSrc($ev);
                            $regUrl = $pickUrl($ev);
                            $dateLabel = $formatDate($ev->starts_at ?? ($ev->event_date ?? null));
                            $location = $ev->location ?? 'Sleman';
                            $description = (string) ($ev->description ?? '');
                        @endphp
                        <article class="gs-card">
                            <div class="gs-ev-media">
                                @if ($photoSrc)
                                    <img src="{{ $photoSrc }}" alt="{{ $title }}" class="gs-ev-poster" loading="lazy">
                                @else
                                    <div class="gs-ev-poster-empty">Poster Event</div>
                                @endif
                                <span class="gs-ev-status {{ $status === 'Selesai' ? 'is-selesai' : 'is-aktif' }}">
                                    {{ $status }}
                                </span>
                            </div>

                            <div class="gs-ev-body">
                                <div class="gs-ev-meta">
                                    <span>{{ $dateLabel }}</span>
                                    <span>&bull; {{ $location }}</span>
                                </div>

                                <h2 class="gs-ev-title">{{ $title }}</h2>

                                <p class="gs-ev-desc">
                                    {{ $description !== '' ? $str::limit($description, 145) : 'Informasi kegiatan dan ketentuan peserta tersedia pada tautan pendaftaran.' }}
                                </p>

                                <div class="gs-ev-actions">
                                    <button
                                        type="button"
                                        class="gs-btn-ghost"
                                        data-ev-detail
                                        data-title="{{ $title }}"
                                        data-status="{{ $status }}"
                                        data-date="{{ $dateLabel }}"
                                        data-location="{{ $location }}"
                                        data-photo="{{ $photoSrc ?? '' }}"
                                        data-url="{{ $regUrl }}"
                                        data-description="{{ $description !== '' ? $description : 'Informasi kegiatan dan ketentuan peserta tersedia pada tautan pendaftaran.' }}"
                                    >
                                        Detail
                                    </button>

                                    @if ($status === 'Selesai')
                                        @if ($regUrl !== '')
                                            <a href="{{ $regUrl }}" target="_blank" rel="noopener noreferrer" class="gs-btn-ghost">Arsip &rarr;</a>
                                        @else
                                            <span class="gs-btn-ghost" style="opacity:0.65; cursor:default;">Selesai</span>
                                        @endif
                                    @elseif ($regUrl !== '')
                                        <a href="{{ $regUrl }}" target="_blank" rel="noopener noreferrer" class="gs-btn-primary">Daftar &rarr;</a>
                                    @else
                                        <span class="gs-btn-ghost" style="opacity:0.65; cursor:default;">Belum Ada Link</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif
        </div>
    </main>

    <div class="gs-ev-modal" id="gsEvModal" hidden role="dialog" aria-modal="true" aria-labelledby="gsEvModalTitle">
        <div class="gs-ev-modal-card">
            <img id="gsEvModalImg" src="" alt="" class="gs-ev-modal-poster" style="display:none;">
            <div class="gs-ev-modal-body">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
                    <span class="gs-badge" id="gsEvModalStatus">Aktif</span>
                    <span style="font-size:0.82rem; font-weight:700; color:var(--muted);" id="gsEvModalMeta"></span>
                </div>
                <h2 id="gsEvModalTitle" style="margin:0; font-size:1.3rem; font-weight:800; color:var(--navy);"></h2>
                <p id="gsEvModalDesc" style="margin:0; font-size:0.93rem; line-height:1.65; color:#334e68; white-space:pre-line;"></p>
                <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:flex-end; padding-top:6px;">
                    <button type="button" class="gs-btn-ghost" id="gsEvModalClose">Tutup</button>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="gs-btn-primary" id="gsEvModalLink" style="display:none;">Buka Pendaftaran &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="gs-footer">
        <div class="gs-footer-inner">
            <div class="gs-footer-copy">
                <div>&copy; {{ date('Y') }} <strong>Forum GenRe Sleman</strong></div>
                <div class="gs-footer-sub"><strong>Website created by Raditya Anggara Putra</strong></div>
            </div>

            <div class="gs-socials" aria-label="Media Sosial">
                <a href="#" class="gs-social-btn" aria-label="Instagram" title="Instagram">IG</a>
                <a href="#" class="gs-social-btn" aria-label="WhatsApp" title="WhatsApp">WA</a>
                <a href="#" class="gs-social-btn" aria-label="YouTube" title="YouTube">YT</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const navWrap = document.getElementById('gsNavWrap');
            const burgerBtn = document.getElementById('gsBurgerBtn');

            burgerBtn?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = navWrap?.classList.toggle('is-menu-open') ?? false;
                burgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            const dropdowns = Array.from(document.querySelectorAll('[data-gs-dd]'));
            dropdowns.forEach((dd) => {
                const btn = dd.querySelector('.gs-dd-btn');
                btn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const willOpen = !dd.classList.contains('is-open');
                    dropdowns.forEach((other) => other.classList.remove('is-open'));
                    if (willOpen) dd.classList.add('is-open');
                });
            });

            document.addEventListener('click', (e) => {
                if (!navWrap?.contains(e.target)) navWrap?.classList.remove('is-menu-open');
                dropdowns.forEach((dd) => dd.classList.remove('is-open'));
            });

            const modal = document.getElementById('gsEvModal');
            const closeBtn = document.getElementById('gsEvModalClose');
            const imgEl = document.getElementById('gsEvModalImg');
            const statusEl = document.getElementById('gsEvModalStatus');
            const metaEl = document.getElementById('gsEvModalMeta');
            const titleEl = document.getElementById('gsEvModalTitle');
            const descEl = document.getElementById('gsEvModalDesc');
            const linkEl = document.getElementById('gsEvModalLink');

            function closeModal() {
                if (!modal) return;
                modal.hidden = true;
                document.body.style.overflow = '';
            }

            document.querySelectorAll('[data-ev-detail]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const photo = btn.dataset.photo || '';
                    const url = btn.dataset.url || '';

                    titleEl.textContent = btn.dataset.title || 'Event GenRe';
                    statusEl.textContent = btn.dataset.status || 'Aktif';
                    metaEl.textContent = `${btn.dataset.date || ''} • ${btn.dataset.location || 'Sleman'}`;
                    descEl.textContent = btn.dataset.description || '';

                    if (photo) {
                        imgEl.src = photo;
                        imgEl.alt = btn.dataset.title || 'Poster Event';
                        imgEl.style.display = 'block';
                    } else {
                        imgEl.removeAttribute('src');
                        imgEl.style.display = 'none';
                    }

                    if (url) {
                        linkEl.href = url;
                        linkEl.style.display = 'inline-flex';
                    } else {
                        linkEl.removeAttribute('href');
                        linkEl.style.display = 'none';
                    }

                    modal.hidden = false;
                    document.body.style.overflow = 'hidden';
                });
            });

            closeBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
            });
        })();
    </script>
</body>
</html>