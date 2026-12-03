<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Force users with temporary passwords to change their password first.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->is_active === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
            ]);
        }

        if ($user && $user->must_change_password) {
            if (! $request->routeIs('password.force.*', 'logout')) {
                return redirect()->route('password.force.edit');
            }
        }

        return $next($request);
    }
}
