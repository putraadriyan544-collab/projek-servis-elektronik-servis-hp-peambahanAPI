<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetodePembayaran;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Http\Controllers\Controller;
use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PersetujuanController extends Controller
{
    public function show(Servis $servis): View
    {
        Gate::authorize('view', $servis);

        $servis->load(['pelanggan', 'teknisi', 'tipeHp.merk.platform', 'parts.sparepart', 'pembayarans']);

        $totalPartJual = $servis->parts
            ->where('status_persetujuan', '!=', 'ditolak')
            ->sum(fn ($p) => $p->harga_jual_snapshot * $p->jumlah);

        $menungguSparepart = $servis->parts
            ->where('status_persetujuan', '!=', 'ditolak')
            ->contains(fn ($p) => in_array($p->status_stok, [StatusStokPart::BelumDikeluarkan, StatusStokPart::Dikembalikan], true) && ($p->sparepart?->stok ?? 0) < $p->jumlah);

        $semuaPartKeluar = $servis->parts
            ->where('status_persetujuan', '!=', 'ditolak')
            ->every(fn ($p) => $p->status_stok === StatusStokPart::SudahDikeluarkan);

        $dpTerpenuhi = ! $servis->wajib_dp || $servis->status_pembayaran === StatusPembayaran::Dp;

        $siapMulaiPerbaikan = $servis->keputusan_admin === StatusKeputusan::Setuju
            && $servis->keputusan_pelanggan === StatusKeputusan::Setuju
            && $dpTerpenuhi
            && $semuaPartKeluar
            && $servis->parts->isNotEmpty();

        return view('admin.servis.persetujuan', [
            'servis' => $servis,
            'totalPartJual' => $totalPartJual,
            'menungguSparepart' => $menungguSparepart,
            'siapMulaiPerbaikan' => $siapMulaiPerbaikan,
            'metodes' => MetodePembayaran::cases(),
        ]);
    }
}
