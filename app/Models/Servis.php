<?php

namespace App\Models;

use App\Enums\KategoriServis;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'kode_service',
    'pelanggan_id',
    'teknisi_id',
    'admin_penerima_id',
    'tipe_hp_id',
    'kategori',
    'keluhan',
    'kondisi_awal',
    'foto_awal_path',
    'catatan_admin',
    'estimasi_diagnosa_at',
    'estimasi_perbaikan_at',
    'estimasi_nominal',
    'tahap',
    'status_pembayaran',
    'sedang_part_tambahan',
    'deskripsi_diagnosa',
    'foto_diagnosa_paths',
    'wajib_dp',
    'nominal_dp',
    'ada_biaya_diagnosa',
    'biaya_diagnosa',
    'garansi_nilai',
    'garansi_satuan',
    'garansi_mulai_at',
    'keputusan_admin',
    'keputusan_pelanggan',
    'diwakilkan_admin',
    'alasan_batal',
    'dibatalkan_oleh',
    'persentase_jasa_snapshot',
    'komisi_teknisi_snapshot',
    'komisi_layanan_snapshot',
    'kr_teknisi_snapshot',
    'kr_layanan_snapshot',
    'kb_teknisi_snapshot',
    'kb_layanan_snapshot',
    'kk_teknisi_snapshot',
    'kk_layanan_snapshot',
    'total_part_jual',
    'total_part_modal',
    'biaya_jasa',
    'total_tagihan',
    'komisi_teknisi_bruto',
    'tanggungan_kerusakan_teknisi',
    'potongan_sisa_lama',
    'komisi_teknisi_diterima',
    'sisa_potongan_baru',
    'tanggungan_kerusakan_layanan',
    'hasil_layanan',
    'keuangan_dibekukan_at',
    'alasan_hapus',
    'dihapus_oleh_id',
])]
class Servis extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'servis';

    protected function casts(): array
    {
        return [
            'kategori' => KategoriServis::class,
            'tahap' => TahapServis::class,
            'status_pembayaran' => StatusPembayaran::class,
            'keputusan_admin' => StatusKeputusan::class,
            'keputusan_pelanggan' => StatusKeputusan::class,
            'sedang_part_tambahan' => 'boolean',
            'foto_diagnosa_paths' => 'array',
            'wajib_dp' => 'boolean',
            'nominal_dp' => 'integer',
            'ada_biaya_diagnosa' => 'boolean',
            'biaya_diagnosa' => 'integer',
            'garansi_nilai' => 'integer',
            'garansi_mulai_at' => 'datetime',
            'diwakilkan_admin' => 'boolean',
            'estimasi_diagnosa_at' => 'date',
            'estimasi_perbaikan_at' => 'date',
            'persentase_jasa_snapshot' => 'integer',
            'komisi_teknisi_snapshot' => 'integer',
            'komisi_layanan_snapshot' => 'integer',
            'kr_teknisi_snapshot' => 'integer',
            'kr_layanan_snapshot' => 'integer',
            'kb_teknisi_snapshot' => 'integer',
            'kb_layanan_snapshot' => 'integer',
            'kk_teknisi_snapshot' => 'integer',
            'kk_layanan_snapshot' => 'integer',
            'total_part_jual' => 'integer',
            'total_part_modal' => 'integer',
            'biaya_jasa' => 'integer',
            'total_tagihan' => 'integer',
            'komisi_teknisi_bruto' => 'integer',
            'tanggungan_kerusakan_teknisi' => 'integer',
            'potongan_sisa_lama' => 'integer',
            'komisi_teknisi_diterima' => 'integer',
            'sisa_potongan_baru' => 'integer',
            'tanggungan_kerusakan_layanan' => 'integer',
            'hasil_layanan' => 'integer',
            'keuangan_dibekukan_at' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function adminPenerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_penerima_id');
    }

    public function dihapusOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dihapus_oleh_id');
    }

    public function tipeHp(): BelongsTo
    {
        return $this->belongsTo(TipeHp::class, 'tipe_hp_id');
    }

    public function parts(): HasMany
    {
        return $this->hasMany(ServisPart::class, 'servis_id');
    }

    public function pengajuanPartTambahans(): HasMany
    {
        return $this->hasMany(PengajuanPartTambahan::class, 'servis_id');
    }

    public function pembayarans(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'servis_id');
    }

    public function laporanKerusakans(): HasMany
    {
        return $this->hasMany(LaporanKerusakan::class, 'servis_id');
    }

    public function qcRiwayats(): HasMany
    {
        return $this->hasMany(QcRiwayat::class, 'servis_id');
    }

    public function tahapLogs(): HasMany
    {
        return $this->hasMany(ServisTahapLog::class, 'servis_id');
    }

    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(MutasiStok::class, 'servis_id');
    }
}
