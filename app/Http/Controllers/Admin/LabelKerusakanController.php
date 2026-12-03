<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LabelKerusakan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LabelKerusakanRequest;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Services\PerbaikanServisService;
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

        $this->perbaikanServisService->beriLabel(
            $servis,
            $laporan,
            LabelKerusakan::from($request->validated('label')),
            $request->user()
        );

        return redirect()
            ->route('admin.servis.perbaikan-qc', $servis)
            ->with('status', 'Label kerusakan berhasil disimpan.');
    }
}
