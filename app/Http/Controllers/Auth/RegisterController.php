<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('beranda');
        }

        $target = $request->query('redirect');
        $redirect = (is_string($target) && str_starts_with($target, '/') && ! str_starts_with($target, '//'))
            ? $target
            : null;

        return view('auth.register', [
            'redirectUrl' => $redirect,
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'min:4',
                'max:30',
                'alpha_dash',
                'unique:users,username',
            ],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'whatsapp' => ['required', 'string', 'regex:/^[0-9]{9,15}$/'],
            'birth_date' => ['required', 'date', 'before:today', 'after:1940-01-01'],
            'address' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan.',
            'whatsapp.regex' => 'Nomor WhatsApp harus berupa 9–15 digit angka.',
            'birth_date.before' => 'Tanggal lahir tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'username' => strtolower(trim($validated['username'])),
            'email' => isset($validated['email']) ? strtolower(trim($validated['email'])) : null,
            'name' => trim($validated['name']),
            'whatsapp' => $validated['whatsapp'],
            'birth_date' => $validated['birth_date'],
            'address' => trim($validated['address']),
            'password' => $validated['password'], // di-hash otomatis oleh cast 'hashed'
            'role' => User::ROLE_UMUM,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = $request->input('redirect');
        $destination = (is_string($redirect) && str_starts_with($redirect, '/') && ! str_starts_with($redirect, '//'))
            ? $redirect
            : route('profil.index');

        return redirect()
            ->to($destination)
            ->with('status', 'Registrasi berhasil. Selamat bergabung di Forum GenRe Sleman.');
    }
}