<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'sparepart_id',
    'harga_beli_lama',
    'harga_beli_baru',
    'harga_jual_lama',
    'harga_jual_baru',
    'user_id',
    'catatan',
    'created_at',
])]
class RiwayatHargaSparepart extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'harga_beli_lama' => 'integer',
            'harga_beli_baru' => 'integer',
            'harga_jual_lama' => 'integer',
            'harga_jual_baru' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
