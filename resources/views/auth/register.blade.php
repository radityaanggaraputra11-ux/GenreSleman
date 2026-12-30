@extends('layouts.portal')

@section('title', 'Buat Akun Baru — Forum GenRe Sleman')

@push('styles')
<style>
    .gs-auth-wrap {
        max-width: 540px;
        margin: 0 auto;
    }
    .gs-auth-card {
        padding: 32px 30px;
    }
    .gs-auth-head {
        margin-bottom: 22px;
    }
    .gs-auth-form {
        display: grid;
        gap: 16px;
    }
    .gs-field {
        display: grid;
        gap: 6px;
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--text);
    }
    .gs-field-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }
    .gs-field-error {
        font-size: 0.81rem;
        color: #b91c1c;
        font-weight: 600;
    }
    .gs-auth-foot {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--border-soft);
        text-align: center;
        font-size: 0.9rem;
        color: var(--muted);
    }
    .gs-auth-foot a {
        color: var(--blue);
        font-weight: 700;
    }
    @media (max-width: 560px) {
        .gs-auth-card { padding: 22px 18px; }
        .gs-field-row { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="gs-container gs-auth-wrap">
    <div class="gs-card gs-auth-card">
        <div class="gs-auth-head">
            <div class="gs-eyebrow">Registrasi Anggota</div>
            <h1 class="gs-h1">Buat Akun Baru</h1>
            <p class="gs-lead">Daftar untuk mengakses modul GDrive, pendaftaran event, dan konseling.</p>
        </div>

        @if ($errors->any())
            <div class="gs-flash gs-flash--err" style="margin-bottom:18px;">
                @if ($errors->count() === 1)
                    {{ $errors->first() }}
                @else
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="gs-auth-form" novalidate>
            @csrf

            <label class="gs-field">
                Nama Lengkap
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="gs-input"
                    required
                    autocomplete="name"
                    placeholder="Contoh: Raditya Anggara Putra"
                >
                @error('name')
                    <span class="gs-field-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="gs-field">
                Username
                <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    class="gs-input"
                    required
                    autocomplete="username"
                    placeholder="Contoh: raditya_sleman"
                >
                @error('username')
                    <span class="gs-field-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="gs-field">
                Nomor WhatsApp
                <input
                    type="tel"
                    name="whatsapp"
                    value="{{ old('whatsapp') }}"
                    class="gs-input"
                    required
                    autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                >
                @error('whatsapp')
                    <span class="gs-field-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="gs-field">
                Tanggal Lahir
                <input
                    type="date"
                    name="birth_date"
                    value="{{ old('birth_date') }}"
                    class="gs-input"
                    required
                    autocomplete="bday"
                >
                @error('birth_date')
                    <span class="gs-field-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="gs-field">
                Alamat
                <textarea
                    name="address"
                    rows="3"
                    class="gs-textarea"
                    required
                    autocomplete="street-address"
                    placeholder="Contoh: Jl. Magelang Km 5, Sleman, DI Yogyakarta"
                >{{ old('address') }}</textarea>
                @error('address')
                    <span class="gs-field-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="gs-field">
                Email (opsional)
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="gs-input"
                    autocomplete="email"
                    placeholder="nama@email.com"
                >
                @error('email')
                    <span class="gs-field-error">{{ $message }}</span>
                @enderror
            </label>

            <div class="gs-field-row">
                <label class="gs-field">
                    Password
                    <input
                        type="password"
                        name="password"
                        class="gs-input"
                        required
                        autocomplete="new-password"
                        placeholder="Min. 8 karakter"
                    >
                    @error('password')
                        <span class="gs-field-error">{{ $message }}</span>
                    @enderror
                </label>

                <label class="gs-field">
                    Konfirmasi
                    <input
                        type="password"
                        name="password_confirmation"
                        class="gs-input"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi"
                    >
                </label>
            </div>

            <button type="submit" class="gs-btn-primary" style="width:100%; margin-top:4px;">
                Daftar Akun
            </button>
        </form>

        <div class="gs-auth-foot">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection