<?php

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/*
|--------------------------------------------------------------------------
| Portal Publik & Jelajah
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        $user = Auth::user();

        if (Schema::hasColumn('users', 'is_active') && empty($user->is_active)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Akun Anda sedang dinonaktifkan.',
            ])->onlyInput('username');
        }

        if (($user->role ?? '') === 'ROLE_ADMIN') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('beranda'));
    }

    return back()->withErrors([
        'username' => 'Username atau password tidak sesuai.',
    ])->onlyInput('username');
})->name('login.attempt');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:150'],
        'username' => ['required', 'string', 'max:100', 'unique:users,username'],
        'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6', 'confirmed'],
    ]);

    $columns = Schema::getColumnListing('users');
    $payload = [
        'name' => $data['name'],
        'username' => $data['username'],
        'password' => Hash::make($data['password']),
    ];

    if (in_array('email', $columns, true) && !empty($data['email'])) {
        $payload['email'] = $data['email'];
    }
    if (in_array('role', $columns, true)) {
        $payload['role'] = 'ROLE_USER';
    }
    if (in_array('is_active', $columns, true)) {
        $payload['is_active'] = 1;
    }
    if (in_array('created_at', $columns, true)) {
        $payload['created_at'] = now();
    }
    if (in_array('updated_at', $columns, true)) {
        $payload['updated_at'] = now();
    }

    try {
        $userId = DB::table('users')->insertGetId($payload);
        Auth::loginUsingId($userId);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('success', 'Akun berhasil dibuat.');
    } catch (\Throwable $e) {
        return back()->withInput()->with('error', 'Gagal mendaftar: ' . $e->getMessage());
    }
})->name('register.attempt');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('beranda');
})->middleware('auth')->name('logout');

Route::get('/event', function (Request $request) {
    $search = trim((string) $request->query('q', ''));
    $statusParam = trim((string) $request->query('status', 'Aktif'));
    $allowedStatuses = ['all', 'Aktif', 'Selesai'];
    $statusFilter = in_array($statusParam, $allowedStatuses, true) ? $statusParam : 'Aktif';

    $events = collect();
    $counts = [
        'all' => 0,
        'Aktif' => 0,
        'Selesai' => 0,
    ];

    if (Schema::hasTable('events')) {
        $hasStatus = Schema::hasColumn('events', 'status');
        $baseRows = DB::table('events')->orderByDesc('id')->get();

        if ($hasStatus) {
            $publicRows = $baseRows->filter(function ($row) {
                $st = (string) ($row->status ?? 'Aktif');
                return in_array($st, ['Aktif', 'Selesai'], true);
            });
            $counts['all'] = $publicRows->count();
            $counts['Aktif'] = $publicRows->where('status', 'Aktif')->count();
            $counts['Selesai'] = $publicRows->where('status', 'Selesai')->count();
        } else {
            $publicRows = $baseRows;
            $counts['all'] = $publicRows->count();
            $counts['Aktif'] = $publicRows->count();
        }

        $filtered = $publicRows;
        if ($hasStatus && $statusFilter !== 'all') {
            $filtered = $filtered->where('status', $statusFilter);
        }

        if ($search !== '') {
            $needle = Str::lower($search);
            $filtered = $filtered->filter(function ($row) use ($needle) {
                $hay = Str::lower(
                    ($row->title ?? '') . ' ' .
                    ($row->location ?? '') . ' ' .
                    ($row->description ?? '') . ' ' .
                    ($row->summary ?? '')
                );
                return Str::contains($hay, $needle);
            });
        }

        $events = $filtered->values();
    }

    return view('event.index', [
        'events' => $events,
        'search' => $search,
        'statusFilter' => $statusFilter,
        'counts' => $counts,
    ]);
})->name('event.index');

Route::view('/shop', 'shop.index')->name('shop.index');
Route::view('/layanan', 'layanan.index')->name('layanan.index');
Route::view('/berita-acara', 'berita-acara.index')->name('berita-acara.index');
Route::view('/profil', 'profil.index')->middleware('auth')->name('profil.index');

Route::prefix('jelajah')->group(function () {
    Route::view('/tentang-kami', 'tentang-kami.index')->name('tentang-kami.index');
    Route::view('/agenda-aksi', 'agenda-aksi.index')->name('agenda-aksi.index');
    Route::view('/jejak-momen', 'jejak-momen.index')->name('jejak-momen.index');
    Route::view('/tim-solid', 'tim-solid.index')->name('tim-solid.index');
});

Route::post('/quiz/attempts', function (Request $request) {
    $data = $request->validate([
        'quiz_id' => ['nullable', 'integer'],
        'score' => ['required', 'integer', 'min:0'],
    ]);

    if (!Schema::hasTable('quiz_attempts')) {
        return response()->json(['ok' => false, 'message' => 'Tabel quiz_attempts belum tersedia.'], 422);
    }

    $columns = Schema::getColumnListing('quiz_attempts');
    $payload = [];

    if (in_array('user_id', $columns, true)) {
        $payload['user_id'] = Auth::id();
    }
    if (in_array('quiz_id', $columns, true) && !empty($data['quiz_id'])) {
        $payload['quiz_id'] = $data['quiz_id'];
    }
    if (in_array('score', $columns, true)) {
        $payload['score'] = $data['score'];
    }
    if (in_array('created_at', $columns, true)) {
        $payload['created_at'] = now();
    }
    if (in_array('updated_at', $columns, true)) {
        $payload['updated_at'] = now();
    }

    DB::table('quiz_attempts')->insert($payload);

    return response()->json(['ok' => true, 'score' => $data['score']]);
})->middleware('auth')->name('quiz.attempts.store');

/*
|--------------------------------------------------------------------------
| Panel Admin (3-layer middleware: auth, active, role:ROLE_ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active', 'role:ROLE_ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        Route::get('/events', function (Request $request) {
            $search = trim((string) $request->query('q', ''));
            $statusFilter = trim((string) $request->query('status', ''));

            $events = collect();
            $totalEvents = 0;
            $activeEvents = 0;

            if (Schema::hasTable('events')) {
                $all = DB::table('events')->orderByDesc('id')->get();
                $totalEvents = $all->count();
                $activeEvents = Schema::hasColumn('events', 'status')
                    ? $all->where('status', 'Aktif')->count()
                    : $totalEvents;

                $events = $all;
                if ($search !== '') {
                    $needle = Str::lower($search);
                    $events = $events->filter(function ($row) use ($needle) {
                        $hay = Str::lower(
                            ($row->title ?? '') . ' ' .
                            ($row->location ?? '') . ' ' .
                            ($row->description ?? '') . ' ' .
                            ($row->summary ?? '')
                        );
                        return Str::contains($hay, $needle);
                    });
                }
                if ($statusFilter !== '' && Schema::hasColumn('events', 'status')) {
                    $events = $events->where('status', $statusFilter);
                }
                $events = $events->values();
            }

            return view('admin.events.index', [
                'events' => $events,
                'totalEvents' => $totalEvents,
                'activeEvents' => $activeEvents,
                'search' => $search,
                'statusFilter' => $statusFilter,
            ]);
        })->name('events.index');

        Route::view('/shop', 'admin.shop.index')->name('shop.index');
        Route::view('/layanan', 'admin.layanan.index')->name('layanan.index');
        Route::view('/konten', 'admin.konten.index')->name('konten.index');
        Route::view('/berita-acara', 'admin.berita-acara.index')->name('berita-acara.index');
        Route::view('/users', 'admin.users.index')->name('users.index');

        $makeSlug = function (?string $text, string $fallback = 'item'): string {
            $base = Str::slug((string) $text) ?: $fallback;
            return $base . '-' . Str::lower(Str::random(6));
        };

        $resolveTable = function (array $candidates, string $fallback): string {
            foreach ($candidates as $table) {
                if (Schema::hasTable($table)) {
                    return $table;
                }
            }
            return $fallback;
        };

        $storePublicUpload = function (Request $request, string $field, string $folder): ?string {
            if (!$request->hasFile($field)) {
                return null;
            }
            $file = $request->file($field);
            if (!$file || !$file->isValid()) {
                return null;
            }
            Storage::disk('public')->makeDirectory($folder);
            return $file->store($folder, 'public');
        };

        $deletePublicUpload = function (?string $path): void {
            if (!$path || Str::startsWith($path, ['http://', 'https://'])) {
                return;
            }
            $normalized = ltrim($path, '/');
            if (Str::startsWith($normalized, 'storage/')) {
                $normalized = Str::after($normalized, 'storage/');
            }
            if ($normalized !== '' && Storage::disk('public')->exists($normalized)) {
                Storage::disk('public')->delete($normalized);
            }
        };

        $insertDynamic = function (string $table, array $candidates, array $defaults = []) {
            if (!Schema::hasTable($table)) {
                return back()->with('error', "Tabel {$table} belum tersedia di database.");
            }

            $columns = Schema::getColumnListing($table);
            $payload = [];

            foreach ($candidates as $col => $val) {
                if (in_array($col, $columns, true) && $val !== null && $val !== '') {
                    $payload[$col] = $val;
                }
            }
            foreach ($defaults as $col => $val) {
                if (in_array($col, $columns, true) && !array_key_exists($col, $payload)) {
                    $payload[$col] = $val;
                }
            }
            if (in_array('created_at', $columns, true) && !array_key_exists('created_at', $payload)) {
                $payload['created_at'] = now();
            }
            if (in_array('updated_at', $columns, true) && !array_key_exists('updated_at', $payload)) {
                $payload['updated_at'] = now();
            }

            if (empty($payload)) {
                return back()->with('error', "Tidak ada kolom yang cocok untuk disimpan di tabel {$table}.");
            }

            try {
                DB::table($table)->insert($payload);
                return back()->with('success', 'Data berhasil disimpan.');
            } catch (\Throwable $e) {
                return back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
            }
        };

        $deleteDynamic = function (string $table, int $id, array $fileCols = []) use ($deletePublicUpload) {
            if (!Schema::hasTable($table)) {
                return back()->with('error', "Tabel {$table} belum tersedia di database.");
            }

            try {
                $row = DB::table($table)->where('id', $id)->first();
                DB::table($table)->where('id', $id)->delete();

                if ($row) {
                    foreach ($fileCols as $col) {
                        if (!empty($row->{$col})) {
                            $deletePublicUpload((string) $row->{$col});
                        }
                    }
                }

                return back()->with('success', 'Data berhasil dihapus.');
            } catch (\Throwable $e) {
                return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
            }
        };

        // Users CRUD (Create, Update, Role, Toggle Active, Delete)
        Route::post('/users', function (Request $request) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:150'],
                'username' => ['required', 'string', 'max:100', 'unique:users,username'],
                'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
                'whatsapp' => ['nullable', 'string', 'max:30'],
                'password' => ['required', 'string', 'min:6'],
                'role' => ['required', Rule::in(['ROLE_ADMIN', 'ROLE_USER'])],
                'is_active' => ['nullable'],
            ]);

            $columns = Schema::getColumnListing('users');
            $payload = [
                'name' => $data['name'],
                'username' => $data['username'],
                'password' => Hash::make($data['password']),
            ];

            if (in_array('email', $columns, true)) {
                $payload['email'] = $data['email'] ?? null;
            }
            if (in_array('whatsapp', $columns, true)) {
                $payload['whatsapp'] = $data['whatsapp'] ?? null;
            }
            if (in_array('role', $columns, true)) {
                $payload['role'] = $data['role'];
            }
            if (in_array('is_active', $columns, true)) {
                $payload['is_active'] = $request->boolean('is_active', true) ? 1 : 0;
            }
            if (in_array('created_at', $columns, true)) {
                $payload['created_at'] = now();
            }
            if (in_array('updated_at', $columns, true)) {
                $payload['updated_at'] = now();
            }

            DB::table('users')->insert($payload);

            return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
        })->name('users.store');

        Route::put('/users/{id}', function (Request $request, int $id) {
            $user = DB::table('users')->where('id', $id)->first();
            if (!$user) {
                return back()->with('error', 'Pengguna tidak ditemukan.');
            }

            $data = $request->validate([
                'name' => ['required', 'string', 'max:150'],
                'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($id)],
                'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id)],
                'whatsapp' => ['nullable', 'string', 'max:30'],
                'password' => ['nullable', 'string', 'min:6'],
                'role' => ['required', Rule::in(['ROLE_ADMIN', 'ROLE_USER'])],
                'is_active' => ['nullable'],
            ]);

            $nextActive = $request->boolean('is_active') ? 1 : 0;

            if ((int) Auth::id() === $id && $nextActive === 0) {
                return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
            }

            if ((string) ($user->role ?? '') === 'ROLE_ADMIN' && $data['role'] !== 'ROLE_ADMIN') {
                $adminCount = DB::table('users')->where('role', 'ROLE_ADMIN')->count();
                if ($adminCount <= 1) {
                    return back()->with('error', 'Tidak bisa menurunkan role admin terakhir.');
                }
            }

            if ((string) ($user->role ?? '') === 'ROLE_ADMIN' && (int) ($user->is_active ?? 1) === 1 && $nextActive === 0) {
                $activeAdmins = DB::table('users')->where('role', 'ROLE_ADMIN')->where('is_active', 1)->count();
                if ($activeAdmins <= 1) {
                    return back()->with('error', 'Tidak bisa menonaktifkan admin aktif terakhir.');
                }
            }

            $columns = Schema::getColumnListing('users');
            $update = [
                'name' => $data['name'],
                'username' => $data['username'],
            ];

            if (in_array('email', $columns, true)) {
                $update['email'] = $data['email'] ?? null;
            }
            if (in_array('whatsapp', $columns, true)) {
                $update['whatsapp'] = $data['whatsapp'] ?? null;
            }
            if (in_array('role', $columns, true)) {
                $update['role'] = $data['role'];
            }
            if (in_array('is_active', $columns, true)) {
                $update['is_active'] = $nextActive;
            }
            if (!empty($data['password'])) {
                $update['password'] = Hash::make($data['password']);
            }
            if (in_array('updated_at', $columns, true)) {
                $update['updated_at'] = now();
            }

            DB::table('users')->where('id', $id)->update($update);

            return back()->with('success', 'Data pengguna berhasil diperbarui.');
        })->name('users.update');

        Route::patch('/users/{id}/role', function (Request $request, int $id) {
            $data = $request->validate([
                'role' => ['required', Rule::in(['ROLE_ADMIN', 'ROLE_USER'])],
            ]);

            $user = DB::table('users')->where('id', $id)->first();
            if (!$user) {
                return back()->with('error', 'Pengguna tidak ditemukan.');
            }

            if ((string) ($user->role ?? '') === 'ROLE_ADMIN' && $data['role'] !== 'ROLE_ADMIN') {
                $adminCount = DB::table('users')->where('role', 'ROLE_ADMIN')->count();
                if ($adminCount <= 1) {
                    return back()->with('error', 'Tidak bisa menurunkan role admin terakhir.');
                }
            }

            DB::table('users')->where('id', $id)->update([
                'role' => $data['role'],
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Role pengguna diperbarui.');
        })->name('users.role');

        Route::patch('/users/{id}/toggle-active', function (int $id) {
            if ((int) Auth::id() === $id) {
                return back()->with('error', 'Tidak bisa menonaktifkan akun sendiri.');
            }

            $user = DB::table('users')->where('id', $id)->first();
            if (!$user) {
                return back()->with('error', 'Pengguna tidak ditemukan.');
            }

            $nextActive = empty($user->is_active) ? 1 : 0;

            if ($nextActive === 0 && (string) ($user->role ?? '') === 'ROLE_ADMIN') {
                $activeAdmins = DB::table('users')
                    ->where('role', 'ROLE_ADMIN')
                    ->where('is_active', 1)
                    ->count();
                if ($activeAdmins <= 1) {
                    return back()->with('error', 'Tidak bisa menonaktifkan admin aktif terakhir.');
                }
            }

            DB::table('users')->where('id', $id)->update([
                'is_active' => $nextActive,
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Status akun diperbarui.');
        })->name('users.toggle');

        Route::delete('/users/{id}', function (int $id) {
            if ((int) Auth::id() === $id) {
                return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
            }

            $user = DB::table('users')->where('id', $id)->first();
            if (!$user) {
                return back()->with('error', 'Pengguna tidak ditemukan.');
            }

            if ((string) ($user->role ?? '') === 'ROLE_ADMIN') {
                $adminCount = DB::table('users')->where('role', 'ROLE_ADMIN')->count();
                if ($adminCount <= 1) {
                    return back()->with('error', 'Tidak bisa menghapus admin terakhir.');
                }
            }

            DB::table('users')->where('id', $id)->delete();

            return back()->with('success', 'Pengguna berhasil dihapus.');
        })->name('users.destroy');

        // Events (Create, Update, Destroy)
        Route::post('/events', function (Request $request) use ($insertDynamic, $makeSlug, $storePublicUpload, $deletePublicUpload) {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:200'],
                'status' => ['nullable', 'string', 'max:50'],
                'location' => ['nullable', 'string', 'max:200'],
                'event_date' => ['nullable', 'date'],
                'registration_url' => ['required', 'url', 'max:500'],
                'description' => ['nullable', 'string'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            ]);

            $slug = $makeSlug($data['title'], 'event');
            $startsAt = !empty($data['event_date'])
                ? Carbon::parse($data['event_date'])->startOfDay()
                : now();
            $regUrl = $data['registration_url'];
            $photoPath = $storePublicUpload($request, 'photo', 'events');

            $response = $insertDynamic('events', [
                'title' => $data['title'],
                'name' => $data['title'],
                'slug' => $slug,
                'photo_path' => $photoPath,
                'status' => $data['status'] ?? 'Aktif',
                'is_published' => 1,
                'location' => $data['location'] ?? null,
                'event_date' => $data['event_date'] ?? null,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours(2),
                'external_registration_url' => $regUrl,
                'registration_url' => $regUrl,
                'register_url' => $regUrl,
                'external_url' => $regUrl,
                'registration_link' => $regUrl,
                'description' => $data['description'] ?? null,
            ], [
                'slug' => $slug,
                'starts_at' => $startsAt,
            ]);

            if ($photoPath && session('error')) {
                $deletePublicUpload($photoPath);
            }

            return $response;
        })->name('events.store');

        Route::put('/events/{id}', function (Request $request, int $id) use ($storePublicUpload, $deletePublicUpload) {
            if (!Schema::hasTable('events')) {
                return back()->with('error', 'Tabel events belum tersedia di database.');
            }

            $event = DB::table('events')->where('id', $id)->first();
            if (!$event) {
                return back()->with('error', 'Event tidak ditemukan.');
            }

            $data = $request->validate([
                'title' => ['required', 'string', 'max:200'],
                'status' => ['nullable', 'string', 'max:50'],
                'location' => ['nullable', 'string', 'max:200'],
                'event_date' => ['nullable', 'date'],
                'registration_url' => ['required', 'url', 'max:500'],
                'description' => ['nullable', 'string'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            ]);

            $columns = Schema::getColumnListing('events');
            $startsAt = !empty($data['event_date'])
                ? Carbon::parse($data['event_date'])->startOfDay()
                : (!empty($event->starts_at) ? Carbon::parse($event->starts_at) : now());
            $regUrl = $data['registration_url'];
            $newPhotoPath = $storePublicUpload($request, 'photo', 'events');
            $oldPhotoPath = $event->photo_path ?? null;

            $candidates = [
                'title' => $data['title'],
                'name' => $data['title'],
                'status' => $data['status'] ?? 'Aktif',
                'location' => $data['location'] ?? null,
                'event_date' => $data['event_date'] ?? null,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours(2),
                'external_registration_url' => $regUrl,
                'registration_url' => $regUrl,
                'register_url' => $regUrl,
                'external_url' => $regUrl,
                'registration_link' => $regUrl,
                'description' => $data['description'] ?? null,
            ];

            if ($newPhotoPath) {
                $candidates['photo_path'] = $newPhotoPath;
            }

            $update = [];
            foreach ($candidates as $col => $val) {
                if (in_array($col, $columns, true)) {
                    $update[$col] = $val;
                }
            }
            if (in_array('updated_at', $columns, true)) {
                $update['updated_at'] = now();
            }

            try {
                DB::table('events')->where('id', $id)->update($update);
                if ($newPhotoPath && $oldPhotoPath && $newPhotoPath !== $oldPhotoPath) {
                    $deletePublicUpload((string) $oldPhotoPath);
                }

                return back()->with('success', 'Event berhasil diperbarui.');
            } catch (\Throwable $e) {
                if ($newPhotoPath) {
                    $deletePublicUpload($newPhotoPath);
                }

                return back()->withInput()->with('error', 'Gagal memperbarui event: ' . $e->getMessage());
            }
        })->name('events.update');

        Route::delete('/events/{id}', fn (int $id) => $deleteDynamic('events', $id, ['photo_path']))->name('events.destroy');

        // Shop / Products (Link form pemesanan WAJIB)
        Route::post('/shop', function (Request $request) use ($insertDynamic, $makeSlug, $storePublicUpload, $deletePublicUpload) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:200'],
                'price' => ['required', 'numeric', 'min:0'],
                'stock' => ['nullable', 'integer', 'min:0'],
                'status' => ['nullable', 'string', 'max:50'],
                'order_url' => ['required', 'url', 'max:2048'],
                'description' => ['nullable', 'string'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            ]);

            $slug = $makeSlug($data['name'], 'produk');
            $imagePath = $storePublicUpload($request, 'photo', 'products');
            $orderUrl = $data['order_url'];

            $response = $insertDynamic('products', [
                'name' => $data['name'],
                'title' => $data['name'],
                'slug' => $slug,
                'image_path' => $imagePath,
                'whatsapp_order_url' => $orderUrl,
                'order_url' => $orderUrl,
                'price' => (int) $data['price'],
                'harga' => (int) $data['price'],
                'stock' => $data['stock'] ?? 0,
                'status' => $data['status'] ?? 'Tersedia',
                'is_active' => 1,
                'description' => $data['description'] ?? null,
            ], [
                'slug' => $slug,
            ]);

            if ($imagePath && session('error')) {
                $deletePublicUpload($imagePath);
            }

            return $response;
        })->name('shop.store');

        Route::delete('/shop/{id}', fn (int $id) => $deleteDynamic('products', $id, ['image_path']))->name('shop.destroy');

        // Layanan & Konseling
        Route::patch('/layanan/{id}/status', function (Request $request, int $id) use ($resolveTable) {
            $data = $request->validate([
                'status' => ['required', 'string', 'max:50'],
                'counselor_note' => ['nullable', 'string', 'max:1000'],
            ]);

            $table = $resolveTable(['counselings', 'counseling_requests'], 'counselings');
            if (!Schema::hasTable($table)) {
                return back()->with('error', 'Tabel konseling belum tersedia.');
            }

            $columns = Schema::getColumnListing($table);
            $update = [];

            if (in_array('status', $columns, true)) {
                $update['status'] = $data['status'];
            }
            if (in_array('counselor_notes', $columns, true)) {
                $update['counselor_notes'] = $data['counselor_note'] ?? null;
            } elseif (in_array('counselor_note', $columns, true)) {
                $update['counselor_note'] = $data['counselor_note'] ?? null;
            } elseif (in_array('notes', $columns, true)) {
                $update['notes'] = $data['counselor_note'] ?? null;
            }
            if (in_array('updated_at', $columns, true)) {
                $update['updated_at'] = now();
            }

            if (empty($update)) {
                return back()->with('error', "Kolom status tidak ditemukan di {$table}.");
            }

            try {
                DB::table($table)->where('id', $id)->update($update);
                return back()->with('success', 'Status pengajuan konseling diperbarui.');
            } catch (\Throwable $e) {
                return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
            }
        })->name('layanan.status');

        Route::delete('/layanan/{id}', function (int $id) use ($deleteDynamic, $resolveTable) {
            $table = $resolveTable(['counselings', 'counseling_requests'], 'counselings');
            return $deleteDynamic($table, $id);
        })->name('layanan.destroy');

        // Konten & Quiz
        Route::post('/konten/quizzes', function (Request $request) use ($insertDynamic, $makeSlug) {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:200'],
                'description' => ['nullable', 'string'],
                'is_active' => ['nullable'],
            ]);

            $slug = $makeSlug($data['title'], 'quiz');

            return $insertDynamic('quizzes', [
                'title' => $data['title'],
                'slug' => $slug,
                'description' => $data['description'] ?? null,
                'is_active' => $request->boolean('is_active') ? 1 : 0,
            ], [
                'slug' => $slug,
            ]);
        })->name('konten.quizzes.store');

        Route::delete('/konten/quizzes/{id}', fn (int $id) => $deleteDynamic('quizzes', $id))->name('konten.quizzes.destroy');

        // Berita Acara
        Route::post('/berita-acara', function (Request $request) use ($insertDynamic, $makeSlug, $resolveTable, $storePublicUpload, $deletePublicUpload) {
            $data = $request->validate([
                'title' => ['required', 'string', 'max:200'],
                'summary' => ['nullable', 'string'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            ]);

            $table = $resolveTable(['berita_acaras', 'berita_acara'], 'berita_acaras');
            $slug = $makeSlug($data['title'], 'berita-acara');
            $photoPath = $storePublicUpload($request, 'photo', 'berita-acara');

            $response = $insertDynamic($table, [
                'title' => $data['title'],
                'slug' => $slug,
                'photo_path' => $photoPath,
                'summary' => $data['summary'] ?? null,
                'content' => $data['summary'] ?? null,
                'published_at' => now(),
            ], [
                'slug' => $slug,
            ]);

            if ($photoPath && session('error')) {
                $deletePublicUpload($photoPath);
            }

            return $response;
        })->name('berita-acara.store');

        Route::delete('/berita-acara/{id}', function (int $id) use ($deleteDynamic, $resolveTable) {
            $table = $resolveTable(['berita_acaras', 'berita_acara'], 'berita_acaras');
            return $deleteDynamic($table, $id, ['photo_path']);
        })->name('berita-acara.destroy');
    });