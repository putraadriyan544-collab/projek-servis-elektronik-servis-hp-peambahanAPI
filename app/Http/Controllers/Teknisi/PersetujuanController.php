<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['tipeHp.merk.platform', 'parts']);

        return view('teknisi.servis.persetujuan', [
            'servis' => $servis,
        ]);
    }
}
