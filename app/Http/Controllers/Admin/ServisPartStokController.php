<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Services\PersetujuanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ServisPartStokController extends Controller
{
    public function __construct(
        private readonly PersetujuanServisService $persetujuanService,
    ) {}

    public function keluarkan(Request $request, Servis $servis, ServisPart $servisPart): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->persetujuanService->keluarkanStokPart($servis, $servisPart, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['stok' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.persetujuan', $servis)
            ->with('status', 'Stok sparepart berhasil dikeluarkan.');
    }

    public function kembalikan(Request $request, Servis $servis, ServisPart $servisPart): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->persetujuanService->kembalikanStokPart($servis, $servisPart, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['stok' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.persetujuan', $servis)
            ->with('status', 'Stok sparepart berhasil dikembalikan.');
    }
}
