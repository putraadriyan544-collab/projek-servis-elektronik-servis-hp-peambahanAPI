<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSparepartRequest;
use App\Http\Requests\Admin\UpdateSparepartRequest;
use App\Models\Merk;
use App\Models\MutasiStok;
use App\Models\RiwayatHargaSparepart;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Services\SparepartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function __construct(
        private readonly SparepartService $sparepartService,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $spareparts = Sparepart::query()
            ->with(['tipeHps.merk.platform'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhereHas('tipeHps', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $merks = Merk::query()
            ->with(['platform', 'tipeHps' => fn ($q) => $q->orderBy('nama')])
            ->orderBy('nama')
            ->get();

        $mutasiTerbaru = MutasiStok::query()
            ->with(['sparepart', 'user'])
            ->latest('created_at')
            ->limit(15)
            ->get();

        $riwayatHargaTerbaru = RiwayatHargaSparepart::query()
            ->with(['sparepart', 'user'])
            ->latest('created_at')
            ->limit(15)
            ->get();

        return view('admin.stok-sparepart.index', [
            'spareparts' => $spareparts,
            'merks' => $merks,
            'mutasiTerbaru' => $mutasiTerbaru,
            'riwayatHargaTerbaru' => $riwayatHargaTerbaru,
            'search' => $search,
        ]);
    }

    public function store(StoreSparepartRequest $request): RedirectResponse
    {
        $submitToken = $request->string('_submit_token')->trim()->toString();

        if ($submitToken !== '') {
            $cacheKey = "sparepart_submit_{$request->user()->id}_{$submitToken}";

            if (! Cache::add($cacheKey, true, now()->addMinutes(5))) {
                return redirect()
                    ->route('admin.stok-sparepart.index')
                    ->with('status', 'Sparepart berhasil ditambahkan.');
            }
        }

        $this->sparepartService->create($request->validated(), $request->user());

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Sparepart berhasil ditambahkan.');
    }

    public function update(UpdateSparepartRequest $request, Sparepart $sparepart): RedirectResponse
    {
        $this->sparepartService->update($sparepart, $request->validated(), $request->user());

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Data sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        $sparepart->delete();

        return redirect()
            ->route('admin.stok-sparepart.index')
            ->with('status', 'Sparepart berhasil diarsipkan.');
    }
}
