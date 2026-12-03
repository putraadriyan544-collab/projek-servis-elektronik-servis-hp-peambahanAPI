<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\Sparepart;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $keuntunganLayanan = (int) Servis::query()
            ->whereNotNull('keuangan_dibekukan_at')
            ->sum('hasil_layanan');

        $kerugianKerusakan = (int) LaporanKerusakan::query()
            ->sum('nominal_layanan');

        $counts = Servis::query()
            ->selectRaw('tahap, COUNT(*) as total')
            ->groupBy('tahap')
            ->pluck('total', 'tahap');

        $tahapAktif = [
            TahapServis::Diagnosa->value,
            TahapServis::Persetujuan->value,
            TahapServis::Perbaikan->value,
            TahapServis::Qc->value,
            TahapServis::Penyerahan->value,
        ];

        $totalServisAktif = 0;
        foreach ($tahapAktif as $tahap) {
            $totalServisAktif += (int) ($counts[$tahap] ?? 0);
        }

        $servisPerluTindakan = Servis::query()
            ->with(['pelanggan', 'tipeHp.merk'])
            ->whereIn('tahap', $tahapAktif)
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $stokMenipis = Sparepart::query()
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'keuntunganLayanan' => $keuntunganLayanan,
            'kerugianKerusakan' => $kerugianKerusakan,
            'totalServisAktif' => $totalServisAktif,
            'counts' => $counts,
            'servisPerluTindakan' => $servisPerluTindakan,
            'stokMenipis' => $stokMenipis,
        ]);
    }
}
