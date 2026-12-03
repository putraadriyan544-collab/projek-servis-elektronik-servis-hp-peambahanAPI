<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teknisi\StoreLaporanKerusakanRequest;
use App\Models\Servis;
use App\Services\PerbaikanServisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class LaporanKerusakanController extends Controller
{
    public function __construct(
        private PerbaikanServisService $perbaikanServisService
    ) {}

    public function store(StoreLaporanKerusakanRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('perbaikan', $servis);

        $this->perbaikanServisService->buatLaporanKerusakan(
            $servis,
            $request->validated(),
            $request->user(),
            $request->file('foto')
        );

        return redirect()
            ->route('teknisi.servis.perbaikan', $servis)
            ->with('status', 'Laporan kerusakan berhasil dikirim.');
    }
}
