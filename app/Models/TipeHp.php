<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['merk_id', 'nama'])]
class TipeHp extends Model
{
    use HasFactory;

    public function merk(): BelongsTo
    {
        return $this->belongsTo(Merk::class);
    }

    public function spareparts(): BelongsToMany
    {
        return $this->belongsToMany(Sparepart::class, 'sparepart_tipe_hp');
    }

    public function servis(): HasMany
    {
        return $this->hasMany(Servis::class, 'tipe_hp_id');
    }
}
