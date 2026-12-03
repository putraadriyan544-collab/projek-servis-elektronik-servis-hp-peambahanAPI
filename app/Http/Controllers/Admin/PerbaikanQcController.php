<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PerbaikanQcController extends Controller
{
    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load([
            'pelanggan',
            'teknisi',
            'tipeHp.merk.platform',
            'parts.sparepart',
            'laporanKerusakans.sparepart',
            'laporanKerusakans.teknisi',
            'pengajuanPartTambahans' => fn ($q) => $q->latest(),
        ]);

        return view('admin.servis.perbaikan-qc', [
            'servis' => $servis,
        ]);
    }
}
