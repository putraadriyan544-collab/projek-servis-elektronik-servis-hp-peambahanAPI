<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merk;
use Illuminate\Http\RedirectResponse;

class ToggleMerkStatusController extends Controller
{
    public function __invoke(Merk $merk): RedirectResponse
    {
        $merk->update(['is_active' => ! $merk->is_active]);

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
            ->with('status', $merk->is_active ? 'Merk HP diaktifkan.' : 'Merk HP dinonaktifkan.');
    }
}
