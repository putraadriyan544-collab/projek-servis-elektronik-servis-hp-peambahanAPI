<?php

namespace App\Models;

use App\Enums\StatusKeputusan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'servis_id',
    'teknisi_id',
    'alasan',
    'keputusan_admin',
    'keputusan_pelanggan',
    'diwakilkan_admin',
    'status',
    'alasan_batal',
])]
class PengajuanPartTambahan extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'keputusan_admin' => StatusKeputusan::class,
            'keputusan_pelanggan' => StatusKeputusan::class,
            'diwakilkan_admin' => 'boolean',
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

    public function parts(): HasMany
    {
        return $this->hasMany(ServisPart::class, 'pengajuan_part_tambahan_id');
    }
}
