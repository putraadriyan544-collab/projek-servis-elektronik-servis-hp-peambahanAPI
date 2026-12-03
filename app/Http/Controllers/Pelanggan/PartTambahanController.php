<?php

namespace App\Http\Controllers\Pelanggan;

use App\Enums\StatusKeputusan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggan\KeputusanPartTambahanPelangganRequest;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Services\PartTambahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PartTambahanController extends Controller
{
    public function __construct(
        private PartTambahanService $partTambahanService
    ) {}

    public function keputusan(
        KeputusanPartTambahanPelangganRequest $request,
        Servis $servis,
        PengajuanPartTambahan $pengajuan
    ): RedirectResponse {
        Gate::authorize('keputusanPelanggan', $servis);

        $this->partTambahanService->keputusanPelanggan(
            $servis,
            $pengajuan,
            StatusKeputusan::from($request->validated('keputusan')),
            $request->user()
        );

        return redirect()
            ->route('pelanggan.servis.persetujuan', $servis)
            ->with('status', 'Keputusan Anda untuk part tambahan berhasil disimpan.');
    }
}
