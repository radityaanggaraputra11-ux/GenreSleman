@extends('layouts.portal')

@section('title', 'Layanan — Forum GenRe Sleman')

@section('content')
<div class="gs-container">
    <div class="gs-page-head">
        <div>
            <div class="gs-eyebrow">Teman Cerita &amp; Literasi</div>
            <h1 class="gs-h1">Layanan Konseling &amp; Modul</h1>
            <p class="gs-lead">Ruang konsultasi sebaya yang aman dan rahasia (online maupun tatap muka), serta akses modul edukasi GenRe.</p>
        </div>
        <span class="gs-badge">Rahasia &amp; Terarah</span>
    </div>

    <div class="gs-grid-2" style="align-items:start;">
        <div class="gs-card" style="padding:26px;">
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
                <span class="gs-squircle gs-squircle--teal" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </span>
                <div>
                    <h2 style="margin:0; font-size:1.2rem; font-weight:800;">Ajukan Konseling Sebaya</h2>
                    <p style="margin:0; font-size:0.86rem; color:var(--muted);">Pilih mode sesi sesuai kenyamananmu.</p>
                </div>
            </div>

            @auth
                @if (\Illuminate\Support\Facades\Route::has('layanan.counseling.store'))
                    <form method="POST" action="{{ route('layanan.counseling.store') }}" style="display:grid; gap:14px;">
                        @csrf
                        <label style="display:grid; gap:6px; font-size:0.88rem; font-weight:700;">
                            Mode Konseling
                            <select name="mode" class="gs-select" required>
                                <option value="online">Online (Chat / Video)</option>
                                <option value="offline">Offline (Tatap Muka)</option>
                            </select>
                        </label>
                        <label style="display:grid; gap:6px; font-size:0.88rem; font-weight:700;">
                            Topik / Keluhan Singkat
                            <input type="text" name="topic" class="gs-input" required placeholder="Contoh: Relasi pertemanan, rencana studi, PUP">
                        </label>
                        <label style="display:grid; gap:6px; font-size:0.88rem; font-weight:700;">
                            Catatan Tambahan
                            <textarea name="notes" rows="4" class="gs-textarea" placeholder="Ceritakan konteks yang ingin didiskusikan..."></textarea>
                        </label>
                        <button type="submit" class="gs-btn-primary">Kirim Pengajuan Konseling &rarr;</button>
                    </form>
                @else
                    <div class="gs-flash gs-flash--ok">Formulir konseling siap dihubungkan ke <code>layanan.counseling.store</code>.</div>
                @endif
            @else
                <div style="padding:18px; border-radius:16px; background:var(--surface-tint); border:1px solid var(--border);">
                    <p style="margin:0 0 12px; font-size:0.92rem; color:var(--muted);">
                        Silakan masuk terlebih dahulu agar identitas dan riwayat pengajuan konselingmu tercatat aman.
                    </p>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="{{ route('login') }}" class="gs-btn-primary">Masuk Akun</a>
                        <a href="{{ route('register') }}" class="gs-btn-ghost">Daftar Baru</a>
                    </div>
                </div>
            @endauth
        </div>

        <div style="display:grid; gap:16px;">
            <div class="gs-card gs-card--interactive" style="padding:22px;">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px;">
                    <span class="gs-squircle gs-squircle--blue" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    </span>
                    <h3 style="margin:0; font-size:1.08rem; font-weight:800;">Perpustakaan &amp; Modul PIK-R</h3>
                </div>
                <p class="gs-lead" style="font-size:0.9rem; margin-bottom:14px;">
                    Panduan pendewasaan usia perkawinan, kesehatan reproduksi, dan materi fasilitator sebaya.
                </p>
                @if (\Illuminate\Support\Facades\Route::has('library.index'))
                    <a href="{{ route('library.index') }}" class="gs-btn-ghost">Buka Library &rarr;</a>
                @endif
            </div>

            <div class="gs-card" style="padding:22px;">
                <h3 style="margin:0 0 8px; font-size:1.05rem; font-weight:800;">Alur Pendampingan</h3>
                <ol style="margin:0; padding-left:18px; color:var(--muted); font-size:0.9rem; line-height:1.7;">
                    <li>Pilih mode <strong>Online</strong> atau <strong>Offline</strong>.</li>
                    <li>Moderator/admin meninjau dan menjadwalkan sesi.</li>
                    <li>Sesi berjalan dengan pendamping sebaya terlatih.</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection