<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ToggleAkunStatusController extends Controller
{
    public function __invoke(User $akun): RedirectResponse
    {
        abort_unless($akun->hasAnyRole(['teknisi', 'pelanggan']), 403);

        $akun->update(['is_active' => ! $akun->is_active]);

        return back()->with(
            'status',
            $akun->is_active ? 'Akun berhasil diaktifkan kembali.' : 'Akun berhasil dinonaktifkan.'
        );
    }
}
