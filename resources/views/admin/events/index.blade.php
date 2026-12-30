@php
    $db = \Illuminate\Support\Facades\DB::class;
    $schema = \Illuminate\Support\Facades\Schema::class;
    $str = \Illuminate\Support\Str::class;

    $search = trim((string) request('q', ''));
    $statusFilter = trim((string) request('status', ''));
    $editId = (int) request('edit', 0);

    $queryError = null;
    $tableRows = collect();
    $editingEvent = null;
    $totalEvents = 0;
    $activeEvents = 0;

    $pickUrl = function ($row): string {
        foreach (['external_registration_url', 'registration_url', 'register_url', 'external_url', 'registration_link'] as $col) {
            if (!empty($row->{$col})) {
                return (string) $row->{$col};
            }
        }
        return '';
    };

    $pickPhotoSrc = function ($row) use ($str): ?string {
        $raw = $row->photo_path ?? ($row->image_path ?? null);
        if (!$raw) {
            return null;
        }
        $raw = (string) $raw;
        if ($str::startsWith($raw, ['http://', 'https://'])) {
            return $raw;
        }
        $norm = ltrim($raw, '/');
        if ($str::startsWith($norm, 'storage/')) {
            return asset($norm);
        }
        return asset('storage/' . $norm);
    };

    $formatDateInput = function (?string $raw): string {
        if (!$raw) {
            return '';
        }
        try {
            return \Illuminate\Support\Carbon::parse($raw)->format('Y-m-d');
        } catch (\Throwable $e) {
            return substr($raw, 0, 10);
        }
    };

    $formatDateLabel = function (?string $raw): string {
        if (!$raw) {
            return '-';
        }
        try {
            return \Illuminate\Support\Carbon::parse($raw)->format('d M Y');
        } catch (\Throwable $e) {
            return substr($raw, 0, 10);
        }
    };

    try {
        $allRows = collect($db::select('SELECT * FROM events ORDER BY id DESC LIMIT 100'));
        $totalEvents = $allRows->count();
        $activeEvents = $allRows->where('status', 'Aktif')->count();

        $tableRows = $allRows;
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $tableRows = $tableRows->filter(function ($row) use ($needle) {
                $hay = mb_strtolower(
                    ($row->title ?? '') . ' ' .
                    ($row->location ?? '') . ' ' .
                    ($row->description ?? '') . ' ' .
                    ($row->summary ?? '')
                );
                return str_contains($hay, $needle);
            });
        }
        if ($statusFilter !== '') {
            $tableRows = $tableRows->where('status', $statusFilter);
        }
        $tableRows = $tableRows->values();

        if ($editId > 0) {
            $editingEvent = $allRows->firstWhere('id', $editId);
        }
    } catch (\Throwable $e) {
        $queryError = $e->getMessage();
    }

    $layoutName = view()->exists('admin.layouts.app')
        ? 'admin.layouts.app'
        : (view()->exists('layouts.admin') ? 'layouts.admin' : null);

    $storeUrl = \Illuminate\Support\Facades\Route::has('admin.events.store') ? route('admin.events.store') : '#';
    $updateTemplate = \Illuminate\Support\Facades\Route::has('admin.events.update')
        ? route('admin.events.update', ['id' => '__ID__'])
        : '#';
    $destroyTemplate = \Illuminate\Support\Facades\Route::has('admin.events.destroy')
        ? route('admin.events.destroy', ['id' => '__ID__'])
        : '#';
    $baseIndexUrl = \Illuminate\Support\Facades\Route::has('admin.events.index')
        ? route('admin.events.index')
        : url()->current();

    $isEditMode = (bool) $editingEvent;
    $editUrl = $isEditMode ? $pickUrl($editingEvent) : '';
    $editPhoto = $isEditMode ? $pickPhotoSrc($editingEvent) : null;
    $editDateRaw = $isEditMode ? ($editingEvent->starts_at ?? ($editingEvent->event_date ?? null)) : null;
@endphp

@if ($layoutName)
    @extends($layoutName)
    @section('title', 'Manajemen Event — GenRe Admin')
    @section('content')
@else
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Event — GenRe Admin</title>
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
    .gs-adm-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:10px; }
    .gs-adm-input, .gs-adm-select, .gs-adm-textarea { border:1px solid #cbd5e1; border-radius:10px; padding:9px 12px; font-size:0.88rem; background:#fff; width:100%; box-sizing:border-box; }
    .gs-adm-textarea { min-height:84px; resize:vertical; }
    .gs-adm-btn { border:0; border-radius:10px; padding:8px 14px; font-weight:600; cursor:pointer; background:#1d4ed8; color:#fff; text-decoration:none; display:inline-flex; align-items:center; gap:6px; font-size:0.84rem; }
    .gs-adm-btn-muted { background:#475569; }
    .gs-adm-btn-danger { background:#dc2626; }
    .gs-adm-panel-bar { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; margin-bottom:12px; }
    .gs-adm-panel-actions { display:flex; flex-wrap:wrap; align-items:center; gap:8px; margin-top:12px; padding-top:12px; border-top:1px solid #e2e8f0; }
    .gs-adm-table-wrap { background:#fff; border:1px solid #e2e8f0; border-radius:14px; overflow-x:auto; }
    table.gs-adm-table { width:100%; border-collapse:collapse; font-size:0.86rem; }
    table.gs-adm-table th, table.gs-adm-table td { padding:11px 13px; border-bottom:1px solid #e2e8f0; text-align:left; vertical-align:middle; }
    table.gs-adm-table th { background:#f8fafc; font-weight:700; color:#334155; white-space:nowrap; }
    table.gs-adm-table tbody tr.gs-event-row { cursor:pointer; }
    table.gs-adm-table tbody tr.gs-event-row:hover { background:#f8fafc; }
    table.gs-adm-table tbody tr.gs-event-row.is-selected { background:#dbeafe; }
    .gs-thumb { width:72px; height:48px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0; background:#f8fafc; display:block; }
    .gs-pill { display:inline-block; padding:3px 9px; border-radius:999px; font-size:0.75rem; font-weight:700; background:#dcfce7; color:#166534; }
</style>

<div class="gs-adm-head">
    <div>
        <h1 style="margin:0; font-size:1.35rem; font-weight:800;">Manajemen Event</h1>
        <p style="margin:4px 0 0; color:#64748b; font-size:0.88rem;">Klik baris event untuk mengedit atau menghapus di panel atas.</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('event.index') }}" target="_blank" rel="noopener" class="gs-adm-btn" style="background:#0f766e;">Lihat Publik &rarr;</a>
        @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
            <a href="{{ route('admin.dashboard') }}" class="gs-adm-btn gs-adm-btn-muted">&larr; Dashboard</a>
        @endif
    </div>
</div>

@if (!empty($queryError))
    <div class="gs-adm-card" style="border-color:#fca5a5; background:#fef2f2; color:#991b1b;">
        Query events error: {{ $queryError }}
    </div>
@endif

@if (session('success'))
    <div class="gs-adm-card" style="border-color:#86efac; background:#f0fdf4; color:#166534;">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="gs-adm-card" style="border-color:#fca5a5; background:#fef2f2; color:#991b1b;">{{ session('error') }}</div>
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
        <div style="color:#64748b; font-size:0.8rem;">Total Event</div>
        <div style="font-size:1.5rem; font-weight:800; margin-top:4px;">{{ $totalEvents }}</div>
    </div>
    <div class="gs-adm-card" style="margin-bottom:0;">
        <div style="color:#64748b; font-size:0.8rem;">Event Aktif</div>
        <div style="font-size:1.5rem; font-weight:800; margin-top:4px;">{{ $activeEvents }}</div>
    </div>
</div>

<div id="event-form-panel" class="gs-adm-card {{ $isEditMode ? 'gs-adm-card-edit' : '' }}">
    <div class="gs-adm-panel-bar">
        <div id="event-form-title" style="font-weight:700;">
            {{ $isEditMode ? 'Edit Event #' . $editingEvent->id . ' — ' . ($editingEvent->title ?? '') : 'Tambah Event Baru' }}
        </div>
        <button type="button" id="event-cancel-btn" class="gs-adm-btn gs-adm-btn-muted">Batal</button>
    </div>

    <form
        id="event-crud-form"
        method="POST"
        action="{{ $isEditMode ? route('admin.events.update', $editingEvent->id) : $storeUrl }}"
        enctype="multipart/form-data"
    >
        @csrf
        <input type="hidden" name="_method" id="event-form-method" value="{{ $isEditMode ? 'PUT' : 'POST' }}">

        <div class="gs-adm-grid">
            <input type="text" name="title" id="event-title" value="{{ old('title', $editingEvent->title ?? '') }}" placeholder="Judul event *" required class="gs-adm-input">
            <select name="status" id="event-status" class="gs-adm-select">
                @php $st = old('status', $editingEvent->status ?? 'Aktif'); @endphp
                <option value="Aktif" @selected($st === 'Aktif')>Aktif</option>
                <option value="Draft" @selected($st === 'Draft')>Draft</option>
                <option value="Selesai" @selected($st === 'Selesai')>Selesai</option>
            </select>
            <input type="text" name="location" id="event-location" value="{{ old('location', $editingEvent->location ?? '') }}" placeholder="Lokasi / Platform" class="gs-adm-input">
            <input type="date" name="event_date" id="event-date" value="{{ old('event_date', $formatDateInput($editDateRaw)) }}" class="gs-adm-input">
            <input type="url" name="registration_url" id="event-reg-url" value="{{ old('registration_url', $editUrl) }}" placeholder="Link pendaftaran (https://...) *" required class="gs-adm-input">
            <input type="file" name="photo" id="event-photo" accept=".jpg,.jpeg,.png,.webp" class="gs-adm-input">
        </div>

        <div style="margin-top:10px;">
            <textarea name="description" id="event-description" placeholder="Deskripsi singkat event..." class="gs-adm-textarea">{{ old('description', $editingEvent->description ?? '') }}</textarea>
        </div>

        <div id="event-preview-wrap" style="margin-top:10px; display:{{ $editPhoto ? 'flex' : 'none' }}; align-items:center; gap:10px;">
            <img id="event-preview-img" src="{{ $editPhoto ?? '' }}" alt="Preview Poster" class="gs-thumb">
            <span id="event-preview-text" style="font-size:0.82rem; color:#475569;">{{ $editPhoto ? 'Poster tersimpan (kosongkan file jika tidak diganti)' : '' }}</span>
        </div>

        <div style="margin-top:12px; display:flex; flex-wrap:wrap; gap:8px;">
            <button type="submit" id="event-submit-btn" class="gs-adm-btn">
                {{ $isEditMode ? 'Simpan Perubahan' : '+ Simpan Event' }}
            </button>
        </div>
    </form>

    <div id="event-panel-actions" class="gs-adm-panel-actions" style="{{ $isEditMode ? '' : 'display:none;' }}">
        @if (\Illuminate\Support\Facades\Route::has('admin.events.destroy'))
            <form id="event-delete-form" method="POST" action="{{ $isEditMode ? route('admin.events.destroy', $editingEvent->id) : '#' }}" style="margin:0;" onsubmit="return confirm('Hapus event yang sedang dipilih?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="gs-adm-btn gs-adm-btn-danger">Hapus Event</button>
            </form>
        @endif
    </div>
</div>

<form method="GET" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau lokasi..." class="gs-adm-input" style="max-width:280px;">
    <select name="status" class="gs-adm-select" style="width:auto;">
        <option value="">Semua Status</option>
        <option value="Aktif" @selected($statusFilter === 'Aktif')>Aktif</option>
        <option value="Draft" @selected($statusFilter === 'Draft')>Draft</option>
        <option value="Selesai" @selected($statusFilter === 'Selesai')>Selesai</option>
    </select>
    <button type="submit" class="gs-adm-btn">Filter</button>
    @if ($search !== '' || $statusFilter !== '')
        <a href="{{ url()->current() }}" class="gs-adm-btn gs-adm-btn-muted">Reset</a>
    @endif
</form>

<!-- GS_COUNT: {{ $tableRows->count() }} -->

<div class="gs-adm-table-wrap">
    <table class="gs-adm-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Poster</th>
                <th>Event</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Link Daftar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tableRows as $ev)
                @php
                    $rowId = $ev->id ?? 0;
                    $title = $ev->title ?? '-';
                    $url = $pickUrl($ev);
                    $photoSrc = $pickPhotoSrc($ev);
                    $dateRaw = $ev->starts_at ?? null;
                    $dateInput = $formatDateInput($dateRaw);
                    $dateLabel = $formatDateLabel($dateRaw);
                    $isSelected = $isEditMode && ((int) ($editingEvent->id ?? 0) === (int) $rowId);
                @endphp
                <tr
                    class="gs-event-row {{ $isSelected ? 'is-selected' : '' }}"
                    data-id="{{ $rowId }}"
                    data-title="{{ $title }}"
                    data-status="{{ $ev->status ?? 'Aktif' }}"
                    data-location="{{ $ev->location ?? '' }}"
                    data-date="{{ $dateInput }}"
                    data-url="{{ $url }}"
                    data-photo="{{ $photoSrc ?? '' }}"
                    data-description="{{ $ev->description ?? '' }}"
                >
                    <td>#{{ $rowId }}</td>
                    <td>
                        @if ($photoSrc)
                            <img src="{{ $photoSrc }}" alt="{{ $title }}" class="gs-thumb">
                        @else
                            <span style="color:#94a3b8; font-size:0.78rem;">-</span>
                        @endif
                    </td>
                    <td><strong>{{ $title }}</strong></td>
                    <td>{{ $ev->location ?? '-' }}</td>
                    <td>{{ $dateLabel }}</td>
                    <td>
                        @if ($url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" onclick="event.stopPropagation();" style="color:#1d4ed8; font-weight:600;">Buka Link</a>
                        @else
                            <span style="color:#dc2626; font-size:0.78rem;">Belum ada</span>
                        @endif
                    </td>
                    <td><span class="gs-pill">{{ $ev->status ?? 'Aktif' }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#64748b; padding:24px;">Belum ada data event.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
(function () {
    const panel = document.getElementById('event-form-panel');
    const titleEl = document.getElementById('event-form-title');
    const form = document.getElementById('event-crud-form');
    const methodInput = document.getElementById('event-form-method');
    const submitBtn = document.getElementById('event-submit-btn');
    const cancelBtn = document.getElementById('event-cancel-btn');
    const panelActions = document.getElementById('event-panel-actions');
    const deleteForm = document.getElementById('event-delete-form');
    const previewWrap = document.getElementById('event-preview-wrap');
    const previewImg = document.getElementById('event-preview-img');
    const previewText = document.getElementById('event-preview-text');

    const storeUrl = @json($storeUrl);
    const updateTemplate = @json($updateTemplate);
    const destroyTemplate = @json($destroyTemplate);
    const baseIndexUrl = @json($baseIndexUrl);

    function resetPanel() {
        document.querySelectorAll('.gs-event-row').forEach((r) => r.classList.remove('is-selected'));
        panel.classList.remove('gs-adm-card-edit');
        titleEl.textContent = 'Tambah Event Baru';
        form.action = storeUrl;
        methodInput.value = 'POST';
        submitBtn.textContent = '+ Simpan Event';
        form.reset();
        document.getElementById('event-status').value = 'Aktif';
        if (previewWrap) previewWrap.style.display = 'none';
        if (panelActions) panelActions.style.display = 'none';
        if (window.location.search.includes('edit=')) {
            const url = new URL(window.location.href);
            url.searchParams.delete('edit');
            window.history.replaceState({}, '', url.toString() || baseIndexUrl);
        }
    }

    document.querySelectorAll('.gs-event-row').forEach((row) => {
        row.addEventListener('click', () => {
            document.querySelectorAll('.gs-event-row').forEach((r) => r.classList.remove('is-selected'));
            row.classList.add('is-selected');

            const id = row.dataset.id;
            panel.classList.add('gs-adm-card-edit');
            titleEl.textContent = `Edit Event #${id} — ${row.dataset.title || ''}`;
            form.action = updateTemplate.replace('__ID__', id);
            methodInput.value = 'PUT';
            submitBtn.textContent = 'Simpan Perubahan';

            document.getElementById('event-title').value = row.dataset.title || '';
            document.getElementById('event-status').value = row.dataset.status || 'Aktif';
            document.getElementById('event-location').value = row.dataset.location || '';
            document.getElementById('event-date').value = row.dataset.date || '';
            document.getElementById('event-reg-url').value = row.dataset.url || '';
            document.getElementById('event-description').value = row.dataset.description || '';

            if (row.dataset.photo) {
                previewImg.src = row.dataset.photo;
                previewText.textContent = 'Poster tersimpan (kosongkan file jika tidak diganti)';
                previewWrap.style.display = 'flex';
            } else {
                previewWrap.style.display = 'none';
            }

            if (panelActions && deleteForm) {
                deleteForm.action = destroyTemplate.replace('__ID__', id);
                panelActions.style.display = 'flex';
            }
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    if (cancelBtn) cancelBtn.addEventListener('click', resetPanel);
})();
</script>

@if ($layoutName)
    @endsection
@else
</div>
</body>
</html>
@endif