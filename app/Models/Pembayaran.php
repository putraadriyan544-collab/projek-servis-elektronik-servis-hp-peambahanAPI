<?php

namespace App\Models;

use App\Enums\JenisPembayaran;
use App\Enums\MetodePembayaran;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['servis_id', 'jenis', 'nominal', 'metode', 'dicatat_oleh_id', 'catatan', 'dibayar_at'])]
class Pembayaran extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'jenis' => JenisPembayaran::class,
            'metode' => MetodePembayaran::class,
            'nominal' => 'integer',
            'dibayar_at' => 'datetime',
        ];
    }

    public function servis(): BelongsTo
    {
        return $this->belongsTo(Servis::class, 'servis_id');
    }

    public function dicatatOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh_id');
    }
}
