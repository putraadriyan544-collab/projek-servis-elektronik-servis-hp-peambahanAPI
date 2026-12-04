<?php

namespace App\Http\Controllers\Pelanggan;

use App\Enums\StatusKeputusan;
use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pelanggan\KeputusanPelangganRequest;
use App\Models\PengaturanQris;
use App\Models\RekeningBank;
use App\Models\Servis;
use App\Services\PersetujuanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    public function __construct(
        private readonly PersetujuanServisService $persetujuanService,
    ) {}

    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load([
            'tipeHp.merk.platform',
            'parts',
            'pengajuanPartTambahans' => fn ($q) => $q->with('parts.sparepart')->latest(),
        ]);

        return view('pelanggan.servis.persetujuan', [
            'servis' => $servis,
            'pengajuanAktif' => $servis->pengajuanPartTambahans->first(),
            'qris' => PengaturanQris::query()->first(),
            'rekenings' => RekeningBank::query()->orderBy('id')->get(),
        ]);
    }

    public function store(KeputusanPelangganRequest $request, Servis $servis): RedirectResponse
    {
        $keputusan = StatusKeputusan::from($request->validated('keputusan'));

        if ($keputusan === StatusKeputusan::Tolak) {
            Gate::authorize('batalPelanggan', $servis);
        } else {
            Gate::authorize('keputusanPelanggan', $servis);
        }

        try {
            $updated = $this->persetujuanService->keputusanPelanggan(
                $servis,
                $keputusan,
                $request->user(),
                $request->validated('alasan_batal'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['servis' => $e->getMessage()]);
        }

        if ($updated->tahap === TahapServis::Batal) {
            return redirect()
                ->route('pelanggan.servis.batal', $updated)
                ->with('status', 'Servis telah dibatalkan.');
        }

        return redirect()
            ->route('pelanggan.servis.persetujuan', $updated)
            ->with('status', 'Persetujuan Anda telah dicatat.');
    }
}
