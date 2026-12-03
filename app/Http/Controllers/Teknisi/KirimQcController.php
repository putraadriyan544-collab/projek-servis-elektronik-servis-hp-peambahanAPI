<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Services\PerbaikanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class KirimQcController extends Controller
{
    public function __construct(
        private PerbaikanServisService $perbaikanServisService
    ) {}

    public function __invoke(Request $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('perbaikan', $servis);

        try {
            $this->perbaikanServisService->kirimKeQc($servis, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['qc' => $e->getMessage()]);
        }

        return redirect()
            ->route('teknisi.servis.perbaikan', $servis)
            ->with('status', 'Servis berhasil dikirim ke tahap QC.');
    }
}
