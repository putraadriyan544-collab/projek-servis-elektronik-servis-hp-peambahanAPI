<?php

namespace App\Http\Controllers\Teknisi;

use App\Enums\HasilQc;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teknisi\StoreQcRequest;
use App\Models\Servis;
use App\Services\PenyerahanServisService;
use App\Services\QcServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class QcController extends Controller
{
    public function __construct(
        private readonly QcServisService $qcServisService,
        private readonly PenyerahanServisService $penyerahanServisService,
    ) {}

    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load([
            'pelanggan',
            'tipeHp.merk.platform',
            'parts' => fn ($q) => $q->where('status_persetujuan', 'disetujui'),
            'qcRiwayats.teknisi',
        ]);

        return view('teknisi.servis.qc-penyerahan', [
            'servis' => $servis,
            'ringkasan' => $this->penyerahanServisService->hitungRingkasanTagihan($servis),
        ]);
    }

    public function store(StoreQcRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('qc', $servis);

        try {
            $hasil = HasilQc::from($request->validated('hasil'));
            $this->qcServisService->prosesQc(
                $servis,
                $request->user(),
                $hasil,
                $request->validated('catatan'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['qc' => $e->getMessage()]);
        }

        if ($hasil === HasilQc::Gagal) {
            return redirect()
                ->route('teknisi.servis.perbaikan', $servis)
                ->with('status', 'Hasil QC gagal. Servis dikembalikan ke tahap Perbaikan.');
        }

        return redirect()
            ->route('teknisi.servis.qc-penyerahan', $servis)
            ->with('status', 'Unit lolos QC dan dipindahkan ke tahap Penyerahan Unit.');
    }
}
