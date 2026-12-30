@extends('layouts.portal')

@section('title', 'Beranda — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-hero {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        min-height: 340px;
        display: flex;
        align-items: center;
        padding: 44px 38px;
        color: #ffffff;
        background:
            linear-gradient(108deg, rgba(11, 60, 138, 0.92) 0%, rgba(25, 103, 210, 0.78) 56%, rgba(52, 139, 245, 0.42) 100%),
            var(--hero-photo, url('/images/hero-genre.jpg')) center / cover no-repeat;
        box-shadow: 0 18px 40px rgba(12, 59, 122, 0.16);
    }
    .gs-hero-content { max-width: 660px; }
    .gs-hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.28);
        font-size: 0.84rem;
        font-weight: 700;
        margin-bottom: 14px;
    }
    .gs-hero h1 {
        margin: 0 0 12px;
        font-size: clamp(1.95rem, 4vw, 2.85rem);
        line-height: 1.12;
        font-weight: 800;
        letter-spacing: -0.02em;
    }
    .gs-hero p {
        margin: 0 0 22px;
        font-size: 1.02rem;
        line-height: 1.62;
        color: rgba(255, 255, 255, 0.95);
    }
    .gs-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .gs-hero-btn-light {
        padding: 11px 20px;
        border-radius: 999px;
        background: #ffffff;
        color: var(--navy);
        font-weight: 800;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .gs-hero-btn-outline {
        padding: 11px 20px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.45);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    /* 4 Kartu Utama Ber-Tombol */
    .gs-hub-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }
    .gs-hub-card {
        padding: 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
    }
    .gs-hub-top { display: flex; align-items: center; gap: 13px; margin-bottom: 10px; }
    .gs-hub-title { margin: 0; font-size: 1.05rem; font-weight: 800; color: var(--text); }
    .gs-hub-desc { margin: 0; font-size: 0.89rem; color: var(--muted); line-height: 1.5; }
    .gs-hub-cta { width: 100%; }

    .gs-quiz-layout { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); gap: 18px; align-items: start; }
    .gs-stats-layout { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 18px; margin-top: 16px; }

    .gs-media-thumb {
        width: 100%;
        height: 172px;
        object-fit: cover;
        border-radius: 14px;
        background: var(--blue-soft);
        display: block;
        margin-bottom: 12px;
    }

    .gs-stat-card { padding: 20px 22px; display: flex; align-items: center; gap: 14px; }
    .gs-stat-lbl { font-size: 0.84rem; color: var(--muted); font-weight: 600; }
    .gs-stat-val { font-size: 1.85rem; font-weight: 800; color: var(--text); line-height: 1.1; }

    .gs-option-btn {
        width: 100%;
        text-align: left;
        padding: 12px 16px;
        border-radius: 14px;
        border: 1.5px solid var(--border);
        background: #f8fbff;
        color: var(--text);
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.14s ease;
    }
    .gs-option-btn:hover { border-color: var(--blue); background: #eaf3ff; }
    .gs-option-btn.is-correct { border-color: #16a34a; background: #dcfce7; color: #14532d; }
    .gs-option-btn.is-wrong { border-color: #dc2626; background: #fee2e2; color: #7f1d1d; }

    .gs-rank-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background: #f8fbff;
        border: 1px solid var(--border);
    }
    .gs-rank-row--top { background: #eef5ff; }
    .gs-rank-pos {
        width: 26px;
        height: 26px;
        border-radius: 999px;
        display: grid;
        place-items: center;
        font-size: 0.8rem;
        font-weight: 800;
        background: #dce9f8;
        color: var(--navy);
        flex-shrink: 0;
    }
    .gs-rank-pos--medal { background: var(--blue); color: #fff; }

    @media (max-width: 1060px) {
        .gs-hub-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 900px) {
        .gs-quiz-layout { grid-template-columns: 1fr; }
        .gs-hero { padding: 32px 24px; }
    }
    @media (max-width: 560px) {
        .gs-hub-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;
    $route = \Illuminate\Support\Facades\Route::class;

    $hour = (int) now('Asia/Jakarta')->format('H');
    $greeting = match (true) {
        $hour >= 4 && $hour < 11 => 'Selamat Pagi',
        $hour >= 11 && $hour < 15 => 'Selamat Siang',
        $hour >= 15 && $hour < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };
    $displayName = auth()->check()
        ? (auth()->user()->name ?: auth()->user()->username)
        : 'Sobat GenRe';

    $isHome = request()->routeIs('beranda');
    $anchor = fn (string $id) => $isHome ? '#' . $id : route('beranda') . '#' . $id;

    $tentangUrl = $route::has('tentang-kami.index') ? route('tentang-kami.index') : $anchor('tentang-kami');
    $agendaUrl  = $route::has('agenda-aksi.index')  ? route('agenda-aksi.index')  : $anchor('section-event');
    $jejakUrl   = $route::has('jejak-momen.index')  ? route('jejak-momen.index')  : $anchor('section-berita-acara');
    $timUrl     = $route::has('tim-solid.index')    ? route('tim-solid.index')    : $anchor('tentang-kami');

    $userCount = $schema::hasTable('users') ? $db::table('users')->count() : 0;

    $hasCounselingMode = $schema::hasTable('counseling_requests') && $schema::hasColumn('counseling_requests', 'mode');
    $onlineCount = $hasCounselingMode ? $db::table('counseling_requests')->where('mode', 'online')->count() : 0;
    $offlineCount = $hasCounselingMode ? $db::table('counseling_requests')->where('mode', 'offline')->count() : 0;

    $visitCount = $schema::hasTable('library_visits') ? $db::table('library_visits')->count() : 0;

    $eventsPreview = $schema::hasTable('events')
        ? $db::table('events')
            ->when($schema::hasColumn('events', 'is_published'), fn ($q) => $q->where('is_published', true))
            ->orderByDesc('id')
            ->limit(3)
            ->get()
        : collect();

    $newsPreview = $schema::hasTable('news_articles')
        ? $db::table('news_articles')
            ->where('is_published', true)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
        : collect();

    $activeQuizId = ($schema::hasTable('quizzes'))
        ? $db::table('quizzes')->where('is_active', true)->orderBy('id')->value('id')
        : null;

    $dbQuestions = ($activeQuizId && $schema::hasTable('quiz_questions'))
        ? $db::table('quiz_questions')
            ->where('quiz_id', $activeQuizId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'quiz_questions.question',
                'quiz_questions.option_a',
                'quiz_questions.option_b',
                'quiz_questions.option_c',
                'quiz_questions.option_d',
                'quiz_questions.correct_option',
                'quiz_questions.explanation',
            ])
        : collect();

    $quizData = $dbQuestions->count() > 0
        ? $dbQuestions->map(fn ($q) => [
            'q' => $q->question,
            'options' => ['A' => $q->option_a, 'B' => $q->option_b, 'C' => $q->option_c, 'D' => $q->option_d],
            'answer' => strtoupper((string) $q->correct_option),
            'explain' => $q->explanation ?: 'Pembahasan GenRe Sleman.',
        ])->values()
        : collect([
            [
                'q' => 'Apa kepanjangan dari GenRe dalam program BKKBN?',
                'options' => ['A' => 'Generasi Remaja', 'B' => 'Generasi Berencana', 'C' => 'Gerakan Edukasi Remaja', 'D' => 'Generasi Responsif'],
                'answer' => 'B',
                'explain' => 'GenRe adalah Generasi Berencana yang mendorong remaja merencanakan pendidikan, karier, dan kehidupan berkeluarga.',
            ],
            [
                'q' => 'Sikap utama remaja GenRe dalam mencegah pernikahan dini adalah?',
                'options' => ['A' => 'Mengabaikan pendidikan', 'B' => 'Pendewasaan Usia Perkawinan (PUP)', 'C' => 'Menutup diri dari konseling', 'D' => 'Mengandalkan rumor'],
                'answer' => 'B',
                'explain' => 'Pendewasaan Usia Perkawinan (PUP) membantu remaja menuntaskan pendidikan dan kesiapan mental/ekonomi.',
            ],
            [
                'q' => 'Di mana remaja bisa berkonsultasi secara aman dan rahasia di GenRe?',
                'options' => ['A' => 'Forum gosip anonim', 'B' => 'PIK-R & konselor sebaya terlatih', 'C' => 'Komentar publik', 'D' => 'Tidak ada ruangnya'],
                'answer' => 'B',
                'explain' => 'PIK-R dan pendidik/konselor sebaya menyediakan ruang aman untuk diskusi dan konseling.',
            ],
        ]);

    $hasAttempts = $schema::hasTable('quiz_attempts')
        && $schema::hasTable('users')
        && $schema::hasColumn('quiz_attempts', 'user_id')
        && $schema::hasColumn('quiz_attempts', 'score');

    $leaderboard = $hasAttempts
        ? $db::table('quiz_attempts')
            ->join('users', 'users.id', '=', 'quiz_attempts.user_id')
            ->select(
                'users.id',
                'users.name',
                'users.username',
                $db::raw('MAX(quiz_attempts.score) as best_score'),
                $schema::hasColumn('quiz_attempts', 'total_questions')
                    ? $db::raw('MAX(quiz_attempts.total_questions) as total_q')
                    : $db::raw(max(1, $quizData->count()) . ' as total_q'),
                $db::raw('COUNT(*) as attempts_count')
            )
            ->groupBy('users.id', 'users.name', 'users.username')
            ->orderByDesc('best_score')
            ->orderBy('attempts_count')
            ->limit(10)
            ->get()
        : collect();

    $quizStoreUrl = $route::has('quiz.attempts.store') ? route('quiz.attempts.store') : url('/quiz/attempts');
@endphp

<div class="gs-container">
    {{-- HERO --}}
    <section class="gs-hero">
        <div class="gs-hero-content">
            <div class="gs-hero-kicker">{{ $greeting }}, {{ $displayName }}</div>
            <h1>Bersama Menyiapkan Generasi Berencana Sleman</h1>
            <p>
                Portal edukasi, program kerja, arsip kegiatan, dan ruang konseling sebaya bagi remaja serta PIK-R di Kabupaten Sleman.
            </p>
            <div class="gs-hero-actions">
                <a href="{{ route('event.index') }}" class="gs-hero-btn-light">Jelajah Event &rarr;</a>
                <a href="{{ route('layanan.index') }}" class="gs-hero-btn-outline">Konseling Sebaya</a>
            </div>
        </div>
    </section>

    {{-- KENALI KAMI LEBIH DEKAT --}}
    <section class="gs-section" id="tentang-kami">
        <div class="gs-section-head">
            <h2 class="gs-section-title">Kenali Kami Lebih Dekat</h2>
        </div>

        <div class="gs-hub-grid">
            <article class="gs-card gs-card--interactive gs-hub-card">
                <div>
                    <div class="gs-hub-top">
                        <span class="gs-squircle gs-squircle--blue" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                                <circle cx="8.5" cy="12" r="2"/>
                                <path d="M5.5 16.5c.8-1.4 1.8-2 3-2s2.2.6 3 2"/>
                                <path d="M14 10h4"/><path d="M14 14h3"/>
                            </svg>
                        </span>
                        <h3 class="gs-hub-title">Tentang Kami</h3>
                    </div>
                    <p class="gs-hub-desc">Profil, visi misi, dan arah gerak organisasi Forum GenRe Sleman.</p>
                </div>
                <a href="{{ $tentangUrl }}" class="gs-btn-primary gs-hub-cta">Buka Profil &rarr;</a>
            </article>

            <article class="gs-card gs-card--interactive gs-hub-card">
                <div>
                    <div class="gs-hub-top">
                        <span class="gs-squircle gs-squircle--mint" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="16" rx="3"/>
                                <path d="M16 3v4"/><path d="M8 3v4"/><path d="M3 10h18"/>
                                <path d="M9 15l2 2 4-4"/>
                            </svg>
                        </span>
                        <h3 class="gs-hub-title">Agenda Aksi</h3>
                    </div>
                    <p class="gs-hub-desc">Daftar program kerja tahunan GenRe Sleman di luar pendaftaran event.</p>
                </div>
                <a href="{{ $agendaUrl }}" class="gs-btn-primary gs-hub-cta">Lihat Proker &rarr;</a>
            </article>

            <article class="gs-card gs-card--interactive gs-hub-card">
                <div>
                    <div class="gs-hub-top">
                        <span class="gs-squircle gs-squircle--violet" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
                                <circle cx="12" cy="13.5" r="2.3"/>
                            </svg>
                        </span>
                        <h3 class="gs-hub-title">Jejak Momen</h3>
                    </div>
                    <p class="gs-hub-desc">Arsip dokumentasi kegiatan dan folder Google Drive resmi.</p>
                </div>
                <a href="{{ $jejakUrl }}" class="gs-btn-primary gs-hub-cta">Buka Arsip &rarr;</a>
            </article>

            <article class="gs-card gs-card--interactive gs-hub-card">
                <div>
                    <div class="gs-hub-top">
                        <span class="gs-squircle gs-squircle--amber" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="9" y="3" width="6" height="4.5" rx="1.2"/>
                                <rect x="3" y="16.5" width="5.5" height="4.5" rx="1.2"/>
                                <rect x="15.5" y="16.5" width="5.5" height="4.5" rx="1.2"/>
                                <path d="M12 7.5v4.5"/><path d="M5.75 16.5V12h12.5v4.5"/>
                            </svg>
                        </span>
                        <h3 class="gs-hub-title">Tim Solid</h3>
                    </div>
                    <p class="gs-hub-desc">Struktur pengurus BPH, PSDM, P3, Humas &amp; Kerjasama, serta Media &amp; Data.</p>
                </div>
                <a href="{{ $timUrl }}" class="gs-btn-primary gs-hub-cta">Lihat Struktur &rarr;</a>
            </article>
        </div>
    </section>

    {{-- EVENT TERBARU --}}
    <section class="gs-section" id="section-event">
        <div class="gs-section-head">
            <h2 class="gs-section-title">Event &amp; Pendaftaran</h2>
            <a href="{{ route('event.index') }}" style="font-size:0.9rem; font-weight:700; color:var(--blue);">Lihat semua event &rarr;</a>
        </div>

        <div class="gs-grid-3">
            @forelse ($eventsPreview as $ev)
                <article class="gs-card gs-card--interactive" style="padding:16px;">
                    @if (!empty($ev->photo_path))
                        <img src="{{ asset('storage/' . $ev->photo_path) }}" alt="{{ $ev->title }}" class="gs-media-thumb">
                    @else
                        <div class="gs-media-thumb" style="display:grid; place-items:center; color:var(--navy); font-weight:700;">Foto Event Menyusul</div>
                    @endif
                    <h3 class="gs-hub-title" style="margin-bottom:4px;">{{ $ev->title }}</h3>
                    <p class="gs-hub-desc">{{ $ev->summary ?? \Illuminate\Support\Str::limit($ev->description ?? '', 110) }}</p>
                </article>
            @empty
                <div class="gs-card gs-empty">
                    <p class="gs-hub-desc">Belum ada event yang dipublikasikan. Kelola melalui Panel Admin.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- BERITA ACARA --}}
    <section class="gs-section" id="section-berita-acara">
        <div class="gs-section-head">
            <h2 class="gs-section-title">Berita Acara Terbaru</h2>
            <a href="{{ route('berita-acara.index') }}" style="font-size:0.9rem; font-weight:700; color:var(--blue);">Buka berita acara &rarr;</a>
        </div>

        <div class="gs-grid-3">
            @forelse ($newsPreview as $news)
                <a href="{{ route('berita-acara.show', $news->slug) }}" class="gs-card gs-card--interactive" style="padding:16px; display:block;">
                    @if (!empty($news->photo_path))
                        <img src="{{ asset('storage/' . $news->photo_path) }}" alt="{{ $news->title }}" class="gs-media-thumb">
                    @else
                        <div class="gs-media-thumb" style="display:grid; place-items:center; color:var(--navy); font-weight:700;">Dokumentasi Proker</div>
                    @endif
                    <div class="gs-badge" style="margin-bottom:6px;">{{ $news->proker_name ?? 'Berita Acara' }}</div>
                    <h3 class="gs-hub-title" style="margin-bottom:4px;">{{ $news->title }}</h3>
                    <p class="gs-hub-desc">{{ $news->summary ?? \Illuminate\Support\Str::limit(strip_tags($news->content), 105) }}</p>
                </a>
            @empty
                <div class="gs-card gs-empty">
                    <p class="gs-hub-desc">Liputan program kerja yang sudah terlaksana akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- QUIZ SERU + PERINGKAT --}}
    <section class="gs-section" id="quiz-seru">
        <div class="gs-section-head">
            <h2 class="gs-section-title">Quiz Seru &amp; Peringkat</h2>
            <span id="gsQuizProgress" class="gs-badge"></span>
        </div>

        <div class="gs-quiz-layout">
            <div class="gs-card" style="padding:26px;" id="gsQuizApp">
                <h3 id="gsQuizQuestion" style="margin:0 0 14px; font-size:1.15rem; font-weight:800;"></h3>
                <div id="gsQuizOptions" style="display:grid; gap:10px;"></div>
                <div id="gsQuizFeedback" style="margin-top:14px; font-size:0.92rem; color:var(--muted);"></div>

                <div style="margin-top:18px; display:flex; flex-wrap:wrap; gap:10px; align-items:center; justify-content:space-between;">
                    <div style="display:flex; gap:8px;">
                        <button type="button" class="gs-btn-ghost" id="gsQuizPrev">Sebelumnya</button>
                        <button type="button" class="gs-btn-primary" id="gsQuizNext">Berikutnya</button>
                    </div>
                    <button type="button" class="gs-btn-ghost" id="gsQuizReset">Ulangi Kuis</button>
                </div>
            </div>

            <div class="gs-card" style="padding:22px;">
                <h3 style="margin:0 0 4px; font-size:1.08rem; font-weight:800;">Papan Peringkat Peserta Quiz</h3>
                <p style="margin:0 0 14px; font-size:0.86rem; color:var(--muted);">Diurutkan berdasarkan skor tertinggi pengguna.</p>
                <div id="gsQuizLeaderboard">
                    @if ($leaderboard->isEmpty())
                        <p style="margin:0; font-size:0.9rem; color:var(--muted);">Belum ada riwayat skor tersimpan.</p>
                    @else
                        <div style="display:grid; gap:8px;">
                            @foreach ($leaderboard as $i => $row)
                                <div class="gs-rank-row {{ $i === 0 ? 'gs-rank-row--top' : '' }}">
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <span class="gs-rank-pos {{ $i < 3 ? 'gs-rank-pos--medal' : '' }}">{{ $i + 1 }}</span>
                                        <div>
                                            <div style="font-weight:700; font-size:0.9rem;">{{ $row->name ?: $row->username }}</div>
                                            <div style="font-size:0.76rem; color:var(--muted);">{{ $row->attempts_count }}x percobaan</div>
                                        </div>
                                    </div>
                                    <div style="font-weight:800; color:var(--navy); font-size:0.92rem;">
                                        {{ $row->best_score }}/{{ max(1, (int) $row->total_q) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- DAMPAK & STATISTIK --}}
    <section class="gs-section" id="dampak-statistik">
        <div class="gs-section-head">
            <h2 class="gs-section-title">Dampak &amp; Pencapaian Website Kami</h2>
        </div>

        <div class="gs-grid-4">
            <div class="gs-card gs-stat-card">
                <span class="gs-squircle gs-squircle--blue" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
                <div>
                    <div class="gs-stat-lbl">Total Pengguna</div>
                    <div class="gs-stat-val">{{ $userCount }}</div>
                </div>
            </div>
            <div class="gs-card gs-stat-card">
                <span class="gs-squircle gs-squircle--teal" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </span>
                <div>
                    <div class="gs-stat-lbl">Konseling Online</div>
                    <div class="gs-stat-val">{{ $onlineCount }}</div>
                </div>
            </div>
            <div class="gs-card gs-stat-card">
                <span class="gs-squircle gs-squircle--mint" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </span>
                <div>
                    <div class="gs-stat-lbl">Konseling Offline</div>
                    <div class="gs-stat-val">{{ $offlineCount }}</div>
                </div>
            </div>
            <div class="gs-card gs-stat-card">
                <span class="gs-squircle gs-squircle--amber" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </span>
                <div>
                    <div class="gs-stat-lbl">Kunjungan Library</div>
                    <div class="gs-stat-val">{{ $visitCount }}</div>
                </div>
            </div>
        </div>

        <div class="gs-stats-layout">
            <div class="gs-card" style="padding:22px;">
                <h3 class="gs-hub-title" style="margin-bottom:14px;">Statistik Konseling</h3>
                <canvas id="gsBarChart" width="520" height="220" style="width:100%; height:auto;"></canvas>
            </div>
            <div class="gs-card" style="padding:22px;">
                <h3 class="gs-hub-title" style="margin-bottom:14px;">Proporsi Layanan</h3>
                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:20px;">
                    <canvas id="gsDonutChart" width="210" height="210"></canvas>
                    <div style="display:grid; gap:8px; font-size:0.9rem; font-weight:600;">
                        <div><span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:#0f766e; margin-right:6px;"></span>Online: {{ $onlineCount }}</div>
                        <div><span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:#16a34a; margin-right:6px;"></span>Offline: {{ $offlineCount }}</div>
                        <div><span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:#1967d2; margin-right:6px;"></span>Library: {{ $visitCount }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const questions = @json($quizData);
    const activeQuizId = @json($activeQuizId);
    const storeUrl = @json($quizStoreUrl);
    const isAuthenticated = @json(auth()->check());
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || @json(csrf_token());

    let idx = 0;
    let submittedOnce = false;
    const answers = {};
    const qEl = document.getElementById('gsQuizQuestion');
    const optsEl = document.getElementById('gsQuizOptions');
    const fbEl = document.getElementById('gsQuizFeedback');
    const progEl = document.getElementById('gsQuizProgress');
    const lbEl = document.getElementById('gsQuizLeaderboard');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderLeaderboard(rows) {
        if (!lbEl) return;
        if (!Array.isArray(rows) || rows.length === 0) {
            lbEl.innerHTML = '<p style="margin:0; font-size:0.9rem; color:var(--muted);">Belum ada riwayat skor tersimpan.</p>';
            return;
        }
        lbEl.innerHTML = '<div style="display:grid; gap:8px;">' + rows.map((row, i) => {
            const name = escapeHtml(row.name || row.username || 'Peserta');
            const attempts = Number(row.attempts_count || 1);
            const best = Number(row.best_score || 0);
            const totalQ = Math.max(1, Number(row.total_q || questions.length || 1));
            return `
                <div class="gs-rank-row ${i === 0 ? 'gs-rank-row--top' : ''}">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span class="gs-rank-pos ${i < 3 ? 'gs-rank-pos--medal' : ''}">${i + 1}</span>
                        <div>
                            <div style="font-weight:700; font-size:0.9rem;">${name}</div>
                            <div style="font-size:0.76rem; color:var(--muted);">${attempts}x percobaan</div>
                        </div>
                    </div>
                    <div style="font-weight:800; color:var(--navy); font-size:0.92rem;">${best}/${totalQ}</div>
                </div>
            `;
        }).join('') + '</div>';
    }

    async function submitQuizAttempt(score, totalQuestions) {
        if (submittedOnce) return;
        submittedOnce = true;

        const statusEl = document.getElementById('gsQuizSaveStatus');
        if (!isAuthenticated) {
            if (statusEl) statusEl.textContent = 'Login terlebih dahulu agar skor tersimpan di Papan Peringkat.';
            return;
        }
        if (statusEl) statusEl.textContent = 'Menyimpan skor ke papan peringkat...';

        try {
            const res = await fetch(storeUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    quiz_id: activeQuizId,
                    score,
                    total_questions: totalQuestions,
                }),
            });

            if (!res.ok) {
                if (statusEl) statusEl.textContent = 'Gagal menyimpan skor (cek route/controller /quiz/attempts).';
                return;
            }

            const data = await res.json();
            if (Array.isArray(data.leaderboard)) {
                renderLeaderboard(data.leaderboard);
            }
            if (statusEl) statusEl.textContent = 'Skor berhasil disimpan ke Papan Peringkat.';
        } catch (e) {
            if (statusEl) statusEl.textContent = 'Koneksi gagal saat menyimpan skor.';
        }
    }

    function renderQuiz() {
        if (!questions.length) return;
        const cur = questions[idx];
        const picked = answers[idx] || null;
        progEl.textContent = `Soal ${idx + 1} dari ${questions.length}`;
        qEl.textContent = cur.q;
        optsEl.innerHTML = '';

        Object.entries(cur.options).forEach(([key, label]) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'gs-option-btn';
            btn.textContent = `${key}. ${String(label).replace(/^[A-D]\.\s*/, '')}`;
            if (picked) {
                if (key === cur.answer) btn.classList.add('is-correct');
                else if (key === picked) btn.classList.add('is-wrong');
            }
            btn.addEventListener('click', () => {
                answers[idx] = key;
                renderQuiz();
            });
            optsEl.appendChild(btn);
        });

        if (picked) {
            const isOk = picked === cur.answer;
            fbEl.innerHTML = `<strong style="color:${isOk ? '#15803d' : '#b91c1c'};">${isOk ? 'Jawaban tepat!' : 'Belum tepat.'}</strong> ${escapeHtml(cur.explain)}`;
        } else {
            fbEl.textContent = 'Pilih salah satu jawaban untuk melihat pembahasan.';
        }

        if (Object.keys(answers).length === questions.length) {
            let score = 0;
            questions.forEach((item, i) => { if (answers[i] === item.answer) score++; });
            const pct = Math.round((score / questions.length) * 100);
            fbEl.innerHTML += `
                <div style="margin-top:8px; padding:10px 12px; border-radius:12px; background:#e8f3ff; color:#0f2942;">
                    <strong>Skor Akhir: ${score}/${questions.length} (${pct}%)</strong>
                    <div id="gsQuizSaveStatus" style="font-size:0.82rem; color:var(--muted); margin-top:2px;"></div>
                </div>
            `;
            submitQuizAttempt(score, questions.length);
        }
    }

    document.getElementById('gsQuizPrev')?.addEventListener('click', () => {
        idx = (idx - 1 + questions.length) % questions.length;
        renderQuiz();
    });
    document.getElementById('gsQuizNext')?.addEventListener('click', () => {
        idx = (idx + 1) % questions.length;
        renderQuiz();
    });
    document.getElementById('gsQuizReset')?.addEventListener('click', () => {
        Object.keys(answers).forEach((k) => delete answers[k]);
        idx = 0;
        submittedOnce = false;
        renderQuiz();
    });
    renderQuiz();

    const counts = [{{ $onlineCount }}, {{ $offlineCount }}, {{ $visitCount }}];
    const labels = ['Online', 'Offline', 'Library'];
    const colors = ['#0f766e', '#16a34a', '#1967d2'];

    const barCanvas = document.getElementById('gsBarChart');
    if (barCanvas?.getContext) {
        const ctx = barCanvas.getContext('2d');
        const maxVal = Math.max(1, ...counts);
        const w = barCanvas.width, h = barCanvas.height;
        ctx.clearRect(0, 0, w, h);
        const barW = 90, gap = 65;
        const startX = (w - (counts.length * barW + (counts.length - 1) * gap)) / 2;
        counts.forEach((val, i) => {
            const bh = Math.round((val / maxVal) * (h - 65));
            const x = startX + i * (barW + gap);
            const y = h - 36 - bh;
            ctx.fillStyle = colors[i];
            ctx.beginPath();
            ctx.roundRect(x, y, barW, bh, [10, 10, 0, 0]);
            ctx.fill();
            ctx.fillStyle = '#0f2338';
            ctx.font = 'bold 13px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(String(val), x + barW / 2, y - 8);
            ctx.fillStyle = '#5a728a';
            ctx.fillText(labels[i], x + barW / 2, h - 14);
        });
    }

    const donutCanvas = document.getElementById('gsDonutChart');
    if (donutCanvas?.getContext) {
        const ctx = donutCanvas.getContext('2d');
        const total = counts.reduce((a, b) => a + b, 0);
        const cx = donutCanvas.width / 2, cy = donutCanvas.height / 2, r = 74;
        ctx.clearRect(0, 0, donutCanvas.width, donutCanvas.height);
        if (total === 0) {
            ctx.strokeStyle = '#d8e6f5';
            ctx.lineWidth = 26;
            ctx.beginPath();
            ctx.arc(cx, cy, r, 0, Math.PI * 2);
            ctx.stroke();
        } else {
            let start = -Math.PI / 2;
            counts.forEach((val, i) => {
                const slice = (val / total) * Math.PI * 2;
                ctx.strokeStyle = colors[i];
                ctx.lineWidth = 26;
                ctx.beginPath();
                ctx.arc(cx, cy, r, start, start + slice);
                ctx.stroke();
                start += slice;
            });
        }
    }
})();
</script>
@endpush