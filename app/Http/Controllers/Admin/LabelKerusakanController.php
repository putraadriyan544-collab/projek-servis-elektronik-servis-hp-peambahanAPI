<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LabelKerusakan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LabelKerusakanRequest;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Services\PerbaikanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class LabelKerusakanController extends Controller
{
    public function __construct(
        private PerbaikanServisService $perbaikanServisService
    ) {}

    public function __invoke(
        LabelKerusakanRequest $request,
        Servis $servis,
        LaporanKerusakan $laporan
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->perbaikanServisService->beriLabel(
                $servis,
                $laporan,
                LabelKerusakan::from($request->validated('label')),
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->withErrors(['label' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.perbaikan-qc', $servis)
            ->with('status', 'Label kerusakan berhasil disimpan.');
    }

    public function destroy(
        Servis $servis,
        LaporanKerusakan $laporan
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->perbaikanServisService->hapusLabel($servis, $laporan);
        } catch (DomainException $e) {
            return back()->withErrors(['label' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.perbaikan-qc', $servis)
            ->with('status', 'Label kerusakan berhasil dihapus.');
    }
}
