<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SelesaikanServisRequest;
use App\Http\Requests\Admin\StorePelunasanRequest;
use App\Models\Servis;
use App\Services\PenyerahanServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PenyerahanController extends Controller
{
    public function __construct(
        private readonly PenyerahanServisService $penyerahanServisService,
    ) {}

    public function show(Servis $servis): View
    {
        Gate::authorize('kelolaAdmin', $servis);

        $servis->load([
            'pelanggan',
            'teknisi',
            'tipeHp.merk.platform',
            'parts' => fn ($q) => $q->where('status_persetujuan', 'disetujui'),
            'pembayarans.dicatatOleh',
            'qcRiwayats.teknisi',
        ]);

        return view('admin.servis.penyerahan', [
            'servis' => $servis,
            'ringkasan' => $this->penyerahanServisService->hitungRingkasanTagihan($servis),
            'metodes' => MetodePembayaran::cases(),
        ]);
    }

    public function strukSelesai(Servis $servis): View
    {
        Gate::authorize('kelolaAdmin', $servis);

        abort_unless(
            $servis->tahap === TahapServis::Selesai && $servis->status_pembayaran === StatusPembayaran::Lunas,
            403,
            'Struk hanya dapat dicetak untuk servis yang sudah Selesai dan Lunas.'
        );

        $servis->load([
            'pelanggan',
            'teknisi',
            'tipeHp.merk.platform',
            'parts' => fn ($q) => $q->where('status_persetujuan', 'disetujui'),
            'pembayarans.dicatatOleh',
        ]);

        return view('admin.servis.struk-selesai', [
            'servis' => $servis,
            'ringkasan' => $this->penyerahanServisService->hitungRingkasanTagihan($servis),
            'dicetakOleh' => auth()->user()?->name ?? 'Admin',
        ]);
    }

    public function pelunasan(StorePelunasanRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->penyerahanServisService->catatPelunasan(
                $servis,
                $request->user(),
                (int) $request->validated('nominal'),
                MetodePembayaran::from($request->validated('metode')),
                $request->validated('catatan'),
            );
        } catch (DomainException $e) {
            return back()->withErrors(['pelunasan' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.penyerahan', $servis)
            ->with('status', 'Pelunasan berhasil dicatat. Status pembayaran kini Lunas.');
    }

    public function selesai(SelesaikanServisRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        try {
            $this->penyerahanServisService->selesaikanServis($servis, $request->user());
        } catch (DomainException $e) {
            return back()->withErrors(['selesai' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.penyerahan', $servis)
            ->with('status', 'Servis telah ditandai Selesai dan garansi resmi dimulai.');
    }
}
