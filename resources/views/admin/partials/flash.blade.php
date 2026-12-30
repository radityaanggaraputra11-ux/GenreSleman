@if (session('success'))
    <div class="gs-card" style="padding:12px 16px; margin-bottom:14px; border-color:#93c5fd; background:#eff6ff; color:#0c3b7a; font-weight:700; font-size:0.88rem;">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="gs-card" style="padding:12px 16px; margin-bottom:14px; border-color:#fca5a5; background:#fef2f2; color:#991b1b; font-weight:700; font-size:0.88rem;">
        {{ session('error') }}
    </div>
@endif
@if ($errors->any())
    <div class="gs-card" style="padding:12px 16px; margin-bottom:14px; border-color:#fca5a5; background:#fef2f2; color:#991b1b; font-size:0.86rem;">
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
