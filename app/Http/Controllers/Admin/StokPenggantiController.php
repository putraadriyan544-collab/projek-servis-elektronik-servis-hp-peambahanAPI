<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Services\PerbaikanServisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StokPenggantiController extends Controller
{
    public function __construct(
        private PerbaikanServisService $perbaikanServisService
    ) {}

    public function __invoke(
        Request $request,
        Servis $servis,
        LaporanKerusakan $laporan
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        $this->perbaikanServisService->keluarkanStokPengganti(
            $servis,
            $laporan,
            $request->user()
        );

        return redirect()
            ->route('admin.servis.perbaikan-qc', $servis)
            ->with('status', 'Stok pengganti berhasil dikeluarkan.');
    }
}
