<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string $role = User::ROLE_ADMIN): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login', [
                'redirect' => $request->getRequestUri(),
            ]);
        }

        if (! $user->is_active) {
            abort(403, 'Akun tidak aktif.');
        }

        if ($user->role !== $role) {
            abort(403, 'Akses khusus Admin Forum GenRe Sleman.');
        }

        return $next($request);
    }
}