<?php

namespace App\Models;

use App\Enums\StatusStokPart;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'servis_id',
    'pengajuan_part_tambahan_id',
    'sparepart_id',
    'nama_part_snapshot',
    'harga_beli_snapshot',
    'harga_jual_snapshot',
    'jumlah',
    'is_tambahan',
    'status_persetujuan',
    'status_stok',
])]
class ServisPart extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'harga_beli_snapshot' => 'integer',
            'harga_jual_snapshot' => 'integer',
            'jumlah' => 'integer',
            'is_tambahan' => 'boolean',
            'status_stok' => StatusStokPart::class,
        ];
    }

    public function servis(): BelongsTo
    {
        return $this->belongsTo(Servis::class, 'servis_id');
    }

    public function pengajuanPartTambahan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPartTambahan::class, 'pengajuan_part_tambahan_id');
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }
}
