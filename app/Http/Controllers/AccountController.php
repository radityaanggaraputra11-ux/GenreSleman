<?php

namespace App\Http\Controllers;

use App\Models\CounselingRequest;
use App\Models\EventRegistration;
use App\Models\LibraryVisit;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(Request $request): View
    {
        $user = $request->user();

        return view('profil.index', [
            'user' => $user,
            'stats' => [
                'events' => EventRegistration::query()->where('user_id', $user->id)->count(),
                'orders' => Order::query()->where('user_id', $user->id)->count(),
                'counselings' => CounselingRequest::query()->where('user_id', $user->id)->count(),
                'visits' => LibraryVisit::query()->where('user_id', $user->id)->count(),
            ],
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'whatsapp' => $validated['whatsapp'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function history(Request $request): View
    {
        $user = $request->user();

        $eventRegistrations = EventRegistration::query()
            ->with('event')
            ->where('user_id', $user->id)
            ->latest('registered_at')
            ->get();

        $orders = Order::query()
            ->with(['items.product'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $counselingRequests = CounselingRequest::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $libraryVisits = LibraryVisit::query()
            ->where('user_id', $user->id)
            ->latest('visited_at')
            ->take(25)
            ->get();

        return view('riwayat.index', [
            'user' => $user,
            'eventRegistrations' => $eventRegistrations,
            'orders' => $orders,
            'counselingRequests' => $counselingRequests,
            'libraryVisits' => $libraryVisits,
        ]);
    }
}