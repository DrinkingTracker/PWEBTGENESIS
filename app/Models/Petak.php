<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Petak = "slot" penanaman pada peta lahan, contoh kode A1, B2.
 */
class Petak extends Model
{
    protected $table = 'petak';

    protected $fillable = ['lahan_id', 'kode', 'baris', 'kolom', 'blok', 'status'];

    public function lahan(): BelongsTo
    {
        return $this->belongsTo(Lahan::class);
    }

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class);
    }

    public function isTersedia(): bool
    {
        return $this->status === 'tersedia';
    }
}
