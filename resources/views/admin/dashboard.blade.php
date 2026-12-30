@extends('layouts.admin')

@section('title', 'Dashboard Admin — Forum GenRe Sleman')
@section('header_title', 'Dashboard Admin')

@push('styles')
<style>
    .gs-adm-hero { padding: 24px 26px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 18px; }
    .gs-adm-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 20px; }
    .gs-adm-kpi { padding: 18px 20px; }
    .gs-adm-kpi-lbl { font-size: 0.8rem; font-weight: 700; color: var(--muted); }
    .gs-adm-kpi-val { font-size: 1.75rem; font-weight: 800; color: var(--navy); margin-top: 4px; }
    .gs-adm-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    .gs-adm-mod { padding: 20px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; }
    .gs-adm-mod h2 { margin: 0 0 6px; font-size: 1.05rem; font-weight: 800; }
    .gs-adm-mod p { margin: 0; font-size: 0.88rem; color: var(--muted); line-height: 1.5; }
    @media (max-width: 1020px) {
        .gs-adm-kpis, .gs-adm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 580px) {
        .gs-adm-kpis, .gs-adm-grid { grid-template-columns: minmax(0, 1fr); }
    }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;
    $route = \Illuminate\Support\Facades\Route::class;

    $usersTotal = $schema::hasTable('users') ? $db::table('users')->count() : 0;
    $eventsTotal = $schema::hasTable('events') ? $db::table('events')->count() : 0;
    $counselingTotal = $schema::hasTable('counseling_requests') ? $db::table('counseling_requests')->count() : 0;
    $attemptsTotal = $schema::hasTable('quiz_attempts') ? $db::table('quiz_attempts')->count() : 0;

    $modules = [
        ['route' => 'admin.events.index', 'title' => 'Kelola Event', 'desc' => 'Publikasi event, kuota, dan pantau pendaftar anggota.'],
        ['route' => 'admin.shop.index', 'title' => 'Kelola GenRe Store', 'desc' => 'Atur katalog produk, sistem PO, dan status pesanan.'],
        ['route' => 'admin.layanan.index', 'title' => 'Layanan & Konseling', 'desc' => 'Tinjau pengajuan konseling online/offline dan modul library.'],
        ['route' => 'admin.konten.index', 'title' => 'Konten & Quiz', 'desc' => 'Kelola kuis aktif, soal, peringkat, serta konten Jelajah.'],
        ['route' => 'admin.berita-acara.index', 'title' => 'Berita Acara', 'desc' => 'Publikasi liputan program kerja dan dokumentasi kegiatan.'],
        ['route' => 'admin.users.index', 'title' => 'Manajemen Pengguna', 'desc' => 'Cek status aktif akun, peran, dan kelengkapan biodata.'],
    ];
@endphp

<section class="gs-card gs-adm-hero">
    <div style="min-width:0;">
        <div class="gs-badge" style="margin-bottom:6px;">ROLE_ADMIN</div>
        <h1 style="margin:0 0 4px; font-size:1.55rem; font-weight:800;">Ringkasan Operasional Portal</h1>
        <p style="margin:0; color:var(--muted); font-size:0.92rem;">Pantau data utama Forum GenRe Sleman dan masuk ke modul pengelolaan.</p>
    </div>
    <a href="{{ route('profil.index') }}" class="gs-btn-ghost">Profil Admin</a>
</section>

<section class="gs-adm-kpis">
    <div class="gs-card gs-adm-kpi"><div class="gs-adm-kpi-lbl">Total Pengguna</div><div class="gs-adm-kpi-val">{{ $usersTotal }}</div></div>
    <div class="gs-card gs-adm-kpi"><div class="gs-adm-kpi-lbl">Total Event</div><div class="gs-adm-kpi-val">{{ $eventsTotal }}</div></div>
    <div class="gs-card gs-adm-kpi"><div class="gs-adm-kpi-lbl">Pengajuan Konseling</div><div class="gs-adm-kpi-val">{{ $counselingTotal }}</div></div>
    <div class="gs-card gs-adm-kpi"><div class="gs-adm-kpi-lbl">Percobaan Quiz</div><div class="gs-adm-kpi-val">{{ $attemptsTotal }}</div></div>
</section>

<section class="gs-adm-grid">
    @foreach ($modules as $mod)
        @php $url = $route::has($mod['route']) ? route($mod['route']) : '#'; @endphp
        <article class="gs-card gs-adm-mod">
            <div>
                <h2>{{ $mod['title'] }}</h2>
                <p>{{ $mod['desc'] }}</p>
            </div>
            <a href="{{ $url }}" class="gs-btn-primary" style="width:fit-content;">Buka Modul &rarr;</a>
        </article>
    @endforeach
</section>
@endsection
