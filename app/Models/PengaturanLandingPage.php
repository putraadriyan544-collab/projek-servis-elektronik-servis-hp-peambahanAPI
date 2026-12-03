<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'instagram_url',
    'tiktok_url',
    'whatsapp_url',
    'nomor_telepon',
    'alamat_workshop',
    'hari_buka',
    'jam_buka',
    'hari_tutup',
    'jam_tutup',
    'updated_by',
])]
class PengaturanLandingPage extends Model
{
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
