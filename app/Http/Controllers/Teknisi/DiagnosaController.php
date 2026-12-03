<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teknisi\StoreDiagnosaRequest;
use App\Models\Servis;
use App\Models\Sparepart;
use App\Services\DiagnosaServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DiagnosaController extends Controller
{
    public function __construct(
        private readonly DiagnosaServisService $diagnosaService,
    ) {}

    public function show(Servis $servis): View
    {
        Gate::authorize('diagnosa', $servis);

        $servis->load(['tipeHp.merk.platform']);

        $spareparts = Sparepart::query()
            ->whereHas('tipeHps', fn ($q) => $q->where('tipe_hps.id', $servis->tipe_hp_id))
            ->orderBy('nama')
            ->get(['id', 'nama', 'harga_jual', 'stok']);

        if ($spareparts->isEmpty()) {
            $spareparts = Sparepart::query()
                ->orderBy('nama')
                ->get(['id', 'nama', 'harga_jual', 'stok']);
        }

        return view('teknisi.servis.diagnosa', [
            'servis' => $servis,
            'spareparts' => $spareparts,
        ]);
    }

    public function store(StoreDiagnosaRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('diagnosa', $servis);

        try {
            $this->diagnosaService->konfirmasiDiagnosa(
                $servis,
                $request->validated(),
                $request->user(),
                $request->file('fotos', []),
            );
        } catch (DomainException $e) {
            return redirect()
                ->route('teknisi.dashboard')
                ->withErrors(['servis' => $e->getMessage()]);
        }

        return redirect()
            ->route('teknisi.dashboard')
            ->with('status', 'Hasil diagnosa berhasil dikonfirmasi dan dikirim ke Persetujuan.');
    }
}
