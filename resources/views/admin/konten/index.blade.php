@extends('layouts.admin')

@section('title', 'Konten & Quiz — Panel Admin')
@section('header_title', 'Konten & Quiz')

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;
    $route = \Illuminate\Support\Facades\Route::class;
    $quizzes = $schema::hasTable('quizzes') ? $db::table('quizzes')->orderByDesc('id')->limit(30)->get() : collect();
    $leaderboard = ($schema::hasTable('quiz_attempts') && $schema::hasTable('users'))
        ? $db::table('quiz_attempts')
            ->join('users', 'users.id', '=', 'quiz_attempts.user_id')
            ->select('users.name', 'users.username', $db::raw('MAX(quiz_attempts.score) as best_score'), $db::raw('COUNT(*) as attempts_count'))
            ->groupBy('users.id', 'users.name', 'users.username')
            ->orderByDesc('best_score')
            ->limit(10)
            ->get()
        : collect();
@endphp

@include('admin.partials.flash')

<div class="gs-card" style="padding:20px; margin-bottom:16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
    <div>
        <h1 style="margin:0 0 4px; font-size:1.3rem; font-weight:800;">Konten, Quiz &amp; Jelajah</h1>
        <p style="margin:0; color:var(--muted); font-size:0.88rem;">Tambah kuis, pantau peringkat, dan buka halaman Jelajah.</p>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:8px;">
        <a href="{{ route('tentang-kami.index') }}" class="gs-btn-ghost">Tentang Kami</a>
        <a href="{{ route('agenda-aksi.index') }}" class="gs-btn-ghost">Agenda Aksi</a>
        <a href="{{ route('jejak-momen.index') }}" class="gs-btn-ghost">Jejak Momen</a>
        <a href="{{ route('tim-solid.index') }}" class="gs-btn-ghost">Tim Solid</a>
    </div>
</div>

<div class="gs-card" style="padding:20px; margin-bottom:16px;">
    <h2 style="margin:0 0 12px; font-size:1rem; font-weight:800;">Tambah Quiz Baru</h2>
    <form method="POST" action="{{ $route::has('admin.konten.quizzes.store') ? route('admin.konten.quizzes.store') : '#' }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
        @csrf
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul Quiz *" required style="flex:1 1 240px; padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
        <input type="text" name="description" value="{{ old('description') }}" placeholder="Deskripsi singkat" style="flex:1 1 240px; padding:10px 12px; border:1px solid var(--border); border-radius:12px; font-family:inherit;">
        <label style="display:inline-flex; align-items:center; gap:6px; font-size:0.86rem; font-weight:700;">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}> Aktif
        </label>
        <button type="submit" class="gs-btn-primary">Simpan Quiz</button>
    </form>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:16px;">
    <div class="gs-card gs-table-wrap">
        <div style="padding:16px 18px; font-weight:800; border-bottom:1px solid var(--border-soft);">Daftar Quiz</div>
        @if ($quizzes->isEmpty())
            <div class="gs-empty-box">Belum ada data kuis.</div>
        @else
            <table class="gs-table">
                <thead><tr><th>ID</th><th>Judul</th><th>Aktif</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($quizzes as $q)
                        <tr>
                            <td>#{{ $q->id }}</td>
                            <td><strong>{{ $q->title }}</strong></td>
                            <td><span class="gs-badge">{{ !empty($q->is_active) ? 'Ya' : 'Tidak' }}</span></td>
                            <td>
                                @if ($route::has('admin.konten.quizzes.destroy'))
                                    <form method="POST" action="{{ route('admin.konten.quizzes.destroy', $q->id) }}" onsubmit="return confirm('Hapus kuis ini?')" style="margin:0;">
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

    <div class="gs-card gs-table-wrap">
        <div style="padding:16px 18px; font-weight:800; border-bottom:1px solid var(--border-soft);">Top 10 Peringkat Quiz</div>
        @if ($leaderboard->isEmpty())
            <div class="gs-empty-box">Belum ada percobaan kuis.</div>
        @else
            <table class="gs-table">
                <thead><tr><th>#</th><th>Peserta</th><th>Skor</th></tr></thead>
                <tbody>
                    @foreach ($leaderboard as $idx => $row)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td><strong>{{ $row->name ?? $row->username }}</strong></td>
                            <td><span class="gs-badge">{{ $row->best_score }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
