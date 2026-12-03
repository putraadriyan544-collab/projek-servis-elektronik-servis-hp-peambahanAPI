<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teknisi\StorePartTambahanRequest;
use App\Models\Servis;
use App\Services\PartTambahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PartTambahanController extends Controller
{
    public function __construct(
        private PartTambahanService $partTambahanService
    ) {}

    public function store(StorePartTambahanRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('perbaikan', $servis);

        $this->partTambahanService->ajukanDariPerbaikan(
            $servis,
            $request->validated('alasan'),
            $request->user()
        );

        return redirect()
            ->route('teknisi.servis.diagnosa', $servis)
            ->with('status', 'Pengajuan part tambahan dibuka. Silakan isi sparepart tambahan pada diagnosa.');
    }
}
