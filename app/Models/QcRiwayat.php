<?php

namespace App\Models;

use App\Enums\HasilQc;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['servis_id', 'teknisi_id', 'hasil', 'catatan', 'diperiksa_at', 'created_at'])]
class QcRiwayat extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'hasil' => HasilQc::class,
            'diperiksa_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function servis(): BelongsTo
    {
        return $this->belongsTo(Servis::class, 'servis_id');
    }

    public function teknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }
}
