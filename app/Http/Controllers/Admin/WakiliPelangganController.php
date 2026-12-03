<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Services\PersetujuanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class WakiliPelangganController extends Controller
{
    public function __construct(
        private readonly PersetujuanServisService $persetujuanService,
    ) {}

    public function __invoke(Request $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->persetujuanService->wakiliPelanggan($servis, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['servis' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.persetujuan', $servis)
            ->with('status', 'Persetujuan pelanggan dicatat (Diwakilkan Admin).');
    }
}
