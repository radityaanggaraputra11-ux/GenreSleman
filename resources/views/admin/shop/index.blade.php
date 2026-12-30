@extends('layouts.admin')

@section('title', 'Kelola GenRe Store — Panel Admin')
@section('header_title', 'Kelola GenRe Store')

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;
    $route = \Illuminate\Support\Facades\Route::class;
    $products = $schema::hasTable('products') ? $db::table('products')->orderByDesc('id')->limit(50)->get() : collect();
@endphp

@include('admin.partials.flash')

<div class="gs-card" style="padding:20px; margin-bottom:16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.3rem; font-weight:800;">Katalog GenRe Store</h1>
        <p style="margin:0; color:var(--muted); font-size:0.88rem;">Tambah produk, atur stok/PO, dan hapus item.</p>
    </div>
    <a href="{{ route('shop.index') }}" class="gs-btn-ghost">Lihat Store Publik &rarr;</a>
</div>

<div class="gs-card" style="padding:20px; margin-bottom:16px;">
    <h2 style="margin:0 0 12px; font-size:1rem; font-weight:800;">Tambah Produk</h2>
    <form method="POST" action="{{ $route::has('admin.shop.store') ? route('admin.shop.store') : '#' }}" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px;">
        @csrf
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Produk *" required style="padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
        <input type="number" name="price" value="{{ old('price') }}" placeholder="Harga (Rp) *" min="0" required style="padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
        <input type="number" name="stock" value="{{ old('stock') }}" placeholder="Stok" min="0" style="padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
        <select name="status" style="padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
            @foreach (['Tersedia', 'Pre-Order', 'Habis'] as $st)
                <option value="{{ $st }}" {{ old('status', 'Tersedia') === $st ? 'selected' : '' }}>{{ $st }}</option>
            @endforeach
        </select>
        <div style="grid-column:1 / -1;">
            <button type="submit" class="gs-btn-primary">Simpan Produk</button>
        </div>
    </form>
</div>

<div class="gs-card gs-table-wrap">
    @if ($products->isEmpty())
        <div class="gs-empty-box">Belum ada data produk di database.</div>
    @else
        <table class="gs-table">
            <thead>
                <tr><th>ID</th><th>Produk</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($products as $p)
                    @php $price = $p->price ?? $p->harga ?? null; @endphp
                    <tr>
                        <td>#{{ $p->id }}</td>
                        <td><strong>{{ $p->name ?? $p->title ?? 'Produk' }}</strong></td>
                        <td>{{ $price !== null ? 'Rp ' . number_format((int) $price, 0, ',', '.') : '-' }}</td>
                        <td><span class="gs-badge">{{ $p->status ?? 'Tersedia' }}</span></td>
                        <td>
                            @if ($route::has('admin.shop.destroy'))
                                <form method="POST" action="{{ route('admin.shop.destroy', $p->id) }}" onsubmit="return confirm('Hapus produk ini?')" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="gs-btn-ghost" style="padding:5px 11px; font-size:0.78rem; color:#991b1b; border-color:#fecaca;">Hapus</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
