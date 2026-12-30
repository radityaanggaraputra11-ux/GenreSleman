@extends('layouts.portal')

@section('title', 'Masuk — Forum GenRe Sleman')

@section('content')
<div class="gs-container" style="min-height:70vh; display:grid; place-items:center;">
    <div class="gs-card" style="width:100%; max-width:430px; padding:32px;">
        <div class="gs-eyebrow">Autentikasi Portal</div>
        <h1 style="margin:0 0 6px; font-size:1.65rem; font-weight:800;">Masuk ke Akun</h1>
        <p style="margin:0 0 22px; font-size:0.92rem; color:var(--muted);">Gunakan username dan password yang sudah terdaftar.</p>

        @if ($errors->any())
            <div class="gs-flash gs-flash--err" style="margin-bottom:16px;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" style="display:grid; gap:14px;">
            @csrf
            <label style="display:grid; gap:6px; font-size:0.88rem; font-weight:700;">
                Username
                <input type="text" name="username" value="{{ old('username') }}" required autofocus class="gs-input" placeholder="username_kamu">
            </label>

            <label style="display:grid; gap:6px; font-size:0.88rem; font-weight:700;">
                Password
                <input type="password" name="password" required class="gs-input" placeholder="••••••••">
            </label>

            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; font-size:0.86rem;">
                <label style="display:inline-flex; align-items:center; gap:8px; color:var(--muted); cursor:pointer;">
                    <input type="checkbox" name="remember" value="1"> Ingat saya
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color:var(--blue); font-weight:700;">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="gs-btn-primary" style="width:100%; margin-top:4px;">Masuk</button>
        </form>

        <div style="margin-top:20px; padding-top:16px; border-top:1px solid var(--border); text-align:center; font-size:0.9rem; color:var(--muted);">
            Belum punya akun? <a href="{{ route('register') }}" style="color:var(--blue); font-weight:700;">Daftar sekarang</a>
        </div>
    </div>
</div>
@endsection