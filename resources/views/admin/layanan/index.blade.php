@extends('layouts.admin')

@section('title', 'Layanan & Konseling — Panel Admin')
@section('header_title', 'Layanan & Konseling')

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;
    $route = \Illuminate\Support\Facades\Route::class;
    $requests = $schema::hasTable('counseling_requests') ? $db::table('counseling_requests')->orderByDesc('id')->limit(50)->get() : collect();
@endphp

@include('admin.partials.flash')

<div class="gs-card" style="padding:20px; margin-bottom:16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.3rem; font-weight:800;">Antrean Konseling &amp; Library</h1>
        <p style="margin:0; color:var(--muted); font-size:0.88rem;">Perbarui status pengajuan konseling remaja, catat tindak lanjut, atau hapus data.</p>
    </div>
    <a href="{{ route('layanan.index') }}" class="gs-btn-ghost">Lihat Halaman Layanan &rarr;</a>
</div>

<div class="gs-card gs-table-wrap">
    @if ($requests->isEmpty())
        <div class="gs-empty-box">Belum ada pengajuan konseling masuk.</div>
    @else
        <table class="gs-table">
            <thead>
                <tr><th>ID</th><th>Topik / Mode</th><th>Status Saat Ini</th><th>Aksi Layanan</th></tr>
            </thead>
            <tbody>
                @foreach ($requests as $req)
                    @php $currentStatus = $req->status ?? 'Menunggu'; @endphp
                    <tr>
                        <td>#{{ $req->id }}</td>
                        <td>
                            <strong>{{ $req->topic ?? $req->mode ?? 'Konseling' }}</strong>
                            @if (!empty($req->counselor_note ?? $req->notes ?? null))
                                <div style="color:var(--muted); font-size:0.8rem; margin-top:4px;">Catatan: {{ $req->counselor_note ?? $req->notes }}</div>
                            @endif
                        </td>
                        <td><span class="gs-badge">{{ $currentStatus }}</span></td>
                        <td>
                            <div style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                                @if ($route::has('admin.layanan.status'))
                                    <form method="POST" action="{{ route('admin.layanan.status', $req->id) }}" style="display:flex; flex-wrap:wrap; gap:6px; align-items:center; margin:0;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" style="padding:6px 10px; border:1px solid var(--border); border-radius:10px; font-family:inherit; font-size:0.8rem;">
                                            @foreach (['Menunggu', 'Dijadwalkan', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                                                <option value="{{ $st }}" {{ $currentStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="counselor_note" value="{{ $req->counselor_note ?? $req->notes ?? '' }}" placeholder="Catatan konselor" style="padding:6px 10px; border:1px solid var(--border); border-radius:10px; font-family:inherit; font-size:0.8rem; min-width:160px;">
                                        <button type="submit" class="gs-btn-primary" style="padding:6px 12px; font-size:0.78rem;">Update</button>
                                    </form>
                                @endif
                                @if ($route::has('admin.layanan.destroy'))
                                    <form method="POST" action="{{ route('admin.layanan.destroy', $req->id) }}" onsubmit="return confirm('Hapus pengajuan konseling ini?')" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gs-btn-ghost" style="padding:6px 10px; font-size:0.78rem; color:#991b1b; border-color:#fecaca;">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
