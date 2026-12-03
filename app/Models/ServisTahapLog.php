<?php

namespace App\Models;

use App\Enums\TahapServis;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['servis_id', 'dari_tahap', 'ke_tahap', 'user_id', 'catatan', 'created_at'])]
class ServisTahapLog extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'dari_tahap' => TahapServis::class,
            'ke_tahap' => TahapServis::class,
            'created_at' => 'datetime',
        ];
    }

    public function servis(): BelongsTo
    {
        return $this->belongsTo(Servis::class, 'servis_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
