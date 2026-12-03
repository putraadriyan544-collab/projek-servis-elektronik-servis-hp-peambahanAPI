<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StrukAwalController extends Controller
{
    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['pelanggan', 'teknisi', 'tipeHp.merk.platform']);

        return view('admin.servis.struk-awal', [
            'servis' => $servis,
            'temporaryPassword' => session('temporary_password_once'),
        ]);
    }
}
