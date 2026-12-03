<?php

namespace App\Http\Controllers\Teknisi;

use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function index(Request $request): View
    {
        $teknisiId = $request->user()->id;
        $search = $request->string('q')->trim()->toString();
        $tahap = $request->string('tahap')->trim()->toString();

        $tugas = Servis::query()
            ->with(['tipeHp.merk.platform'])
            ->where('teknisi_id', $teknisiId)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode_service', 'like', "%{$search}%")
                        ->orWhereHas('tipeHp', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($tahap !== '' && TahapServis::tryFrom($tahap) !== null, function ($query) use ($tahap): void {
                $query->where('tahap', $tahap);
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $countsByTahap = Servis::query()
            ->where('teknisi_id', $teknisiId)
            ->selectRaw('tahap, COUNT(*) as total')
            ->groupBy('tahap')
            ->pluck('total', 'tahap');

        $totalSemua = (int) $countsByTahap->sum();

        return view('teknisi.dashboard', [
            'tugas' => $tugas,
            'search' => $search,
            'tahapFilter' => $tahap,
            'tahaps' => TahapServis::cases(),
            'countsByTahap' => $countsByTahap,
            'totalSemua' => $totalSemua,
        ]);
    }
}
