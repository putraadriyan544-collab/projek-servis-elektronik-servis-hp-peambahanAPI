<?php

namespace App\Models;

use App\Enums\LabelKerusakan;
use App\Enums\StatusStokPart;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'servis_id',
    'servis_part_id',
    'sparepart_id',
    'teknisi_id',
    'jumlah',
    'harga_beli_snapshot',
    'total_kerugian_modal',
    'kronologi',
    'foto_path',
    'label',
    'persen_teknisi_snapshot',
    'persen_layanan_snapshot',
    'nominal_teknisi',
    'nominal_layanan',
    'status_penggantian',
    'dilabeli_oleh_id',
    'dilabeli_at',
])]
class LaporanKerusakan extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_beli_snapshot' => 'integer',
            'total_kerugian_modal' => 'integer',
            'label' => LabelKerusakan::class,
            'persen_teknisi_snapshot' => 'integer',
            'persen_layanan_snapshot' => 'integer',
            'nominal_teknisi' => 'integer',
            'nominal_layanan' => 'integer',
            'status_penggantian' => StatusStokPart::class,
            'dilabeli_at' => 'datetime',
        ];
    }

    public function servis(): BelongsTo
    {
        return $this->belongsTo(Servis::class, 'servis_id');
    }

    public function servisPart(): BelongsTo
    {
        return $this->belongsTo(ServisPart::class, 'servis_part_id');
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function dilabeliOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dilabeli_oleh_id');
    }
}
