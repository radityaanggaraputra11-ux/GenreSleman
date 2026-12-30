@extends('layouts.portal')

@section('title', 'Shop — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-shop-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
    .gs-filter-pill {
        padding: 8px 15px;
        border-radius: 999px;
        border: 1px solid var(--border);
        background: #fff;
        color: var(--navy);
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
    }
    .gs-filter-pill.is-active {
        background: var(--blue);
        border-color: var(--blue);
        color: #fff;
    }
    .gs-prod-thumb {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 16px;
        background: var(--surface-tint);
        display: block;
        margin-bottom: 14px;
    }
    .gs-po-box {
        margin-top: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background: #fffaf0;
        border: 1px solid #fde68a;
        font-size: 0.8rem;
        color: #92400e;
        line-height: 1.45;
    }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    $products = $schema::hasTable('products')
        ? $db::table('products')
            ->when($schema::hasColumn('products', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderByDesc('id')
            ->get()
        : collect();

    $now = now('Asia/Jakarta');
@endphp

<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Merchandise &amp; Media Edukasi</div>
            <h1 class="gs-h1">GenRe Store Sleman</h1>
            <p class="gs-lead">Perlengkapan PIK-R, modul edukasi, dan merchandise resmi dengan dukungan periode Pre-Order (PO).</p>
        </div>
        <span class="gs-badge">{{ $products->count() }} Produk</span>
    </div>

    <div class="gs-shop-toolbar" role="tablist" aria-label="Filter Produk">
        <button type="button" class="gs-filter-pill is-active" data-shop-filter="all">Semua</button>
        <button type="button" class="gs-filter-pill" data-shop-filter="ready">Ready Stock</button>
        <button type="button" class="gs-filter-pill" data-shop-filter="po">Pre-Order (PO)</button>
    </div>

    <div class="gs-grid-3" id="gsShopGrid">
        @forelse ($products as $p)
            @php
                $saleType = strtolower((string) ($p->sale_type ?? 'ready'));
                $isPo = $saleType === 'po';
                $poStart = !empty($p->po_start_at) ? \Illuminate\Support\Carbon::parse($p->po_start_at)->timezone('Asia/Jakarta') : null;
                $poEnd   = !empty($p->po_end_at) ? \Illuminate\Support\Carbon::parse($p->po_end_at)->timezone('Asia/Jakarta') : null;

                $poOpen = true;
                $poLabel = 'PO Dibuka';
                if ($isPo) {
                    if ($poStart && $now->lt($poStart)) {
                        $poOpen = false;
                        $poLabel = 'Segera Dibuka';
                    } elseif ($poEnd && $now->gt($poEnd)) {
                        $poOpen = false;
                        $poLabel = 'PO Ditutup';
                    }
                }
                $waUrl = $p->whatsapp_order_url ?? '#';
            @endphp

            <article class="gs-card gs-card--interactive" data-sale-type="{{ $isPo ? 'po' : 'ready' }}" style="padding:18px; display:flex; flex-direction:column;">
                @if (!empty($p->image_path))
                    <img src="{{ asset('storage/' . $p->image_path) }}" alt="{{ $p->name ?? $p->title }}" class="gs-prod-thumb">
                @else
                    <div class="gs-prod-thumb" style="display:grid; place-items:center; color:var(--navy); font-weight:700;">Foto Produk</div>
                @endif

                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:6px;">
                    <span class="gs-badge {{ $isPo ? 'gs-badge--po' : '' }}">
                        {{ $isPo ? 'Pre-Order &bull; ' . $poLabel : 'Ready Stock' }}
                    </span>
                    @if (!empty($p->category))
                        <span style="font-size:0.78rem; color:var(--muted); font-weight:600;">{{ $p->category }}</span>
                    @endif
                </div>

                <h2 style="margin:0 0 4px; font-size:1.1rem; font-weight:800;">{{ $p->name ?? $p->title }}</h2>
                <div style="font-size:1.12rem; font-weight:800; color:var(--blue); margin-bottom:6px;">
                    Rp {{ number_format((int) ($p->price ?? 0), 0, ',', '.') }}
                </div>

                <p style="margin:0; font-size:0.89rem; color:var(--muted); line-height:1.55;">{{ $p->description ?? '' }}</p>

                @if ($isPo)
                    <div class="gs-po-box">
                        <strong>Periode PO:</strong>
                        {{ $poStart ? $poStart->translatedFormat('d M Y') : 'Fleksibel' }}
                        &ndash;
                        {{ $poEnd ? $poEnd->translatedFormat('d M Y') : 'Hingga kuota penuh' }}
                        @if (!empty($p->po_quota))
                            <div><strong>Kuota:</strong> {{ $p->po_quota }} pcs</div>
                        @endif
                    </div>
                @endif

                <div style="margin-top:auto; padding-top:14px;">
                    @if ($isPo && ! $poOpen)
                        <button type="button" class="gs-btn-ghost" style="width:100%; opacity:0.7; cursor:not-allowed;" disabled>
                            {{ $poLabel }}
                        </button>
                    @else
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="gs-btn-primary" style="width:100%;">
                            {{ $isPo ? 'Ikut PO via WhatsApp' : 'Beli via WhatsApp' }} &rarr;
                        </a>
                    @endif
                </div>
            </article>
        @empty
            <div class="gs-card gs-empty">
                <h2 style="margin:0 0 6px; font-size:1.15rem; font-weight:800;">Belum ada produk aktif</h2>
                <p class="gs-lead">Katalog GenRe Store akan tampil di sini setelah ditambahkan melalui Panel Admin.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const pills = Array.from(document.querySelectorAll('[data-shop-filter]'));
    const cards = Array.from(document.querySelectorAll('#gsShopGrid [data-sale-type]'));
    pills.forEach((pill) => {
        pill.addEventListener('click', () => {
            const filter = pill.dataset.shopFilter;
            pills.forEach((p) => p.classList.toggle('is-active', p === pill));
            cards.forEach((card) => {
                card.style.display = (filter === 'all' || card.dataset.saleType === filter) ? 'flex' : 'none';
            });
        });
    });
})();
</script>
@endpush