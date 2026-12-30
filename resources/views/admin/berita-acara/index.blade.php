@extends('layouts.admin')

@section('title', 'Berita Acara — Panel Admin')
@section('header_title', 'Berita Acara')

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;
    $route = \Illuminate\Support\Facades\Route::class;
    $table = $schema::hasTable('berita_acaras') ? 'berita_acaras' : ($schema::hasTable('berita_acara') ? 'berita_acara' : null);
    $items = $table ? $db::table($table)->orderByDesc('id')->limit(50)->get() : collect();
@endphp

@include('admin.partials.flash')

<div class="gs-card" style="padding:20px; margin-bottom:16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.3rem; font-weight:800;">Berita Acara</h1>
        <p style="margin:0; color:var(--muted); font-size:0.88rem;">Publikasi dan arsip liputan kegiatan Forum GenRe Sleman.</p>
    </div>
    <a href="{{ route('berita-acara.index') }}" class="gs-btn-ghost">Lihat Publikasi &rarr;</a>
</div>

<div class="gs-card" style="padding:20px; margin-bottom:16px;">
    <h2 style="margin:0 0 12px; font-size:1rem; font-weight:800;">Tambah Berita Acara</h2>
    <form method="POST" action="{{ $route::has('admin.berita-acara.store') ? route('admin.berita-acara.store') : '#' }}" style="display:grid; gap:12px;">
        @csrf
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul Berita Acara *" required style="padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
        <textarea name="summary" rows="3" placeholder="Ringkasan / isi liputan" style="padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">{{ old('summary') }}</textarea>
        <div>
            <button type="submit" class="gs-btn-primary">Simpan Berita Acara</button>
        </div>
    </form>
</div>

<div class="gs-card gs-table-wrap">
    @if ($items->isEmpty())
        <div class="gs-empty-box">Belum ada berita acara di database.</div>
    @else
        <table class="gs-table">
            <thead><tr><th>ID</th><th>Judul</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>#{{ $item->id }}</td>
                        <td><strong>{{ $item->title ?? 'Berita Acara' }}</strong></td>
                        <td>
                            @if ($route::has('admin.berita-acara.destroy'))
                                <form method="POST" action="{{ route('admin.berita-acara.destroy', $item->id) }}" onsubmit="return confirm('Hapus berita acara ini?')" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="gs-btn-ghost" style="padding:5px 10px; font-size:0.78rem; color:#991b1b; border-color:#fecaca;">Hapus</button>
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
