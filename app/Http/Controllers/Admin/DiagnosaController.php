<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DiagnosaController extends Controller
{
    public function show(Request $request, Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['pelanggan', 'teknisi', 'tipeHp.merk.platform']);

        return view('admin.servis.diagnosa', [
            'servis' => $servis,
            'canSoftDelete' => $request->user()->can('softDeleteStruk', $servis),
        ]);
    }
}
