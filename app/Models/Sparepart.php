<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nama', 'harga_beli', 'harga_jual', 'stok', 'stok_minimum'])]
class Sparepart extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'harga_beli' => 'integer',
            'harga_jual' => 'integer',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
        ];
    }

    public function tipeHps(): BelongsToMany
    {
        return $this->belongsToMany(TipeHp::class, 'sparepart_tipe_hp');
    }

    public function mutasiStoks(): HasMany
    {
        return $this->hasMany(MutasiStok::class)->latest('created_at');
    }
}
