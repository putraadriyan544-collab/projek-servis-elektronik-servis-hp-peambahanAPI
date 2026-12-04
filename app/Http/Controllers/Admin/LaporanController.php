<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LaporanKeuanganService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(
        private readonly LaporanKeuanganService $laporanKeuanganService,
    ) {}

    public function index(Request $request): View
    {
        $dari = $request->string('dari')->toString() ?: null;
        $sampai = $request->string('sampai')->toString() ?: null;

        return view('admin.laporan.index', [
            ...$this->laporanKeuanganService->laporanAdmin($dari, $sampai),
            'dari' => $dari,
            'sampai' => $sampai,
        ]);
    }

    public function cetak(Request $request): View
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        $dari = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;

        return view('admin.laporan.cetak', [
            ...$this->laporanKeuanganService->laporanPendapatanCetak($dari, $sampai),
            'dari' => $dari,
            'sampai' => $sampai,
            'dicetakOleh' => $request->user(),
        ]);
    }
}
