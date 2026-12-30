@extends('layouts.portal')

@section('title', 'Riwayat Aktivitas — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-riw-wrap,
    .gs-riw-wrap * {
        box-sizing: border-box;
    }
    .gs-riw-wrap {
        overflow-x: clip;
    }
    .gs-riw-hero {
        padding: 24px 26px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
    }
    .gs-riw-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }
    .gs-riw-stat {
        min-width: 0;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .gs-riw-stat > div {
        min-width: 0;
    }
    .gs-riw-stat-lbl {
        font-size: 0.78rem;
        color: var(--muted);
        font-weight: 700;
    }
    .gs-riw-stat-val {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text);
        line-height: 1.15;
    }
    .gs-riw-sections {
        display: grid;
        gap: 18px;
    }
    .gs-riw-card {
        min-width: 0;
        overflow: hidden;
        padding: 22px 24px;
    }
    .gs-riw-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }
    .gs-riw-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }
    .gs-riw-title {
        margin: 0;
        font-size: 1.12rem;
        font-weight: 800;
        color: var(--text);
        overflow-wrap: anywhere;
    }
    .gs-riw-list {
        display: grid;
        gap: 10px;
    }
    .gs-riw-item {
        padding: 14px 16px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: #f8fbff;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        min-width: 0;
    }
    .gs-riw-item-main {
        min-width: 0;
        flex: 1 1 220px;
    }
    .gs-riw-item-title {
        font-weight: 800;
        color: var(--text);
        font-size: 0.96rem;
        overflow-wrap: anywhere;
    }
    .gs-riw-item-meta {
        font-size: 0.83rem;
        color: var(--muted);
        margin-top: 3px;
        overflow-wrap: anywhere;
    }
    .gs-riw-empty {
        padding: 18px;
        border-radius: 14px;
        border: 1px dashed var(--border);
        background: #fafcff;
        color: var(--muted);
        font-size: 0.92rem;
        font-weight: 600;
        text-align: center;
    }
    @media (max-width: 960px) {
        .gs-riw-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .gs-riw-hero, .gs-riw-card { padding: 18px 14px; border-radius: 18px; }
        .gs-riw-stats { grid-template-columns: minmax(0, 1fr); }
    }
</style>
@endpush

@section('content')
@php
    $eventItems = collect($eventRegistrations ?? $events ?? []);
    $orderItems = collect($shopOrders ?? $orders ?? []);
    $counselingItems = collect($counselingRequests ?? $counselings ?? []);
    $libraryItems = collect($libraryVisits ?? $visits ?? []);
@endphp

<div class="gs-container gs-riw-wrap">
    <section class="gs-card gs-riw-hero">
        <div style="min-width:0;">
            <div class="gs-eyebrow">Log Database Anggota</div>
            <h1 class="gs-h1" style="margin-bottom:4px;">Riwayat Aktivitas</h1>
            <p class="gs-lead" style="margin:0;">
                Rekap pendaftaran event, pesanan GenRe Store, pengajuan konseling, dan kunjungan modul edukasi.
            </p>
        </div>

        <div style="display:flex; flex-wrap:wrap; gap:8px;">
            <a href="{{ route('profil.index') }}" class="gs-btn-ghost">Kembali ke Profil</a>
            <a href="{{ route('event.index') }}" class="gs-btn-primary">Cari Event</a>
        </div>
    </section>

    <section class="gs-riw-stats">
        <div class="gs-card gs-riw-stat">
            <span class="gs-squircle gs-squircle--blue" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4"/><path d="M8 3v4"/><path d="M3 10h18"/></svg>
            </span>
            <div>
                <div class="gs-riw-stat-lbl">Event</div>
                <div class="gs-riw-stat-val">{{ $eventItems->count() }}</div>
            </div>
        </div>

        <div class="gs-card gs-riw-stat">
            <span class="gs-squircle gs-squircle--mint" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/></svg>
            </span>
            <div>
                <div class="gs-riw-stat-lbl">Pesanan</div>
                <div class="gs-riw-stat-val">{{ $orderItems->count() }}</div>
            </div>
        </div>

        <div class="gs-card gs-riw-stat">
            <span class="gs-squircle gs-squircle--teal" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </span>
            <div>
                <div class="gs-riw-stat-lbl">Konseling</div>
                <div class="gs-riw-stat-val">{{ $counselingItems->count() }}</div>
            </div>
        </div>

        <div class="gs-card gs-riw-stat">
            <span class="gs-squircle gs-squircle--amber" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <div>
                <div class="gs-riw-stat-lbl">Modul</div>
                <div class="gs-riw-stat-val">{{ $libraryItems->count() }}</div>
            </div>
        </div>
    </section>

    <div class="gs-riw-sections">
        {{-- PENDAFTARAN EVENT --}}
        <section class="gs-card gs-riw-card">
            <div class="gs-riw-head">
                <div class="gs-riw-title-wrap">
                    <span class="gs-squircle gs-squircle--blue" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4"/><path d="M8 3v4"/><path d="M3 10h18"/></svg>
                    </span>
                    <h2 class="gs-riw-title">Pendaftaran Event</h2>
                </div>
                <span class="gs-badge">{{ $eventItems->count() }} data</span>
            </div>

            @if ($eventItems->isEmpty())
                <div class="gs-riw-empty">Belum ada event yang didaftarkan.</div>
            @else
                <div class="gs-riw-list">
                    @foreach ($eventItems as $item)
                        @php
                            $title = data_get($item, 'event.title') ?? data_get($item, 'event_title') ?? data_get($item, 'title') ?? 'Event GenRe';
                            $status = data_get($item, 'status') ?? 'Terdaftar';
                            $date = data_get($item, 'created_at');
                        @endphp
                        <div class="gs-riw-item">
                            <div class="gs-riw-item-main">
                                <div class="gs-riw-item-title">{{ $title }}</div>
                                <div class="gs-riw-item-meta">
                                    {{ $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y, H:i') : 'Tercatat di sistem' }}
                                </div>
                            </div>
                            <span class="gs-badge">{{ $status }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- PESANAN GENRE STORE --}}
        <section class="gs-card gs-riw-card">
            <div class="gs-riw-head">
                <div class="gs-riw-title-wrap">
                    <span class="gs-squircle gs-squircle--mint" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/></svg>
                    </span>
                    <h2 class="gs-riw-title">Pesanan GenRe Store</h2>
                </div>
                <span class="gs-badge">{{ $orderItems->count() }} data</span>
            </div>

            @if ($orderItems->isEmpty())
                <div class="gs-riw-empty">Belum ada pesanan produk.</div>
            @else
                <div class="gs-riw-list">
                    @foreach ($orderItems as $item)
                        @php
                            $productName = data_get($item, 'product.name') ?? data_get($item, 'product_name') ?? data_get($item, 'name') ?? 'Produk PO';
                            $qty = (int) (data_get($item, 'quantity') ?? data_get($item, 'qty') ?? 1);
                            $status = data_get($item, 'status') ?? 'Diproses';
                            $date = data_get($item, 'created_at');
                        @endphp
                        <div class="gs-riw-item">
                            <div class="gs-riw-item-main">
                                <div class="gs-riw-item-title">{{ $productName }} &times; {{ $qty }}</div>
                                <div class="gs-riw-item-meta">
                                    {{ $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y, H:i') : 'Tercatat di sistem' }}
                                </div>
                            </div>
                            <span class="gs-badge">{{ $status }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- PENGAJUAN KONSELING & PEERTALK --}}
        <section class="gs-card gs-riw-card">
            <div class="gs-riw-head">
                <div class="gs-riw-title-wrap">
                    <span class="gs-squircle gs-squircle--teal" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </span>
                    <h2 class="gs-riw-title">Pengajuan Konseling &amp; PeerTalk</h2>
                </div>
                <span class="gs-badge">{{ $counselingItems->count() }} data</span>
            </div>

            @if ($counselingItems->isEmpty())
                <div class="gs-riw-empty">Belum ada pengajuan konseling.</div>
            @else
                <div class="gs-riw-list">
                    @foreach ($counselingItems as $item)
                        @php
                            $topic = data_get($item, 'topic') ?? data_get($item, 'subject') ?? 'Sesi Konseling Sebaya';
                            $mode = strtoupper((string) (data_get($item, 'mode') ?? 'ONLINE'));
                            $status = data_get($item, 'status') ?? 'Menunggu';
                            $date = data_get($item, 'created_at');
                        @endphp
                        <div class="gs-riw-item">
                            <div class="gs-riw-item-main">
                                <div class="gs-riw-item-title">{{ $topic }} <span class="gs-badge" style="margin-left:6px;">{{ $mode }}</span></div>
                                <div class="gs-riw-item-meta">
                                    {{ $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y, H:i') : 'Tercatat di sistem' }}
                                </div>
                            </div>
                            <span class="gs-badge">{{ $status }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- KUNJUNGAN LIBRARY / MODUL --}}
        <section class="gs-card gs-riw-card">
            <div class="gs-riw-head">
                <div class="gs-riw-title-wrap">
                    <span class="gs-squircle gs-squircle--amber" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    </span>
                    <h2 class="gs-riw-title">Kunjungan Library / Modul</h2>
                </div>
                <span class="gs-badge">{{ $libraryItems->count() }} data</span>
            </div>

            @if ($libraryItems->isEmpty())
                <div class="gs-riw-empty">Belum ada modul yang ditandai sudah dibaca.</div>
            @else
                <div class="gs-riw-list">
                    @foreach ($libraryItems as $item)
                        @php
                            $moduleTitle = data_get($item, 'module_title') ?? data_get($item, 'title') ?? data_get($item, 'slug') ?? 'Modul PIK-R';
                            $date = data_get($item, 'visited_at') ?? data_get($item, 'created_at');
                        @endphp
                        <div class="gs-riw-item">
                            <div class="gs-riw-item-main">
                                <div class="gs-riw-item-title">{{ $moduleTitle }}</div>
                                <div class="gs-riw-item-meta">
                                    {{ $date ? \Illuminate\Support\Carbon::parse($date)->translatedFormat('d M Y, H:i') : 'Tercatat di sistem' }}
                                </div>
                            </div>
                            <span class="gs-badge">Dibaca</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection