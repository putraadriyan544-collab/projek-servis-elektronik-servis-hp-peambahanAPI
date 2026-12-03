<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetodePembayaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CatatBiayaDiagnosaRequest;
use App\Models\Servis;
use App\Services\PersetujuanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServisBatalController extends Controller
{
    public function __construct(
        private readonly PersetujuanServisService $persetujuanService,
    ) {}

    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['pelanggan', 'teknisi', 'tipeHp.merk.platform', 'parts', 'pembayarans']);

        return view('admin.servis.batal', [
            'servis' => $servis,
            'metodes' => MetodePembayaran::cases(),
        ]);
    }

    public function bayarDiagnosa(CatatBiayaDiagnosaRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->persetujuanService->catatPelunasanBiayaDiagnosa(
                $servis,
                MetodePembayaran::from($request->validated('metode')),
                $request->user(),
                $request->validated('catatan'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['servis' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.batal', $servis)
            ->with('status', 'Pelunasan biaya diagnosa berhasil dicatat.');
    }
}
