<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetodePembayaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CatatDpRequest;
use App\Models\Servis;
use App\Services\PersetujuanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CatatDpController extends Controller
{
    public function __construct(
        private readonly PersetujuanServisService $persetujuanService,
    ) {}

    public function __invoke(CatatDpRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->persetujuanService->catatDp(
                $servis,
                MetodePembayaran::from($request->validated('metode')),
                $request->user(),
                $request->validated('catatan'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['servis' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.persetujuan', $servis)
            ->with('status', 'Pembayaran DP berhasil dicatat.');
    }
}
