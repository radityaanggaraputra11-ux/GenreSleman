@php
    $schema = \Illuminate\Support\Facades\Schema::class;
    $db = \Illuminate\Support\Facades\DB::class;

    $hasUsers = $schema::hasTable('users');
    $userCols = $hasUsers ? $schema::getColumnListing('users') : [];

    $search = trim((string) request('q', ''));
    $roleFilter = trim((string) request('role', ''));
    $statusFilter = request('status', '');
    $editId = (int) request('edit', 0);

    if ($hasUsers) {
        $query = $db::table('users');

        if ($search !== '') {
            $query->where(function ($q) use ($userCols, $search) {
                $first = true;
                foreach (['name', 'username', 'email', 'whatsapp'] as $col) {
                    if (in_array($col, $userCols, true)) {
                        if ($first) {
                            $q->where($col, 'like', '%' . $search . '%');
                            $first = false;
                        } else {
                            $q->orWhere($col, 'like', '%' . $search . '%');
                        }
                    }
                }
            });
        }

        if ($roleFilter !== '' && in_array('role', $userCols, true)) {
            $query->where('role', $roleFilter);
        }

        if ($statusFilter !== '' && in_array($statusFilter, ['0', '1'], true) && in_array('is_active', $userCols, true)) {
            $query->where('is_active', (int) $statusFilter);
        }

        $users = $query->orderByDesc('id')->paginate(15)->withQueryString();
        $editingUser = $editId > 0 ? $db::table('users')->where('id', $editId)->first() : null;

        $totalUsers = $db::table('users')->count();
        $adminCount = in_array('role', $userCols, true)
            ? $db::table('users')->where('role', 'ROLE_ADMIN')->count()
            : 0;
        $activeCount = in_array('is_active', $userCols, true)
            ? $db::table('users')->where('is_active', 1)->count()
            : 0;
    } else {
        $users = collect();
        $editingUser = null;
        $totalUsers = 0;
        $adminCount = 0;
        $activeCount = 0;
    }

    $layoutName = view()->exists('admin.layouts.app')
        ? 'admin.layouts.app'
        : (view()->exists('layouts.admin') ? 'layouts.admin' : null);

    $roleOptions = ['ROLE_ADMIN', 'ROLE_USER'];
    $storeUrl = \Illuminate\Support\Facades\Route::has('admin.users.store') ? route('admin.users.store') : '#';
    $updateTemplate = \Illuminate\Support\Facades\Route::has('admin.users.update')
        ? route('admin.users.update', ['id' => '__ID__'])
        : '#';
    $toggleTemplate = \Illuminate\Support\Facades\Route::has('admin.users.toggle')
        ? route('admin.users.toggle', ['id' => '__ID__'])
        : '#';
    $destroyTemplate = \Illuminate\Support\Facades\Route::has('admin.users.destroy')
        ? route('admin.users.destroy', ['id' => '__ID__'])
        : '#';
    $baseIndexUrl = \Illuminate\Support\Facades\Route::has('admin.users.index')
        ? route('admin.users.index')
        : url()->current();

    $isEditMode = (bool) $editingUser;
    $currentAuthId = (int) auth()->id();
    $editIsSelf = $isEditMode && ($currentAuthId === (int) $editingUser->id);
@endphp

@if ($layoutName)
    @extends($layoutName)
    @section('title', 'Manajemen Pengguna — GenRe Admin')
    @section('content')
@else
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Pengguna — GenRe Admin</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #f1f5f9; color: #0f172a; }
        .wrap { max-width: 1220px; margin: 28px auto; padding: 0 18px; }
    </style>
</head>
<body>
<div class="wrap">
@endif

<style>
    .gs-adm-head { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; }
    .gs-adm-stats { display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:12px; margin-bottom:18px; }
    .gs-adm-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:16px 18px; margin-bottom:14px; }
    .gs-adm-card-edit { border-color:#93c5fd; background:#eff6ff; }
    .gs-adm-filter { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:14px; }
    .gs-adm-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(190px, 1fr)); gap:10px; }
    .gs-adm-input, .gs-adm-select { border:1px solid #cbd5e1; border-radius:10px; padding:9px 12px; font-size:0.88rem; background:#fff; width:100%; box-sizing:border-box; }
    .gs-adm-btn { border:0; border-radius:10px; padding:8px 13px; font-weight:600; cursor:pointer; background:#1d4ed8; color:#fff; text-decoration:none; display:inline-flex; align-items:center; gap:6px; font-size:0.84rem; }
    .gs-adm-btn-muted { background:#475569; }
    .gs-adm-btn-warn { background:#d97706; }
    .gs-adm-btn-danger { background:#dc2626; }
    .gs-adm-panel-bar { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; margin-bottom:12px; }
    .gs-adm-panel-actions { display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin-top:12px; padding-top:12px; border-top:1px solid #e2e8f0; }
    .gs-adm-table-wrap { background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow-x:auto; }
    table.gs-adm-table { width:100%; border-collapse:collapse; font-size:0.86rem; }
    table.gs-adm-table th, table.gs-adm-table td { padding:11px 13px; border-bottom:1px solid #e2e8f0; text-align:left; vertical-align:middle; }
    table.gs-adm-table th { background:#f8fafc; font-weight:700; color:#334155; white-space:nowrap; }
    table.gs-adm-table tbody tr.gs-user-row { cursor:pointer; transition:background 0.12s ease; }
    table.gs-adm-table tbody tr.gs-user-row:hover { background:#f8fafc; }
    table.gs-adm-table tbody tr.gs-user-row.is-selected { background:#dbeafe; }
    .gs-pill { display:inline-block; padding:3px 9px; border-radius:999px; font-size:0.75rem; font-weight:700; background:#dbeafe; color:#1d4ed8; }
    .gs-pill-ok { background:#dcfce7; color:#166534; }
    .gs-pill-off { background:#fee2e2; color:#991b1b; }
</style>

<div class="gs-adm-head">
    <div>
        <h1 style="margin:0; font-size:1.35rem; font-weight:800;">Manajemen Pengguna</h1>
        <p style="margin:4px 0 0; color:#64748b; font-size:0.88rem;">Klik baris pengguna di tabel untuk memuatnya ke panel atas.</p>
    </div>
    @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
        <a href="{{ route('admin.dashboard') }}" class="gs-adm-btn gs-adm-btn-muted">&larr; Dashboard</a>
    @endif
</div>

@if (session('success'))
    <div class="gs-adm-card" style="border-color:#86efac; background:#f0fdf4; color:#166534;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="gs-adm-card" style="border-color:#fca5a5; background:#fef2f2; color:#991b1b;">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="gs-adm-card" style="border-color:#fca5a5; background:#fef2f2; color:#991b1b;">
        <ul style="margin:0; padding-left:18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="gs-adm-stats">
    <div class="gs-adm-card" style="margin-bottom:0;">
        <div style="color:#64748b; font-size:0.8rem;">Total Pengguna</div>
        <div style="font-size:1.5rem; font-weight:800; margin-top:4px;">{{ $totalUsers }}</div>
    </div>
    <div class="gs-adm-card" style="margin-bottom:0;">
        <div style="color:#64748b; font-size:0.8rem;">Role Admin</div>
        <div style="font-size:1.5rem; font-weight:800; margin-top:4px;">{{ $adminCount }}</div>
    </div>
    <div class="gs-adm-card" style="margin-bottom:0;">
        <div style="color:#64748b; font-size:0.8rem;">Akun Aktif</div>
        <div style="font-size:1.5rem; font-weight:800; margin-top:4px;">{{ $activeCount }}</div>
    </div>
</div>

{{-- Panel Atas: Create, Edit, Toggle Status, Hapus, Batal --}}
<div id="user-form-panel" class="gs-adm-card {{ $isEditMode ? 'gs-adm-card-edit' : '' }}">
    <div class="gs-adm-panel-bar">
        <div id="user-form-title" style="font-weight:700;">
            @if ($isEditMode)
                Edit Pengguna #{{ $editingUser->id }} ({{ $editingUser->username ?? $editingUser->name }})
            @else
                Tambah Pengguna Baru
            @endif
        </div>
        <button type="button" id="user-cancel-btn" class="gs-adm-btn gs-adm-btn-muted">Batal</button>
    </div>

    <form
        id="user-crud-form"
        method="POST"
        action="{{ $isEditMode ? route('admin.users.update', $editingUser->id) : $storeUrl }}"
        class="gs-adm-grid"
    >
        @csrf
        <input type="hidden" name="_method" id="user-form-method" value="{{ $isEditMode ? 'PUT' : 'POST' }}">

        <input
            type="text"
            name="name"
            id="user-name"
            value="{{ old('name', $isEditMode ? ($editingUser->name ?? '') : '') }}"
            placeholder="Nama lengkap *"
            required
            class="gs-adm-input"
        >
        <input
            type="text"
            name="username"
            id="user-username"
            value="{{ old('username', $isEditMode ? ($editingUser->username ?? '') : '') }}"
            placeholder="Username *"
            required
            class="gs-adm-input"
        >
        <input
            type="email"
            name="email"
            id="user-email"
            value="{{ old('email', $isEditMode ? ($editingUser->email ?? '') : '') }}"
            placeholder="Email (opsional)"
            class="gs-adm-input"
        >
        <input
            type="text"
            name="whatsapp"
            id="user-whatsapp"
            value="{{ old('whatsapp', $isEditMode ? ($editingUser->whatsapp ?? '') : '') }}"
            placeholder="WhatsApp (opsional)"
            class="gs-adm-input"
        >
        <input
            type="password"
            name="password"
            id="user-password"
            placeholder="{{ $isEditMode ? 'Password baru (kosongkan jika tidak diubah)' : 'Password (min 6) *' }}"
            {{ $isEditMode ? '' : 'required' }}
            class="gs-adm-input"
        >
        <select name="role" id="user-role" class="gs-adm-select" required>
            @php $selectedRole = old('role', $isEditMode ? ($editingUser->role ?? 'ROLE_USER') : 'ROLE_USER'); @endphp
            @foreach ($roleOptions as $opt)
                <option value="{{ $opt }}" @selected($selectedRole === $opt)>{{ $opt }}</option>
            @endforeach
        </select>

        @php
            $checkedActive = $isEditMode
                ? ((int) old('is_active', $editingUser->is_active ?? 1) === 1)
                : (old('is_active', '1') == '1');
        @endphp
        <label style="display:flex; align-items:center; gap:6px; font-size:0.86rem; padding:4px 2px;">
            <input type="hidden" name="is_active" id="user-active-hidden" value="0">
            <input
                type="checkbox"
                name="is_active"
                id="user-active"
                value="1"
                @checked($checkedActive)
                @disabled($editIsSelf)
            >
            Aktifkan akun
        </label>

        <div style="display:flex; align-items:center; gap:8px;">
            <button type="submit" id="user-submit-btn" class="gs-adm-btn">
                {{ $isEditMode ? 'Simpan Perubahan' : '+ Simpan Pengguna' }}
            </button>
        </div>
    </form>

    <div id="user-panel-secondary-actions" class="gs-adm-panel-actions" style="{{ $isEditMode ? '' : 'display:none;' }}">
        @if (\Illuminate\Support\Facades\Route::has('admin.users.toggle') && in_array('is_active', $userCols, true))
            <form
                id="user-toggle-form"
                method="POST"
                action="{{ $isEditMode ? route('admin.users.toggle', $editingUser->id) : '#' }}"
                style="margin:0;"
            >
                @csrf
                @method('PATCH')
                <button
                    type="submit"
                    id="user-toggle-btn"
                    class="gs-adm-btn gs-adm-btn-warn"
                    @disabled($editIsSelf)
                >
                    {{ ($isEditMode && empty($editingUser->is_active)) ? 'Aktifkan Akun' : 'Nonaktifkan Akun' }}
                </button>
            </form>
        @endif

        @if (\Illuminate\Support\Facades\Route::has('admin.users.destroy'))
            <form
                id="user-delete-form"
                method="POST"
                action="{{ $isEditMode ? route('admin.users.destroy', $editingUser->id) : '#' }}"
                style="margin:0;"
                onsubmit="return confirm('Hapus pengguna yang sedang dipilih?');"
            >
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    id="user-delete-btn"
                    class="gs-adm-btn gs-adm-btn-danger"
                    @disabled($editIsSelf)
                >
                    Hapus Pengguna
                </button>
            </form>
        @endif
    </div>
</div>

<form method="GET" class="gs-adm-filter">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, username, email, atau WA..." class="gs-adm-input" style="max-width:300px;">
    @if (in_array('role', $userCols, true))
        <select name="role" class="gs-adm-select" style="width:auto;">
            <option value="">Semua Role</option>
            @foreach ($roleOptions as $opt)
                <option value="{{ $opt }}" @selected($roleFilter === $opt)>{{ $opt }}</option>
            @endforeach
        </select>
    @endif
    @if (in_array('is_active', $userCols, true))
        <select name="status" class="gs-adm-select" style="width:auto;">
            <option value="">Semua Status</option>
            <option value="1" @selected($statusFilter === '1')>Aktif</option>
            <option value="0" @selected($statusFilter === '0')>Nonaktif</option>
        </select>
    @endif
    <button type="submit" class="gs-adm-btn">Filter</button>
    @if ($search !== '' || $roleFilter !== '' || $statusFilter !== '')
        <a href="{{ url()->current() }}" class="gs-adm-btn gs-adm-btn-muted">Reset</a>
    @endif
</form>

<div class="gs-adm-table-wrap">
    <table class="gs-adm-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                @if (in_array('username', $userCols, true)) <th>Username</th> @endif
                @if (in_array('email', $userCols, true)) <th>Email</th> @endif
                @if (in_array('whatsapp', $userCols, true)) <th>WhatsApp</th> @endif
                @if (in_array('role', $userCols, true)) <th>Role</th> @endif
                @if (in_array('is_active', $userCols, true)) <th>Status</th> @endif
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                @php
                    $isSelf = $currentAuthId === (int) $u->id;
                    $isSelected = $isEditMode && ((int) $editingUser->id === (int) $u->id);
                @endphp
                <tr
                    class="gs-user-row {{ $isSelected ? 'is-selected' : '' }}"
                    data-id="{{ $u->id }}"
                    data-name="{{ $u->name ?? '' }}"
                    data-username="{{ $u->username ?? '' }}"
                    data-email="{{ $u->email ?? '' }}"
                    data-whatsapp="{{ $u->whatsapp ?? '' }}"
                    data-role="{{ $u->role ?? 'ROLE_USER' }}"
                    data-active="{{ !empty($u->is_active) ? '1' : '0' }}"
                    data-self="{{ $isSelf ? '1' : '0' }}"
                >
                    <td>#{{ $u->id }}</td>
                    <td><strong>{{ $u->name ?? '-' }}</strong></td>
                    @if (in_array('username', $userCols, true)) <td>{{ $u->username ?? '-' }}</td> @endif
                    @if (in_array('email', $userCols, true)) <td>{{ $u->email ?? '-' }}</td> @endif
                    @if (in_array('whatsapp', $userCols, true)) <td>{{ $u->whatsapp ?? '-' }}</td> @endif
                    @if (in_array('role', $userCols, true))
                        <td><span class="gs-pill">{{ $u->role ?? 'ROLE_USER' }}</span></td>
                    @endif
                    @if (in_array('is_active', $userCols, true))
                        <td>
                            @if (!empty($u->is_active))
                                <span class="gs-pill gs-pill-ok">Aktif</span>
                            @else
                                <span class="gs-pill gs-pill-off">Nonaktif</span>
                            @endif
                        </td>
                    @endif
                    <td>{{ !empty($u->created_at) ? \Illuminate\Support\Carbon::parse($u->created_at)->format('d M Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; color:#64748b; padding:24px;">
                        {{ $hasUsers ? 'Tidak ada data pengguna yang cocok.' : 'Tabel users belum tersedia.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if (is_object($users) && method_exists($users, 'links'))
    <div style="margin-top:14px;">
        {{ $users->links() }}
    </div>
@endif

<script>
(function () {
    const panel = document.getElementById('user-form-panel');
    const titleEl = document.getElementById('user-form-title');
    const form = document.getElementById('user-crud-form');
    const methodInput = document.getElementById('user-form-method');
    const nameInput = document.getElementById('user-name');
    const usernameInput = document.getElementById('user-username');
    const emailInput = document.getElementById('user-email');
    const waInput = document.getElementById('user-whatsapp');
    const passwordInput = document.getElementById('user-password');
    const roleSelect = document.getElementById('user-role');
    const activeCheckbox = document.getElementById('user-active');
    const activeHidden = document.getElementById('user-active-hidden');
    const submitBtn = document.getElementById('user-submit-btn');
    const cancelBtn = document.getElementById('user-cancel-btn');
    const secondaryActions = document.getElementById('user-panel-secondary-actions');
    const toggleForm = document.getElementById('user-toggle-form');
    const toggleBtn = document.getElementById('user-toggle-btn');
    const deleteForm = document.getElementById('user-delete-form');
    const deleteBtn = document.getElementById('user-delete-btn');

    const storeUrl = @json($storeUrl);
    const updateTemplate = @json($updateTemplate);
    const toggleTemplate = @json($toggleTemplate);
    const destroyTemplate = @json($destroyTemplate);
    const baseIndexUrl = @json($baseIndexUrl);
    const initialEditMode = @json($isEditMode);

    function syncActiveHidden() {
        if (!activeCheckbox || !activeHidden) return;
        activeHidden.disabled = activeCheckbox.checked && !activeCheckbox.disabled;
        activeHidden.value = activeCheckbox.checked ? '1' : '0';
    }

    function clearRowSelection() {
        document.querySelectorAll('.gs-user-row').forEach((row) => row.classList.remove('is-selected'));
    }

    function enterCreateMode(clearQuery) {
        clearRowSelection();
        panel.classList.remove('gs-adm-card-edit');
        titleEl.textContent = 'Tambah Pengguna Baru';
        form.action = storeUrl;
        methodInput.value = 'POST';

        nameInput.value = '';
        usernameInput.value = '';
        emailInput.value = '';
        waInput.value = '';
        passwordInput.value = '';
        passwordInput.required = true;
        passwordInput.placeholder = 'Password (min 6) *';
        roleSelect.value = 'ROLE_USER';

        activeCheckbox.disabled = false;
        activeCheckbox.checked = true;
        syncActiveHidden();

        submitBtn.textContent = '+ Simpan Pengguna';
        if (secondaryActions) secondaryActions.style.display = 'none';

        if (clearQuery && window.location.search.includes('edit=')) {
            const url = new URL(window.location.href);
            url.searchParams.delete('edit');
            window.history.replaceState({}, '', url.toString() || baseIndexUrl);
        }
    }

    document.querySelectorAll('.gs-user-row').forEach((row) => {
        row.addEventListener('click', () => {
            clearRowSelection();
            row.classList.add('is-selected');

            const id = row.dataset.id;
            const isSelf = row.dataset.self === '1';
            const isActive = row.dataset.active === '1';

            panel.classList.add('gs-adm-card-edit');
            titleEl.textContent = `Edit Pengguna #${id} (${row.dataset.username || row.dataset.name})`;
            form.action = updateTemplate.replace('__ID__', id);
            methodInput.value = 'PUT';

            nameInput.value = row.dataset.name || '';
            usernameInput.value = row.dataset.username || '';
            emailInput.value = row.dataset.email || '';
            waInput.value = row.dataset.whatsapp || '';
            passwordInput.value = '';
            passwordInput.required = false;
            passwordInput.placeholder = 'Password baru (kosongkan jika tidak diubah)';
            roleSelect.value = row.dataset.role || 'ROLE_USER';

            activeCheckbox.disabled = isSelf;
            activeCheckbox.checked = isActive;
            syncActiveHidden();

            submitBtn.textContent = 'Simpan Perubahan';

            if (secondaryActions) {
                secondaryActions.style.display = 'flex';
                if (toggleForm && toggleBtn) {
                    toggleForm.action = toggleTemplate.replace('__ID__', id);
                    toggleBtn.disabled = isSelf;
                    toggleBtn.textContent = isActive ? 'Nonaktifkan Akun' : 'Aktifkan Akun';
                }
                if (deleteForm && deleteBtn) {
                    deleteForm.action = destroyTemplate.replace('__ID__', id);
                    deleteBtn.disabled = isSelf;
                }
            }

            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    if (activeCheckbox) {
        activeCheckbox.addEventListener('change', syncActiveHidden);
        syncActiveHidden();
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => {
            if (initialEditMode && window.location.search.includes('edit=')) {
                const url = new URL(window.location.href);
                url.searchParams.delete('edit');
                window.location.replace(url.toString() || baseIndexUrl);
                return;
            }
            enterCreateMode(true);
        });
    }
})();
</script>

@if ($layoutName)
    @endsection
@else
</div>
</body>
</html>
@endif