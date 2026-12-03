<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Platform;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriHpController extends Controller
{
    public function index(Request $request): View
    {
        $platforms = Platform::query()
            ->with(['merks' => fn ($q) => $q->withCount('tipeHps')->orderBy('nama'), 'merks.tipeHps' => fn ($q) => $q->orderBy('nama')])
            ->orderBy('nama')
            ->get();

        $selectedPlatformId = $request->integer('platform_id') ?: $platforms->first()?->id;
        $selectedPlatform = $platforms->firstWhere('id', $selectedPlatformId);
        $merks = $selectedPlatform?->merks ?? collect();

        $selectedMerkId = $request->integer('merk_id') ?: $merks->first()?->id;
        $selectedMerk = $merks->firstWhere('id', $selectedMerkId);
        $tipeHps = $selectedMerk?->tipeHps ?? collect();

        return view('admin.kategori-hp.index', [
            'platforms' => $platforms,
            'selectedPlatform' => $selectedPlatform,
            'merks' => $merks,
            'selectedMerk' => $selectedMerk,
            'tipeHps' => $tipeHps,
        ]);
    }
}
