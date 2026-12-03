<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisMutasiStok;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMutasiStokRequest;
use App\Models\Sparepart;
use App\Services\SparepartService;
use Illuminate\Http\RedirectResponse;

class StokMutasiController extends Controller
{
    public function __construct(
        private readonly SparepartService $sparepartService,
    ) {}

    public function store(StoreMutasiStokRequest $request, Sparepart $sparepart): RedirectResponse
    {
        $validated = $request->validated();

        $this->sparepartService->mutateStock(
            sparepart: $sparepart,
            jenis: JenisMutasiStok::from($validated['jenis']),
            jumlah: (int) $validated['jumlah'],
            actor: $request->user(),
            catatan: $validated['catatan'],
        );

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Mutasi stok berhasil dicatat.');
    }
}
