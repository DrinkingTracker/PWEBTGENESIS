<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'donasi_id',
        'metode_pembayaran_id',
        'jumlah',
        'bukti_pembayaran',
        'status',
        'diverifikasi_oleh',
        'diverifikasi_pada',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function donasi(): BelongsTo
    {
        return $this->belongsTo(Donasi::class);
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(MetodePembayaran::class);
    }

    /**
     * Admin yang memverifikasi bukti pembayaran.
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'diverifikasi_oleh');
    }

    public function labelStatus(): string
    {
        if ($this->status === 'disetujui') {
            return 'Disetujui';
        }

        if ($this->status === 'ditolak') {
            return 'Ditolak';
        }

        return 'Menunggu';
    }

    public function kelasStatus(): string
    {
        if ($this->status === 'disetujui') {
            return 'Badge--hijau';
        }

        if ($this->status === 'ditolak') {
            return 'Badge--merah';
        }

        return 'Badge--kuning';
    }
}
