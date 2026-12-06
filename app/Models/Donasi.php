<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Donasi extends Model
{
    protected $table = 'donasi';

    protected $fillable = [
        'user_id',
        'petak_id',
        'nama_donatur',
        'jumlah_pohon',
        'total_biaya',
        'pesan',
        'tanggal_donasi',
    ];

    protected function casts(): array
    {
        return [
            'total_biaya' => 'decimal:2',
            'tanggal_donasi' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function petak(): BelongsTo
    {
        return $this->belongsTo(Petak::class);
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function penanaman(): HasOne
    {
        return $this->hasOne(Penanaman::class);
    }

    /**
     * Status donasi yang ditampilkan ke pengguna,
     * digabung dari status pembayaran dan status penanaman.
     */
    public function statusLabel(): string
    {
        if ($this->penanaman !== null) {
            return $this->penanaman->labelStatus();
        }

        if ($this->pembayaran === null) {
            return 'Belum Dibayar';
        }

        if ($this->pembayaran->status === 'disetujui') {
            return 'Terverifikasi';
        }

        if ($this->pembayaran->status === 'ditolak') {
            return 'Ditolak';
        }

        return 'Menunggu Verifikasi';
    }

    /**
     * Kelas CSS untuk badge status (lihat .Badge di global.css).
     */
    public function statusKelas(): string
    {
        $label = $this->statusLabel();

        if ($label === 'Ditolak') {
            return 'Badge--merah';
        }

        if ($label === 'Menunggu Verifikasi' || $label === 'Belum Dibayar') {
            return 'Badge--kuning';
        }

        return 'Badge--hijau';
    }

    /**
     * Tahap pada timeline pemantauan:
     * 0 = menunggu verifikasi, 1 = donasi terverifikasi,
     * 2 = penanaman dilakukan, 3 = pemantauan berkala / selesai.
     */
    public function tahapPemantauan(): int
    {
        if ($this->penanaman !== null) {
            if ($this->penanaman->status === 'ditanam') {
                return 2;
            }

            return 3;
        }

        if ($this->pembayaran !== null && $this->pembayaran->status === 'disetujui') {
            return 1;
        }

        return 0;
    }

    /**
     * Donasi hanya boleh dibatalkan selama pembayarannya belum diverifikasi.
     */
    public function bisaDibatalkan(): bool
    {
        if ($this->pembayaran === null) {
            return true;
        }

        return $this->pembayaran->status === 'menunggu';
    }
}
