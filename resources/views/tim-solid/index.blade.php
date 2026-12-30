@extends('layouts.portal')

@section('title', 'Tim Solid — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-div-block { margin-top: 30px; }
    .gs-member-card {
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .gs-member-avatar {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        object-fit: cover;
        background: var(--blue-soft);
        color: var(--navy);
        font-weight: 800;
        font-size: 1.05rem;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border: 1px solid var(--border);
    }
    .gs-member-name { margin: 0 0 3px; font-size: 1rem; font-weight: 800; color: var(--text); }
    .gs-member-role { margin: 0; font-size: 0.86rem; color: var(--muted); font-weight: 600; }
</style>
@endpush

@section('content')
@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    $divisions = [
        'BPH' => 'BPH (Ketua, Sekretaris & Bendahara)',
        'PSDM' => 'Divisi PSDM',
        'P3' => 'Divisi P3 (Perencanaan Pengembangan Program)',
        'HUMAS_KERJASAMA' => 'Divisi Humas dan Kerjasama',
        'MEDIA_DATA' => 'Divisi Media dan Data',
    ];

    $membersByDiv = collect($divisions)->mapWithKeys(fn ($label, $code) => [$code => collect()]);

    if ($schema::hasTable('team_members')) {
        $rows = $db::table('team_members')
            ->when($schema::hasColumn('team_members', 'is_active'), fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($rows as $row) {
            $code = strtoupper(trim((string) ($row->division ?? '')));
            $normalized = match ($code) {
                'HUMAS', 'HUMAS & KERJASAMA', 'HUMAS DAN KERJASAMA' => 'HUMAS_KERJASAMA',
                'MEDIA', 'MEDIA & DATA', 'MEDIA DAN DATA' => 'MEDIA_DATA',
                default => $code,
            };
            if ($membersByDiv->has($normalized)) {
                $membersByDiv[$normalized]->push($row);
            }
        }
    }
@endphp

<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Struktur Kepengurusan</div>
            <h1 class="gs-h1">Tim Solid Forum GenRe Sleman</h1>
            <p class="gs-lead">Susunan pengurus per divisi (foto, nama, dan jabatan) yang dikelola melalui Panel Admin.</p>
        </div>
        <span class="gs-badge">5 Divisi Utama</span>
    </div>

    @foreach ($divisions as $code => $label)
        @php
            $members = $membersByDiv[$code] ?? collect();
        @endphp

        <section class="gs-div-block">
            <div class="gs-section-head">
                <h2 class="gs-section-title">{{ $label }}</h2>
                <span class="gs-badge">{{ $members->count() }} Anggota</span>
            </div>

            @if ($members->isEmpty())
                <div class="gs-card" style="padding:18px 20px;">
                    <p style="margin:0; font-size:0.89rem; color:var(--muted);">
                        Data pengurus {{ $label }} belum diinputkan di Panel Admin.
                    </p>
                </div>
            @else
                <div class="gs-grid-3">
                    @foreach ($members as $m)
                        @php
                            $initials = collect(preg_split('/\s+/', trim((string) $m->name)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp

                        <article class="gs-card gs-card--interactive gs-member-card">
                            @if (!empty($m->photo_path))
                                <img src="{{ asset('storage/' . $m->photo_path) }}" alt="{{ $m->name }}" class="gs-member-avatar">
                            @else
                                <div class="gs-member-avatar" aria-hidden="true">{{ $initials ?: 'GS' }}</div>
                            @endif
                            <div>
                                <h3 class="gs-member-name">{{ $m->name }}</h3>
                                <p class="gs-member-role">{{ $m->role_title ?? 'Pengurus' }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endforeach
</div>
@endsection