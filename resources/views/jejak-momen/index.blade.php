@extends('layouts.portal')

@section('title', 'Jejak Momen — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-archive-thumb {
        width: 100%;
        height: 205px;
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

    $archiveTable = match (true) {
        $schema::hasTable('moment_archives') => 'moment_archives',
        $schema::hasTable('jejak_momen') => 'jejak_momen',
        default => null,
    };

    $archives = collect();
    if ($archiveTable) {
        $archives = $db::table($archiveTable)
            ->when($schema::hasColumn($archiveTable, 'is_published'), fn ($q) => $q->where('is_published', true))
            ->orderByDesc('id')
            ->get();
    } elseif ($schema::hasTable('news_articles')) {
        $archives = $db::table('news_articles')
            ->where('is_published', true)
            ->when($schema::hasColumn('news_articles', 'drive_url'), fn ($q) => $q->whereNotNull('drive_url'))
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->get();
    }
@endphp

<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Arsip Google Drive</div>
            <h1 class="gs-h1">Jejak Momen &amp; Dokumentasi</h1>
            <p class="gs-lead">Kumpulan tautan folder Google Drive kegiatan—setiap arsip menampilkan 1 foto pratinjau dan tombol buka Drive.</p>
        </div>
        <span class="gs-badge">{{ $archives->count() }} Folder Arsip</span>
    </div>

    <div class="gs-grid-3">
        @forelse ($archives as $arc)
            @php
                $thumb = $arc->photo_path ?? $arc->thumbnail_path ?? null;
                $driveUrl = $arc->drive_url ?? $arc->gdrive_url ?? $arc->url ?? '#';
                $category = $arc->category ?? $arc->proker_name ?? 'Dokumentasi';
            @endphp

            <article class="gs-card gs-card--interactive" style="padding:18px; display:flex; flex-direction:column;">
                @if (!empty($thumb))
                    <img src="{{ asset('storage/' . $thumb) }}" alt="{{ $arc->title }}" class="gs-archive-thumb">
                @else
                    <div class="gs-archive-thumb" style="display:grid; place-items:center; color:var(--navy); font-weight:700;">Preview Foto Arsip</div>
                @endif

                <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
                    <span class="gs-badge">{{ $category }}</span>
                    @if (!empty($arc->year))
                        <span class="gs-badge" style="background:#f1f6fc;">{{ $arc->year }}</span>
                    @endif
                </div>

                <h2 style="margin:0 0 6px; font-size:1.1rem; font-weight:800;">{{ $arc->title }}</h2>
                <p style="margin:0; font-size:0.89rem; color:var(--muted); line-height:1.55;">
                    {{ $arc->summary ?? $arc->description ?? 'Folder dokumentasi foto, berkas, dan laporan kegiatan.' }}
                </p>

                <div style="margin-top:auto; padding-top:16px;">
                    @if ($driveUrl !== '#')
                        <a href="{{ $driveUrl }}" target="_blank" rel="noopener" class="gs-btn-primary" style="width:100%;">
                            Buka Google Drive &nearr;
                        </a>
                    @else
                        <button type="button" class="gs-btn-ghost" style="width:100%; opacity:0.7; cursor:not-allowed;" disabled>
                            Link Drive Belum Diisi
                        </button>
                    @endif
                </div>
            </article>
        @empty
            <div class="gs-card gs-empty">
                <h2 style="margin:0 0 6px; font-size:1.15rem; font-weight:800;">Belum ada arsip Google Drive</h2>
                <p class="gs-lead">Tambahkan foto pratinjau dan tautan Google Drive kegiatan melalui Panel Admin.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection