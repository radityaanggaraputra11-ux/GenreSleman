<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $modules = Schema::hasTable('library_modules')
            ? DB::table('library_modules')
                ->where('is_active', true)
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($sub) use ($search) {
                        $sub->where('title', 'like', "%{$search}%")
                            ->orWhere('category', 'like', "%{$search}%")
                            ->orWhere('summary', 'like', "%{$search}%");
                    });
                })
                ->orderBy('title')
                ->get()
            : collect();

        return view('layanan.index', compact('modules', 'search'));
    }

    public function storeCounseling(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengajukan konseling.');
        }

        $validated = $request->validate([
            'mode' => ['required', 'in:online,offline,peer'],
            'topic' => ['required', 'string', 'max:150'],
            'notes' => ['required', 'string', 'max:2000'],
            'preferred_date' => ['nullable', 'date'],
        ]);

        if (Schema::hasTable('counseling_requests')) {
            DB::table('counseling_requests')->insert([
                'user_id' => Auth::id(),
                'mode' => $validated['mode'],
                'topic' => $validated['topic'],
                'notes' => $validated['notes'],
                'preferred_date' => $validated['preferred_date'] ?? null,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('status', 'Pengajuan konseling berhasil dikirim. Tim konselor sebaya akan menindaklanjuti.');
    }

    public function openModule(string $slug)
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses modul Google Drive.');
        }

        abort_unless(Schema::hasTable('library_modules'), 404);

        $module = DB::table('library_modules')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if (Schema::hasTable('library_visits')) {
            DB::table('library_visits')->insert([
                'user_id' => Auth::id(),
                'module_slug' => $module->slug,
                'visited_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->away($module->gdrive_url);
    }
}