<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'persentase_jasa',
    'komisi_teknisi',
    'komisi_layanan',
    'kr_teknisi',
    'kr_layanan',
    'kb_teknisi',
    'kb_layanan',
    'kk_teknisi',
    'kk_layanan',
    'updated_by',
])]
class PengaturanPersentase extends Model
{
    protected function casts(): array
    {
        return [
            'persentase_jasa' => 'integer',
            'komisi_teknisi' => 'integer',
            'komisi_layanan' => 'integer',
            'kr_teknisi' => 'integer',
            'kr_layanan' => 'integer',
            'kb_teknisi' => 'integer',
            'kb_layanan' => 'integer',
            'kk_teknisi' => 'integer',
            'kk_layanan' => 'integer',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
