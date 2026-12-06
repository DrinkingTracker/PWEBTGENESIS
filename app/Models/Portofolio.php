<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dokumentasi foto kegiatan penanaman.
 */
class Portofolio extends Model
{
    protected $table = 'portofolio';

    protected $fillable = ['penanaman_id', 'admin_id', 'judul', 'deskripsi', 'foto', 'tanggal_update'];

    protected function casts(): array
    {
        return ['tanggal_update' => 'date'];
    }

    public function penanaman(): BelongsTo
    {
        return $this->belongsTo(Penanaman::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }
}
