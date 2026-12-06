<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';

    protected $fillable = ['nama', 'tipe', 'nomor_tujuan', 'atas_nama', 'instruksi', 'aktif'];

    /**
     * Daftar tipe metode pembayaran beserta labelnya.
     *
     * @var array<string, string>
     */
    public const TIPE = [
        'transfer_bank' => 'Transfer Bank',
        'e_wallet' => 'E-Wallet',
        'qris' => 'QRIS',
        'virtual_account' => 'Virtual Account',
    ];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function labelTipe(): string
    {
        return self::TIPE[$this->tipe];
    }

    /**
     * Nama file ikon sesuai tipe pembayaran.
     */
    public function ikon(): string
    {
        if ($this->tipe === 'transfer_bank') {
            return 'donasi/account_balance';
        }

        if ($this->tipe === 'e_wallet') {
            return 'donasi/account_balance_wallet';
        }

        if ($this->tipe === 'qris') {
            return 'donasi/qr_code_2';
        }

        return 'donasi/credit_card';
    }
}
