<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('teknisi')) {
            return redirect()->route('teknisi.dashboard');
        }

        if ($user->hasRole('pelanggan')) {
            return redirect()->route('pelanggan.dashboard');
        }

        abort(403, 'Akun Anda belum memiliki peran.');
    }
}
