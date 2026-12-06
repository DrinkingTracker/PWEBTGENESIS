<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penanaman extends Model
{
    protected $table = 'penanaman';

    protected $fillable = ['donasi_id', 'admin_id', 'tanggal_tanam', 'status', 'progres', 'catatan'];

    /**
     * Daftar status penanaman beserta labelnya.
     *
     * @var array<string, string>
     */
    public const STATUS = [
        'ditanam' => 'Ditanam',
        'pemantauan' => 'Pemantauan',
        'selesai' => 'Selesai',
    ];

    protected function casts(): array
    {
        return ['tanggal_tanam' => 'date'];
    }

    public function donasi(): BelongsTo
    {
        return $this->belongsTo(Donasi::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Foto dokumentasi kegiatan penanaman.
     */
    public function portofolio(): HasMany
    {
        return $this->hasMany(Portofolio::class)->orderByDesc('tanggal_update');
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status];
    }
}
