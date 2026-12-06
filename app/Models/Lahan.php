<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Lahan extends Model
{
    protected $table = 'lahan';

    protected $fillable = [
        'kode',
        'nama',
        'lokasi',
        'provinsi',
        'luas_hektare',
        'deskripsi',
        'kondisi',
        'harga_per_pohon',
        'foto',
        'status',
    ];

    /**
     * Nama provinsi, harus sama dengan atribut name di public/localassets/peta.svg
     * agar provinsi bisa diwarnai di peta.
     *
     * @var array<int, string>
     */
    public const DAFTAR_PROVINSI = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Kepulauan Riau', 'Jambi',
        'Sumatera Selatan', 'Kepulauan Bangka Belitung', 'Bengkulu', 'Lampung',
        'DKI Jakarta', 'Banten', 'Jawa Barat', 'Jawa Tengah', 'Yogyakarta', 'Jawa Timur',
        'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Gorontalo', 'Sulawesi Tengah', 'Sulawesi Barat', 'Sulawesi Selatan', 'Sulawesi Tenggara',
        'Maluku', 'Maluku Utara', 'Papua Barat', 'Papua',
    ];

    protected function casts(): array
    {
        return [
            'luas_hektare' => 'decimal:2',
            'harga_per_pohon' => 'decimal:2',
        ];
    }

    /**
     * Slot penanaman yang ada di lahan ini.
     */
    public function petak(): HasMany
    {
        return $this->hasMany(Petak::class)->orderBy('baris')->orderBy('kolom');
    }

    /**
     * Foto galeri lahan.
     */
    public function fotoGaleri(): HasMany
    {
        return $this->hasMany(FotoLahan::class);
    }

    /**
     * Semua donasi di lahan ini (lewat tabel petak).
     */
    public function donasi(): HasManyThrough
    {
        return $this->hasManyThrough(Donasi::class, Petak::class);
    }

    /**
     * Persentase slot yang sudah terisi pohon (0 - 100).
     */
    public function persenTerisi(): int
    {
        $jumlahSlot = $this->petak->count();

        if ($jumlahSlot === 0) {
            return 0;
        }

        $jumlahTerisi = $this->petak->where('status', 'terisi')->count();

        return (int) round($jumlahTerisi / $jumlahSlot * 100);
    }

    /**
     * Jumlah slot yang masih bisa dipilih donatur.
     */
    public function jumlahSlotTersedia(): int
    {
        return $this->petak->where('status', 'tersedia')->count();
    }

    /**
     * Buat slot berbentuk grid. Baris memakai huruf (A, B, C, ...) dan kolom memakai angka,
     * sehingga kodenya menjadi A1, A2, B1, dan seterusnya. Slot yang sudah ada tidak dibuat ulang.
     *
     * @return int jumlah slot baru yang dibuat
     */
    public function buatSlot(int $jumlahBaris, int $jumlahKolom): int
    {
        $jumlahDibuat = 0;

        for ($nomorBaris = 0; $nomorBaris < $jumlahBaris; $nomorBaris++) {
            $hurufBaris = chr(65 + $nomorBaris);

            for ($kolom = 1; $kolom <= $jumlahKolom; $kolom++) {
                $petak = Petak::firstOrCreate(
                    ['lahan_id' => $this->id, 'kode' => $hurufBaris.$kolom],
                    ['baris' => $hurufBaris, 'kolom' => $kolom, 'blok' => 'Blok '.$hurufBaris, 'status' => 'tersedia'],
                );

                if ($petak->wasRecentlyCreated) {
                    $jumlahDibuat++;
                }
            }
        }

        return $jumlahDibuat;
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
