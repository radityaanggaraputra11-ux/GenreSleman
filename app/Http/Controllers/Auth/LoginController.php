<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(Request $request): View|RedirectResponse
    {
        $redirect = $this->sanitizeRedirect($request->query('redirect'));

        if (Auth::check()) {
            return redirect()->to($redirect ?? $this->defaultRedirectFor(Auth::user()));
        }

        return view('auth.login', [
            'redirectUrl' => $redirect,
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginKey = strtolower(trim($credentials['username']));
        $remember = $request->boolean('remember');

        if (! Auth::attempt(['username' => $loginKey, 'password' => $credentials['password']], $remember)) {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'username' => 'Username atau password tidak sesuai.',
                ]);
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Akun Anda belum aktif atau telah dinonaktifkan.',
                ]);
        }

        $redirect = $this->sanitizeRedirect($request->input('redirect'));

        return redirect()
            ->to($redirect ?? $this->defaultRedirectFor($user))
            ->with('status', 'Selamat datang kembali, ' . $user->name . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('beranda')
            ->with('status', 'Anda telah keluar dari akun.');
    }

    private function defaultRedirectFor(User $user): string
    {
        return $user->role === User::ROLE_ADMIN
            ? route('admin.dashboard')
            : route('beranda');
    }

    private function sanitizeRedirect(?string $target): ?string
    {
        if (! is_string($target) || $target === '') {
            return null;
        }

        $target = trim($target);

        // Hanya izinkan path internal relatif (cegah open redirect)
        if (! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            return null;
        }

        // Hindari loop kembali ke halaman auth
        $pathOnly = parse_url($target, PHP_URL_PATH) ?? '';
        if (in_array($pathOnly, ['/login', '/register'], true)) {
            return null;
        }

        return $target;
    }
}