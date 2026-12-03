<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PerbaikanController extends Controller
{
    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load([
            'pelanggan',
            'tipeHp.merk.platform',
            'parts.sparepart',
            'laporanKerusakans' => function ($query) {
                $query->where('teknisi_id', Auth::id())
                    ->with('sparepart')
                    ->latest();
            },
            'pengajuanPartTambahans' => function ($query) {
                $query->latest();
            },
        ]);

        $spareparts = Sparepart::query()
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('teknisi.servis.perbaikan', [
            'servis' => $servis,
            'spareparts' => $spareparts,
        ]);
    }
}
