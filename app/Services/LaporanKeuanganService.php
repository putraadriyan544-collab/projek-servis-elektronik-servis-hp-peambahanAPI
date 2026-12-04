<?php

namespace App\Services;

use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class LaporanKeuanganService
{
    /**
     * @return array<string, mixed>
     */
    public function laporanAdmin(?string $dari = null, ?string $sampai = null): array
    {
        $start = $dari ? Carbon::parse($dari)->startOfDay() : null;
        $end = $sampai ? Carbon::parse($sampai)->endOfDay() : null;

        $servisKeuangan = Servis::query()
            ->with(['pelanggan', 'teknisi', 'tipeHp.merk'])
            ->whereNotNull('keuangan_dibekukan_at')
            ->when($start, fn ($q) => $q->where('keuangan_dibekukan_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('keuangan_dibekukan_at', '<=', $end))
            ->orderByDesc('keuangan_dibekukan_at')
            ->get();

        $servisSelesai = $servisKeuangan->where('tahap', TahapServis::Selesai)->values();

        $kerusakan = LaporanKerusakan::query()
            ->with(['servis', 'sparepart', 'teknisi'])
            ->when($start, fn ($q) => $q->where('created_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('created_at', '<=', $end))
            ->latest()
            ->get();

        $servisBatal = Servis::query()
            ->with(['pelanggan', 'teknisi', 'tipeHp.merk', 'pembayarans'])
            ->where('tahap', TahapServis::Batal)
            ->when($start, fn ($q) => $q->where('updated_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('updated_at', '<=', $end))
            ->latest('updated_at')
            ->get();

        $rekapTeknisi = User::role('teknisi')
            ->orderBy('name')
            ->get()
            ->map(function (User $teknisi) use ($servisKeuangan): array {
                $milik = $servisKeuangan->where('teknisi_id', $teknisi->id);

                return [
                    'teknisi' => $teknisi,
                    'jumlah_servis' => $milik->where('tahap', TahapServis::Selesai)->count(),
                    'komisi_bruto' => (int) $milik->sum('komisi_teknisi_bruto'),
                    'tanggungan_kerusakan' => (int) $milik->sum('tanggungan_kerusakan_teknisi'),
                    'potongan_sisa_lama' => (int) $milik->sum('potongan_sisa_lama'),
                    'komisi_diterima' => (int) $milik->sum('komisi_teknisi_diterima'),
                    'sisa_potongan_saat_ini' => (int) $teknisi->sisa_potongan,
                ];
            });

        $ringkasan = [
            'total_selisih_part' => (int) $servisSelesai->sum(
                fn (Servis $s): int => (int) $s->total_part_jual - (int) $s->total_part_modal
            ),
            'total_jasa_layanan' => (int) $servisSelesai->sum(
                fn (Servis $s): int => (int) $s->biaya_jasa - (int) $s->komisi_teknisi_bruto
            ),
            'total_biaya_diagnosa_layanan' => (int) $servisKeuangan
                ->where('tahap', TahapServis::Batal)
                ->where('dibatalkan_oleh', 'pelanggan')
                ->where('status_pembayaran', StatusPembayaran::Lunas)
                ->sum('hasil_layanan'),
            'total_kerugian_layanan' => (int) $servisKeuangan->sum('tanggungan_kerusakan_layanan'),
            'total_hasil_layanan' => (int) $servisKeuangan->sum('hasil_layanan'),
            'total_komisi_teknisi_diterima' => (int) $servisKeuangan->sum('komisi_teknisi_diterima'),
            'total_kerugian_modal' => (int) $kerusakan->sum('total_kerugian_modal'),
        ];

        return [
            'ringkasan' => $ringkasan,
            'servisSelesai' => $servisSelesai,
            'servisKeuangan' => $servisKeuangan,
            'kerusakan' => $kerusakan,
            'servisBatal' => $servisBatal,
            'rekapTeknisi' => $rekapTeknisi,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function laporanTeknisi(User $teknisi, ?string $dari = null, ?string $sampai = null): array
    {
        $start = $dari ? Carbon::parse($dari)->startOfDay() : null;
        $end = $sampai ? Carbon::parse($sampai)->endOfDay() : null;

        /** @var Collection<int, Servis> $riwayatKeuangan */
        $riwayatKeuangan = Servis::query()
            ->with(['pelanggan', 'tipeHp.merk'])
            ->where('teknisi_id', $teknisi->id)
            ->whereNotNull('keuangan_dibekukan_at')
            ->when($start, fn ($q) => $q->where('keuangan_dibekukan_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('keuangan_dibekukan_at', '<=', $end))
            ->orderByDesc('keuangan_dibekukan_at')
            ->get();

        $kerusakan = LaporanKerusakan::query()
            ->with(['servis', 'sparepart'])
            ->where('teknisi_id', $teknisi->id)
            ->when($start, fn ($q) => $q->where('created_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('created_at', '<=', $end))
            ->latest()
            ->get();

        $ringkasan = [
            'total_komisi_bruto' => (int) $riwayatKeuangan->sum('komisi_teknisi_bruto'),
            'total_tanggungan_kerusakan' => (int) $riwayatKeuangan->sum('tanggungan_kerusakan_teknisi'),
            'total_potongan_sisa_lama' => (int) $riwayatKeuangan->sum('potongan_sisa_lama'),
            'total_komisi_diterima' => (int) $riwayatKeuangan->sum('komisi_teknisi_diterima'),
            'sisa_potongan_saat_ini' => (int) $teknisi->sisa_potongan,
        ];

        return [
            'ringkasan' => $ringkasan,
            'riwayatKeuangan' => $riwayatKeuangan,
            'kerusakan' => $kerusakan,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function laporanPendapatanCetak(?string $dari = null, ?string $sampai = null): array
    {
        $start = $dari ? Carbon::parse($dari)->startOfDay() : null;
        $end = $sampai ? Carbon::parse($sampai)->endOfDay() : null;

        /** @var Collection<int, Servis> $items */
        $items = Servis::query()
            ->with([
                'pelanggan',
                'teknisi',
                'tipeHp.merk',
                'parts' => fn ($q) => $q->where('status_persetujuan', 'disetujui')->orderBy('id'),
                'laporanKerusakans.sparepart',
            ])
            ->whereNotNull('keuangan_dibekukan_at')
            ->when($start, fn ($q) => $q->where('keuangan_dibekukan_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('keuangan_dibekukan_at', '<=', $end))
            ->orderBy('keuangan_dibekukan_at')
            ->get();

        $totals = [
            'jumlah_servis' => $items->count(),
            'jumlah_selesai' => $items->where('tahap', TahapServis::Selesai)->count(),
            'jumlah_batal' => $items->where('tahap', TahapServis::Batal)->count(),
            'keuntungan_layanan' => (int) $items->sum('hasil_layanan'),
            'keuntungan_teknisi' => (int) $items->sum('komisi_teknisi_diterima'),
            'kerugian_teknisi' => (int) $items->sum('tanggungan_kerusakan_teknisi'),
            'kerugian_layanan' => (int) $items->sum('tanggungan_kerusakan_layanan'),
        ];

        return [
            'items' => $items,
            'totals' => $totals,
        ];
    }
}
