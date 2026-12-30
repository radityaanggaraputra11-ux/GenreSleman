@extends('layouts.portal')

@section('title', 'Profil Akun — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-prof-wrap,
    .gs-prof-wrap * {
        box-sizing: border-box;
    }
    .gs-prof-wrap {
        overflow-x: clip;
    }
    .gs-prof-shell {
        display: grid;
        grid-template-columns: minmax(0, 310px) minmax(0, 1fr);
        gap: 22px;
        align-items: start;
        margin-bottom: 22px;
    }
    .gs-prof-side {
        min-width: 0;
        overflow: hidden;
        text-align: center;
    }
    .gs-prof-banner {
        height: 92px;
        background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
    }
    .gs-prof-avatar-wrap {
        position: relative;
        width: 96px;
        height: 96px;
        margin: -48px auto 12px;
    }
    .gs-prof-avatar {
        width: 96px;
        height: 96px;
        border-radius: 999px;
        background: #ffffff;
        border: 4px solid #ffffff;
        box-shadow: 0 10px 24px rgba(12, 59, 122, 0.14);
        display: grid;
        place-items: center;
        font-size: 2rem;
        font-weight: 800;
        color: var(--blue);
    }
    .gs-prof-online {
        position: absolute;
        right: 5px;
        bottom: 5px;
        width: 16px;
        height: 16px;
        border-radius: 999px;
        background: #16a34a;
        border: 3px solid #ffffff;
    }
    .gs-prof-side-body {
        padding: 0 22px 24px;
    }
    .gs-prof-side-name {
        margin: 0 0 8px;
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--text);
        letter-spacing: -0.02em;
        overflow-wrap: anywhere;
    }
    .gs-prof-side-meta {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
        align-items: center;
        gap: 8px;
        margin: 18px 0;
        padding: 14px 0;
        border-top: 1px solid var(--border-soft);
        border-bottom: 1px solid var(--border-soft);
    }
    .gs-prof-divider {
        width: 1px;
        height: 32px;
        background: var(--border);
    }
    .gs-prof-mini-val {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--blue);
        line-height: 1.2;
    }
    .gs-prof-mini-val--ok {
        color: #15803d;
    }
    .gs-prof-mini-lbl {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--muted);
        text-transform: uppercase;
        margin-top: 2px;
    }
    .gs-prof-side-actions {
        display: grid;
        gap: 10px;
    }
    .gs-prof-action-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .gs-btn-danger-soft {
        width: 100%;
        padding: 11px 14px;
        border-radius: 14px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        font-weight: 800;
        font-size: 0.9rem;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .gs-prof-main-card {
        min-width: 0;
        max-width: 100%;
        overflow: hidden;
        padding: 28px 30px;
    }
    .gs-prof-head-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 10px 0 18px;
    }
    .gs-prof-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        background: #f1f6fc;
        border: 1px solid var(--border);
        color: var(--muted);
        font-size: 0.8rem;
        font-weight: 700;
        max-width: 100%;
        overflow-wrap: anywhere;
    }
    .gs-prof-chip strong {
        color: var(--text);
    }
    .gs-prof-section-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        min-width: 0;
    }
    .gs-prof-section-head > div {
        min-width: 0;
    }
    .gs-prof-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .gs-prof-info-item {
        display: grid;
        gap: 6px;
        min-width: 0;
    }
    .gs-prof-info-item--full {
        grid-column: 1 / -1;
    }
    .gs-prof-info-lbl {
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .gs-prof-info-box {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        min-height: 50px;
        padding: 12px 15px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: #f8fbff;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: var(--text);
        font-size: 0.95rem;
    }
    .gs-prof-info-box--tall {
        min-height: 82px;
        align-items: flex-start;
        line-height: 1.55;
    }
    .gs-prof-info-val {
        min-width: 0;
        flex: 1 1 auto;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .gs-prof-info-ico {
        color: var(--blue);
        flex-shrink: 0;
        display: grid;
        place-items: center;
    }
    .gs-prof-form {
        display: grid;
        gap: 16px;
        margin-top: 16px;
    }
    .gs-prof-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .gs-prof-field {
        display: grid;
        gap: 6px;
        min-width: 0;
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text);
    }
    .gs-prof-field .gs-input {
        width: 100%;
        min-width: 0;
        max-width: 100%;
    }
    .gs-prof-error {
        font-size: 0.81rem;
        color: #b91c1c;
        font-weight: 600;
        overflow-wrap: anywhere;
    }
    @media (max-width: 960px) {
        .gs-prof-shell { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 820px) {
        .gs-prof-info-grid, .gs-prof-form-grid { grid-template-columns: minmax(0, 1fr); }
        .gs-prof-info-item--full { grid-column: auto; }
    }
    @media (max-width: 560px) {
        .gs-prof-main-card { padding: 18px 14px; border-radius: 18px; }
        .gs-prof-side-body { padding: 0 14px 20px; }
        .gs-prof-info-box { padding: 11px 12px; font-size: 0.9rem; }
    }
</style>
@endpush

@section('content')
@php
    $user = $user ?? auth()->user();
    $roleLabel = $user->role ?? 'ROLE_UMUM';

    $name = trim((string) ($user->name ?? 'Anggota GenRe'));
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($name ?: 'A', 0, 1));

    $age = null;
    if (!empty($user->birth_date)) {
        try {
            $age = \Illuminate\Support\Carbon::parse($user->birth_date)->age;
        } catch (\Throwable $e) {
            $age = null;
        }
    }

    $category = match (true) {
        $age === null => 'Anggota PIK-R',
        $age <= 14 => 'Remaja Awal',
        $age <= 17 => 'Remaja Tengah',
        $age <= 24 => 'Remaja Akhir',
        default => 'Dewasa Muda / Pembina',
    };

    $statusLabel = (isset($user->is_active) && ! $user->is_active) ? 'Nonaktif' : 'Aktif';
    $domicile = trim((string) ($user->address ?? '')) ?: 'Belum diatur';
@endphp

<div class="gs-container gs-prof-wrap">
    @if (session('status'))
        <div class="gs-flash gs-flash--ok" style="margin-bottom:16px;">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="gs-flash gs-flash--err" style="margin-bottom:16px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="gs-prof-shell">
        {{-- KARTU PROFIL KIRI --}}
        <aside class="gs-card gs-prof-side">
            <div class="gs-prof-banner"></div>
            <div class="gs-prof-avatar-wrap">
                <div class="gs-prof-avatar">{{ $initial }}</div>
                @if ($statusLabel === 'Aktif')
                    <span class="gs-prof-online" title="Akun Aktif"></span>
                @endif
            </div>

            <div class="gs-prof-side-body">
                <h1 class="gs-prof-side-name">{{ $user->username ?? $name }}</h1>
                <span class="gs-badge">{{ $category }}</span>

                <div class="gs-prof-side-meta">
                    <div>
                        <div class="gs-prof-mini-val">{{ $age !== null ? $age : '-' }}</div>
                        <div class="gs-prof-mini-lbl">Tahun</div>
                    </div>
                    <div class="gs-prof-divider" aria-hidden="true"></div>
                    <div>
                        <div class="gs-prof-mini-val {{ $statusLabel === 'Aktif' ? 'gs-prof-mini-val--ok' : '' }}">
                            {{ $statusLabel }}
                        </div>
                        <div class="gs-prof-mini-lbl">Status</div>
                    </div>
                </div>

                <div class="gs-prof-side-actions">
                    <a href="#edit-biodata" class="gs-btn-ghost" style="width:100%; border-color:var(--blue); color:var(--blue);">
                        Edit Data
                    </a>

                    <div class="gs-prof-action-row">
                        <a href="{{ route('riwayat.index') }}" class="gs-btn-ghost" style="width:100%;">
                            Riwayat
                        </a>

                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="gs-btn-danger-soft">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- PANEL INFORMASI AKUN KANAN --}}
        <section class="gs-card gs-prof-main-card">
            <div class="gs-eyebrow">Akun Anggota Aktif</div>
            <h2 class="gs-h1" style="font-size:clamp(1.45rem, 5vw, 1.8rem); margin-bottom:4px;">Informasi Akun</h2>
            <p class="gs-lead" style="margin-bottom:0;">Kelola data identitas dan keamanan akses Anda.</p>

            <div class="gs-prof-head-meta">
                <span class="gs-prof-chip">Username: <strong>{{ $user->username ?? '-' }}</strong></span>
                <span class="gs-prof-chip">Peran: <strong>{{ $roleLabel }}</strong></span>
            </div>

            <div class="gs-prof-section-head">
                <span class="gs-squircle gs-squircle--blue" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/></svg>
                </span>
                <div>
                    <div style="font-weight:800; font-size:1.05rem; color:var(--text);">Data Pribadi</div>
                    <div style="font-size:0.86rem; color:var(--muted);">Identitas sesuai database PIK-R General.</div>
                </div>
            </div>

            <div class="gs-prof-info-grid">
                <div class="gs-prof-info-item gs-prof-info-item--full">
                    <span class="gs-prof-info-lbl">Nama Lengkap</span>
                    <div class="gs-prof-info-box">
                        <span class="gs-prof-info-ico">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="8.5" cy="12" r="2"/><path d="M14 10h4"/><path d="M14 14h3"/></svg>
                        </span>
                        <span class="gs-prof-info-val">{{ $name }}</span>
                    </div>
                </div>

                <div class="gs-prof-info-item">
                    <span class="gs-prof-info-lbl">Umur</span>
                    <div class="gs-prof-info-box">
                        <span class="gs-prof-info-ico">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4"/><path d="M8 3v4"/><path d="M3 10h18"/></svg>
                        </span>
                        <span class="gs-prof-info-val">{{ $age !== null ? $age . ' Tahun' : 'Belum diatur' }}</span>
                    </div>
                </div>

                <div class="gs-prof-info-item">
                    <span class="gs-prof-info-lbl">Kategori</span>
                    <div class="gs-prof-info-box">
                        <span class="gs-prof-info-ico">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        </span>
                        <span class="gs-prof-info-val">{{ $category }}</span>
                    </div>
                </div>

                <div class="gs-prof-info-item">
                    <span class="gs-prof-info-lbl">WhatsApp</span>
                    <div class="gs-prof-info-box">
                        <span class="gs-prof-info-ico">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.81.37 1.6.73 2.34a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.74-1.25a2 2 0 0 1 2.11-.45c.74.36 1.53.61 2.34.73A2 2 0 0 1 22 16.92z"/></svg>
                        </span>
                        <span class="gs-prof-info-val">{{ $user->whatsapp ?: 'Belum diatur' }}</span>
                    </div>
                </div>

                <div class="gs-prof-info-item">
                    <span class="gs-prof-info-lbl">Email</span>
                    <div class="gs-prof-info-box">
                        <span class="gs-prof-info-ico">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </span>
                        <span class="gs-prof-info-val">{{ $user->email ?: 'Opsional (belum diisi)' }}</span>
                    </div>
                </div>

                <div class="gs-prof-info-item gs-prof-info-item--full">
                    <span class="gs-prof-info-lbl">Domisili</span>
                    <div class="gs-prof-info-box gs-prof-info-box--tall">
                        <span class="gs-prof-info-ico" style="margin-top:2px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </span>
                        <span class="gs-prof-info-val">{{ $domicile }}</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- FORM EDIT BIODATA --}}
    <section class="gs-card gs-prof-main-card" id="edit-biodata">
        <div class="gs-eyebrow">Pengaturan Akun</div>
        <h2 class="gs-h1" style="font-size:1.5rem;">Perbarui Biodata</h2>
        <p class="gs-lead">Email bersifat opsional (nullable). Username dikunci untuk menjaga identitas akun.</p>

        <form method="POST" action="{{ route('profil.update') }}" class="gs-prof-form" novalidate>
            @csrf
            @method('PUT')

            <div class="gs-prof-form-grid">
                <label class="gs-prof-field">
                    Nama Lengkap
                    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="gs-input" required>
                    @error('name') <span class="gs-prof-error">{{ $message }}</span> @enderror
                </label>

                <label class="gs-prof-field">
                    Username (Terkunci)
                    <input type="text" value="{{ $user->username ?? '' }}" class="gs-input" disabled readonly>
                </label>
            </div>

            <div class="gs-prof-form-grid">
                <label class="gs-prof-field">
                    Nomor WhatsApp
                    <input type="tel" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp ?? '') }}" class="gs-input" required>
                    @error('whatsapp') <span class="gs-prof-error">{{ $message }}</span> @enderror
                </label>

                <label class="gs-prof-field">
                    Email (opsional)
                    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="gs-input">
                    @error('email') <span class="gs-prof-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="gs-prof-form-grid">
                <label class="gs-prof-field">
                    Tanggal Lahir
                    <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date ?? '') }}" class="gs-input">
                    @error('birth_date') <span class="gs-prof-error">{{ $message }}</span> @enderror
                </label>

                <label class="gs-prof-field">
                    Domisili / Alamat
                    <input type="text" name="address" value="{{ old('address', $user->address ?? '') }}" class="gs-input">
                    @error('address') <span class="gs-prof-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <div style="display:flex; justify-content:flex-end; margin-top:4px;">
                <button type="submit" class="gs-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection