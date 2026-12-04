<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusStokPart;
use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Services\PerbaikanServisService;
use DomainException;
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

        try {
            $updated = $this->perbaikanServisService->toggleStokPengganti(
                $servis,
                $laporan,
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->withErrors(['stok_pengganti' => $e->getMessage()]);
        }

        $message = $updated->status_penggantian === StatusStokPart::SudahDikeluarkan
            ? 'Stok pengganti berhasil dikeluarkan.'
            : 'Stok pengganti dikembalikan ke status Belum Dikeluarkan.';

        return redirect()
            ->route('admin.servis.perbaikan-qc', $servis)
            ->with('status', $message);
    }
}
