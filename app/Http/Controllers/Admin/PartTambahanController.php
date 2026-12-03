<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusKeputusan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KeputusanPartTambahanAdminRequest;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Services\PartTambahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PartTambahanController extends Controller
{
    public function __construct(
        private PartTambahanService $partTambahanService
    ) {}

    public function show(Servis $servis): View
    {
        Gate::authorize('kelolaAdmin', $servis);

        $servis->load([
            'pelanggan',
            'teknisi',
            'tipeHp.merk.platform',
            'parts.sparepart',
            'pengajuanPartTambahans' => fn ($q) => $q->with('parts.sparepart')->latest(),
        ]);

        return view('admin.servis.part-tambahan', [
            'servis' => $servis,
            'pengajuanAktif' => $servis->pengajuanPartTambahans->first(),
        ]);
    }

    public function keputusan(
        KeputusanPartTambahanAdminRequest $request,
        Servis $servis,
        PengajuanPartTambahan $pengajuan
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        $this->partTambahanService->keputusanAdmin(
            $servis,
            $pengajuan,
            StatusKeputusan::from($request->validated('keputusan'))
        );

        return redirect()
            ->route('admin.servis.part-tambahan', $servis)
            ->with('status', 'Keputusan admin untuk part tambahan berhasil disimpan.');
    }

    public function wakili(Servis $servis, PengajuanPartTambahan $pengajuan): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        $this->partTambahanService->wakiliPelanggan($servis, $pengajuan);

        return redirect()
            ->route('admin.servis.part-tambahan', $servis)
            ->with('status', 'Persetujuan pelanggan untuk part tambahan diwakilkan oleh admin.');
    }

    public function keluarkanStok(
        Request $request,
        Servis $servis,
        ServisPart $part
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        $this->partTambahanService->keluarkanStokPartTambahan($servis, $part, $request->user());

        return redirect()
            ->route('admin.servis.part-tambahan', $servis)
            ->with('status', 'Stok part tambahan berhasil dikeluarkan.');
    }

    public function lanjut(
        Request $request,
        Servis $servis,
        PengajuanPartTambahan $pengajuan
    ): RedirectResponse {
        Gate::authorize('kelolaAdmin', $servis);

        $this->partTambahanService->lanjutPerbaikan($servis, $pengajuan, $request->user());

        return redirect()
            ->route('admin.servis.perbaikan-qc', $servis)
            ->with('status', 'Servis kembali dilanjutkan ke tahap Perbaikan.');
    }
}
