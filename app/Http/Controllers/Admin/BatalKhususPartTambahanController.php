<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BatalKhususPartTambahanRequest;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Services\PartTambahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class BatalKhususPartTambahanController extends Controller
{
    public function __construct(
        private PartTambahanService $partTambahanService
    ) {}

    public function __invoke(
        BatalKhususPartTambahanRequest $request,
        Servis $servis,
        PengajuanPartTambahan $pengajuan
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        $this->partTambahanService->batalkanKhusus(
            $servis,
            $pengajuan,
            $request->user(),
            $request->validated('alasan_batal')
        );

        return redirect()
            ->route('admin.servis.batal', $servis)
            ->with('status', 'Servis dibatalkan melalui pembatalan khusus part tambahan.');
    }
}
