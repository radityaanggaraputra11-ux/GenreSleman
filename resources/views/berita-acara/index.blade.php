@extends('layouts.portal')

@section('title', 'Berita Acara — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-news-thumb {
        width: 100%;
        height: 190px;
        object-fit: cover;
        border-radius: 16px;
        background: var(--blue-soft);
        display: block;
        margin-bottom: 14px;
    }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    $articles = $schema::hasTable('news_articles')
        ? $db::table('news_articles')
            ->where('is_published', true)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get()
        : collect();
@endphp

<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Arsip &amp; Liputan Resmi</div>
            <h1 class="gs-h1">Berita Acara &amp; Dokumentasi</h1>
            <p class="gs-lead">Laporan pelaksanaan program kerja, audiensi, dan kegiatan Forum GenRe Sleman.</p>
        </div>
        <span class="gs-badge">{{ $articles->count() }} Liputan</span>
    </div>

    <div class="gs-grid-3">
        @forelse ($articles as $item)
            <a href="{{ \Illuminate\Support\Facades\Route::has('berita-acara.show') ? route('berita-acara.show', $item->slug) : '#' }}"
               class="gs-card gs-card--interactive" style="padding:18px; display:flex; flex-direction:column;">
                @if (!empty($item->photo_path))
                    <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->title }}" class="gs-news-thumb">
                @else
                    <div class="gs-news-thumb" style="display:grid; place-items:center; color:var(--navy); font-weight:700;">Dokumentasi Proker</div>
                @endif

                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
                    <span class="gs-badge">{{ $item->proker_name ?? 'Berita Acara' }}</span>
                    @if (!empty($item->event_date))
                        <span style="font-size:0.78rem; color:var(--muted); font-weight:600; align-self:center;">
                            {{ \Illuminate\Support\Carbon::parse($item->event_date)->translatedFormat('d M Y') }}
                        </span>
                    @endif
                </div>

                <h2 style="margin:0 0 6px; font-size:1.12rem; font-weight:800;">{{ $item->title }}</h2>
                <p style="margin:0; font-size:0.9rem; color:var(--muted); line-height:1.58;">
                    {{ $item->summary ?? \Illuminate\Support\Str::limit(strip_tags($item->content ?? ''), 135) }}
                </p>

                <div style="margin-top:auto; padding-top:14px; font-size:0.86rem; font-weight:800; color:var(--blue);">
                    Baca Liputan &rarr;
                </div>
            </a>
        @empty
            <div class="gs-card gs-empty">
                <h2 style="margin:0 0 6px; font-size:1.15rem; font-weight:800;">Belum ada berita acara</h2>
                <p class="gs-lead">Liputan kegiatan akan muncul setelah dipublikasikan oleh admin.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection