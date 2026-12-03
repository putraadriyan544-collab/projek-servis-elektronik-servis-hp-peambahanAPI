<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusKeputusan;
use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KeputusanAdminRequest;
use App\Models\Servis;
use App\Services\PersetujuanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class KeputusanAdminController extends Controller
{
    public function __construct(
        private readonly PersetujuanServisService $persetujuanService,
    ) {}

    public function __invoke(KeputusanAdminRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $updated = $this->persetujuanService->keputusanAdmin(
                $servis,
                StatusKeputusan::from($request->validated('keputusan')),
                $request->user(),
                $request->validated('alasan_batal'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['servis' => $e->getMessage()]);
        }

        if ($updated->tahap === TahapServis::Batal) {
            return redirect()
                ->route('admin.servis.batal', $updated)
                ->with('status', 'Servis dibatalkan oleh Admin.');
        }

        return redirect()
            ->route('admin.servis.persetujuan', $updated)
            ->with('status', 'Keputusan Admin berhasil disimpan.');
    }
}
