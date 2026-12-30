@extends('layouts.portal')

@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    if (!isset($article) || !is_object($article)) {
        $slugParam = request()->route('slug') ?? request()->route('berita_acara') ?? request()->route('id');
        $article = null;

        if ($schema::hasTable('news_articles') && $slugParam !== null) {
            $query = $db::table('news_articles')->where('is_published', true);
            $article = is_numeric($slugParam)
                ? $query->where('id', (int) $slugParam)->first()
                : $query->where('slug', (string) $slugParam)->first();
        }
    }

    $pageTitle = ($article->title ?? 'Berita Acara') . ' — Forum GenRe Sleman';

    $prevArticle = null;
    $nextArticle = null;
    if (isset($article) && is_object($article) && $schema::hasTable('news_articles')) {
        $prevArticle = $db::table('news_articles')
            ->where('is_published', true)
            ->where('id', '<', $article->id)
            ->orderByDesc('id')
            ->first(['id', 'slug', 'title']);

        $nextArticle = $db::table('news_articles')
            ->where('is_published', true)
            ->where('id', '>', $article->id)
            ->orderBy('id')
            ->first(['id', 'slug', 'title']);
    }

    $routeExists = \Illuminate\Support\Facades\Route::has('berita-acara.show');
    $prevUrl = $prevArticle
        ? ($routeExists ? route('berita-acara.show', $prevArticle->slug ?: $prevArticle->id) : url('/berita-acara/' . ($prevArticle->slug ?: $prevArticle->id)))
        : null;
    $nextUrl = $nextArticle
        ? ($routeExists ? route('berita-acara.show', $nextArticle->slug ?: $nextArticle->id) : url('/berita-acara/' . ($nextArticle->slug ?: $nextArticle->id)))
        : null;
@endphp

@section('title', $pageTitle)

@push('styles')
<style>
    .gs-article-wrap { max-width: 900px; }
    .gs-article-topbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .gs-article-card { padding: 34px 36px; }
    .gs-article-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
    .gs-article-summary {
        margin: 0 0 22px;
        padding: 14px 18px;
        border-radius: 16px;
        background: var(--surface-tint);
        border-left: 4px solid var(--blue);
        color: var(--navy);
        font-size: 0.96rem;
        font-weight: 600;
        line-height: 1.6;
    }
    .gs-article-cover {
        width: 100%;
        max-height: 460px;
        object-fit: cover;
        border-radius: 18px;
        background: var(--blue-soft);
        display: block;
        margin-bottom: 24px;
        border: 1px solid var(--border-soft);
    }
    .gs-article-body {
        font-size: 1rem;
        line-height: 1.82;
        color: var(--text);
        word-break: break-word;
    }
    .gs-article-body p { margin: 0 0 16px; }
    .gs-article-body p:last-child { margin-bottom: 0; }
    .gs-article-foot {
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid var(--border-soft);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }
    .gs-article-nav {
        margin-top: 18px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .gs-article-nav-card {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .gs-article-nav-label {
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .gs-article-nav-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--navy);
    }
    @media (max-width: 720px) {
        .gs-article-card { padding: 22px 20px; }
        .gs-article-nav { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="gs-container gs-article-wrap">
    <div class="gs-article-topbar">
        <a href="{{ route('berita-acara.index') }}" class="gs-btn-ghost">&larr; Kembali ke Berita Acara</a>
        @if (isset($article) && is_object($article))
            <button type="button" class="gs-btn-ghost" id="gsCopyLinkBtn" data-url="{{ request()->fullUrl() }}">
                Salin Tautan
            </button>
        @endif
    </div>

    @if (!isset($article) || !is_object($article))
        <div class="gs-card gs-empty">
            <h1 class="gs-h1" style="margin-bottom:8px;">Berita acara tidak ditemukan</h1>
            <p class="gs-lead" style="margin-bottom:18px;">
                Liputan mungkin belum dipublikasikan, sudah diarsipkan, atau tautan tidak sesuai.
            </p>
            <a href="{{ route('berita-acara.index') }}" class="gs-btn-primary">Lihat Semua Berita Acara</a>
        </div>
    @else
        @php
            $contentRaw = (string) ($article->content ?? '');
            $hasHtmlTags = $contentRaw !== strip_tags($contentRaw);
            $paragraphs = preg_split('/\R{2,}/', trim($contentRaw)) ?: [];
        @endphp

        <article class="gs-card gs-article-card">
            <div class="gs-article-meta">
                <span class="gs-badge">{{ $article->proker_name ?? 'Berita Acara' }}</span>
                @if (!empty($article->event_date))
                    <span class="gs-badge" style="background:#f1f6fc;">
                        {{ \Illuminate\Support\Carbon::parse($article->event_date)->timezone('Asia/Jakarta')->translatedFormat('d F Y') }}
                    </span>
                @endif
                @if (!empty($article->location))
                    <span class="gs-badge" style="background:#eefaf3; color:#11663b;">
                        {{ $article->location }}
                    </span>
                @endif
            </div>

            <h1 class="gs-h1" style="margin-bottom:14px;">{{ $article->title }}</h1>

            @if (!empty($article->summary))
                <div class="gs-article-summary">{{ $article->summary }}</div>
            @endif

            @if (!empty($article->photo_path))
                <img src="{{ asset('storage/' . $article->photo_path) }}" alt="{{ $article->title }}" class="gs-article-cover">
            @endif

            <div class="gs-article-body">
                @if ($hasHtmlTags)
                    {!! $contentRaw !!}
                @elseif (count($paragraphs) > 1)
                    @foreach ($paragraphs as $para)
                        <p>{!! nl2br(e(trim($para))) !!}</p>
                    @endforeach
                @else
                    <p>{!! nl2br(e($contentRaw)) !!}</p>
                @endif
            </div>

            <div class="gs-article-foot">
                <div style="font-size:0.86rem; color:var(--muted);">
                    Dipublikasikan oleh <strong style="color:var(--navy);">Forum GenRe Sleman</strong>
                </div>
                @if (!empty($article->drive_url) || !empty($article->gdrive_url))
                    <a href="{{ $article->drive_url ?? $article->gdrive_url }}" target="_blank" rel="noopener" class="gs-btn-primary">
                        Buka Arsip Google Drive &nearr;
                    </a>
                @endif
            </div>
        </article>

        @if ($prevUrl || $nextUrl)
            <nav class="gs-article-nav" aria-label="Navigasi Berita Acara">
                @if ($prevUrl)
                    <a href="{{ $prevUrl }}" class="gs-card gs-card--interactive gs-article-nav-card">
                        <span class="gs-article-nav-label">&larr; Sebelumnya</span>
                        <span class="gs-article-nav-title">{{ $prevArticle->title }}</span>
                    </a>
                @else
                    <div></div>
                @endif

                @if ($nextUrl)
                    <a href="{{ $nextUrl }}" class="gs-card gs-card--interactive gs-article-nav-card" style="text-align:right;">
                        <span class="gs-article-nav-label">Berikutnya &rarr;</span>
                        <span class="gs-article-nav-title">{{ $nextArticle->title }}</span>
                    </a>
                @endif
            </nav>
        @endif
    @endif
</div>
@endsection

@push('scripts')
<script>
(function () {
    const btn = document.getElementById('gsCopyLinkBtn');
    if (!btn) return;

    btn.addEventListener('click', async () => {
        const url = btn.dataset.url || window.location.href;
        const original = btn.textContent.trim();

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(url);
            } else {
                const temp = document.createElement('input');
                temp.value = url;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
            }
            btn.textContent = 'Tautan Tersalin';
        } catch (err) {
            btn.textContent = 'Gagal Menyalin';
        }

        window.setTimeout(() => {
            btn.textContent = original;
        }, 1800);
    });
})();
</script>
@endpush