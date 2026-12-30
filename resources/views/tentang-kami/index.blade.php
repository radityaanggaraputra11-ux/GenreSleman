@extends('layouts.portal')

@section('title', 'Tentang Kami — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-about-hero {
        padding: 28px;
        margin-bottom: 22px;
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
        gap: 24px;
        align-items: center;
    }
    .gs-about-photo {
        width: 100%;
        height: 260px;
        object-fit: cover;
        border-radius: 18px;
        background: var(--blue-soft);
        display: block;
    }
    .gs-list-clean {
        margin: 0;
        padding-left: 18px;
        color: var(--muted);
        line-height: 1.75;
        font-size: 0.94rem;
    }
    @media (max-width: 820px) {
        .gs-about-hero { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    $profile = $schema::hasTable('organization_profiles')
        ? $db::table('organization_profiles')->orderByDesc('id')->first()
        : null;

    $missionLines = [];
    if ($profile && !empty($profile->mission)) {
        $missionLines = array_values(array_filter(
            array_map('trim', preg_split('/\R+/', (string) $profile->mission))
        ));
    }
@endphp

<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Profil Organisasi</div>
            <h1 class="gs-h1">{{ $profile->title ?? 'Tentang Forum GenRe Sleman' }}</h1>
            <p class="gs-lead">Wadah kolaborasi remaja dan PIK-R di Kabupaten Sleman dalam mengampanyekan Generasi Berencana.</p>
        </div>
        @if (!empty($profile->profile_pdf_url))
            <a href="{{ $profile->profile_pdf_url }}" target="_blank" rel="noopener" class="gs-btn-primary">
                Unduh Profil (PDF) &nearr;
            </a>
        @endif
    </div>

    <section class="gs-card gs-about-hero">
        <div>
            <span class="gs-badge" style="margin-bottom:10px;">Kabupaten Sleman</span>
            <h2 style="margin:0 0 10px; font-size:1.35rem; font-weight:800; color:var(--navy);">
                Ruang Tumbuh &amp; Jejaring PIK-R
            </h2>
            <p class="gs-lead" style="margin-bottom:16px;">
                {{ $profile->about_body ?? 'Forum GenRe Sleman menghimpun duta, fasilitator, dan konselor sebaya untuk mendorong pendewasaan usia perkawinan, kesehatan reproduksi remaja, pencegahan stunting dan NAPZA, serta kepemimpinan muda yang berdampak.' }}
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:10px;">
                <a href="{{ route('agenda-aksi.index') }}" class="gs-btn-primary">Lihat Agenda Aksi &rarr;</a>
                <a href="{{ route('tim-solid.index') }}" class="gs-btn-ghost">Struktur Tim Solid</a>
            </div>
        </div>

        @if (!empty($profile->banner_path))
            <img src="{{ asset('storage/' . $profile->banner_path) }}" alt="Profil Forum GenRe Sleman" class="gs-about-photo">
        @else
            <div class="gs-about-photo" style="display:grid; place-items:center; color:var(--navy); font-weight:700; padding:18px; text-align:center;">
                Foto Profil Organisasi (Atur via Panel Admin)
            </div>
        @endif
    </section>

    <section class="gs-grid-2">
        <div class="gs-card" style="padding:26px;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span class="gs-squircle gs-squircle--sm gs-squircle--blue" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l7 4v5c0 5-3.2 8.2-7 9-3.8-.8-7-4-7-9V7l7-4z"/></svg>
                </span>
                <h2 style="margin:0; font-size:1.15rem; font-weight:800;">Visi Kami</h2>
            </div>
            <p class="gs-lead">
                {{ $profile->vision ?? 'Menjadi pusat penggerak generasi muda Sleman yang berencana, berkarakter, sehat, dan berdaya saing.' }}
            </p>
        </div>

        <div class="gs-card" style="padding:26px;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:12px;">
                <span class="gs-squircle gs-squircle--sm gs-squircle--mint" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </span>
                <h2 style="margin:0; font-size:1.15rem; font-weight:800;">Misi Utama</h2>
            </div>
            @if (count($missionLines) > 0)
                <ol class="gs-list-clean">
                    @foreach ($missionLines as $line)
                        <li>{{ preg_replace('/^\d+[\.\)]\s*/', '', $line) }}</li>
                    @endforeach
                </ol>
            @else
                <ol class="gs-list-clean">
                    <li>Mengedukasi remaja tentang PUP, kesehatan reproduksi, dan perencanaan masa depan.</li>
                    <li>Membina serta memperkuat jejaring PIK-R di sekolah dan kalurahan Sleman.</li>
                    <li>Menghadirkan ruang konseling sebaya yang aman, empatik, dan rahasia.</li>
                </ol>
            @endif
        </div>
    </section>
</div>
@endsection