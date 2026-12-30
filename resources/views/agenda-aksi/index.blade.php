@extends('layouts.portal')

@section('title', 'Agenda Aksi — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-proker-thumb {
        width: 100%;
        height: 185px;
        object-fit: cover;
        border-radius: 16px;
        background: var(--blue-soft);
        display: block;
        margin-bottom: 14px;
    }
    .gs-proker-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    $programs = $schema::hasTable('work_programs')
        ? $db::table('work_programs')
            ->when($schema::hasColumn('work_programs', 'is_published'), fn ($q) => $q->where('is_published', true))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get()
        : collect();
@endphp

<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Program Kerja Tahunan</div>
            <h1 class="gs-h1">Agenda Aksi Forum GenRe Sleman</h1>
            <p class="gs-lead">Daftar program kerja utama organisasi—berbeda dari menu Event yang khusus untuk pendaftaran peserta.</p>
        </div>
        <a href="{{ route('event.index') }}" class="gs-btn-ghost">Ke Pendaftaran Event &rarr;</a>
    </div>

    <div class="gs-grid-3">
        @forelse ($programs as $proker)
            <article class="gs-card gs-card--interactive" style="padding:18px; display:flex; flex-direction:column;">
                @if (!empty($proker->photo_path))
                    <img src="{{ asset('storage/' . $proker->photo_path) }}" alt="{{ $proker->title }}" class="gs-proker-thumb">
                @else
                    <div class="gs-proker-thumb" style="display:grid; place-items:center; color:var(--navy); font-weight:700;">Program Kerja</div>
                @endif

                <div class="gs-proker-meta">
                    <span class="gs-badge">{{ $proker->division ?: 'Program Kerja' }}</span>
                </div>

                <h2 style="margin:0 0 6px; font-size:1.12rem; font-weight:800;">{{ $proker->title }}</h2>
                <p style="margin:0; font-size:0.9rem; color:var(--muted); line-height:1.58;">
                    {{ $proker->summary ?: \Illuminate\Support\Str::limit(strip_tags($proker->description ?? ''), 145) }}
                </p>

                @if (!empty($proker->description) && $proker->summary)
                    <details style="margin-top:12px;">
                        <summary style="cursor:pointer; font-size:0.84rem; font-weight:700; color:var(--blue);">Rincian Proker</summary>
                        <p style="margin:8px 0 0; font-size:0.86rem; color:var(--text); line-height:1.6;">
                            {!! nl2br(e($proker->description)) !!}
                        </p>
                    </details>
                @endif
            </article>
        @empty
            <div class="gs-card gs-empty">
                <h2 style="margin:0 0 6px; font-size:1.15rem; font-weight:800;">Belum ada Agenda Aksi dipublikasikan</h2>
                <p class="gs-lead">Tambahkan dan atur daftar program kerja melalui Panel Admin.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection