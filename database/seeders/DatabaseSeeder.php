<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Lahan;
use App\Models\MetodePembayaran;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Data awal untuk mencoba aplikasi.
     */
    public function run(): void
    {
        Admin::create([
            'nama' => 'Admin TerraGenesis',
            'email' => 'admin@terragenesis.id',
            'password' => 'admin12345',
            'tahun_join' => 2026,
        ]);

        User::create([
            'name' => 'Muhammad Abiyan',
            'email' => 'abiyan@example.com',
            'no_hp' => '081234567890',
            'password' => 'password',
        ]);

        $daftarLahan = [
            [
                'kode' => 'JBR-01',
                'nama' => 'Kawasan Hutan Jember',
                'lokasi' => 'Jember',
                'provinsi' => 'Jawa Timur',
                'luas_hektare' => 100,
                'harga_per_pohon' => 20000,
                'kondisi' => 'Lahan kritis, degradasi sedang',
                'deskripsi' => 'Lahan ini merupakan area kritis yang membutuhkan penghijauan untuk menjaga keseimbangan lingkungan.',
                'foto' => 'jember.png',
            ],
            [
                'kode' => 'ARG-01',
                'nama' => 'Hutan Lindung Gunung Argopuro',
                'lokasi' => 'Probolinggo',
                'provinsi' => 'Jawa Timur',
                'luas_hektare' => 25,
                'harga_per_pohon' => 25000,
                'kondisi' => 'Bekas kebakaran hutan',
                'deskripsi' => 'Kawasan hutan lindung yang sebagian rusak akibat kebakaran dan perlu ditanami kembali.',
                'foto' => 'probolinggo.jpeg',
            ],
            [
                'kode' => 'BRS-01',
                'nama' => 'Lahan Kritis Bukit Barisan',
                'lokasi' => 'Padang',
                'provinsi' => 'Sumatera Barat',
                'luas_hektare' => 40,
                'harga_per_pohon' => 30000,
                'kondisi' => 'Rawan longsor',
                'deskripsi' => 'Lereng bukit yang gundul dan rawan longsor saat musim hujan.',
                'foto' => 'padang.jpeg',
            ],
        ];

        foreach ($daftarLahan as $dataLahan) {
            $dataLahan['foto'] = $this->salinFotoLahan($dataLahan['foto']);

            $lahan = Lahan::create($dataLahan);
            $lahan->buatSlot(3, 5);
        }

        $daftarMetode = [
            ['nama' => 'Bank BRI', 'tipe' => 'transfer_bank', 'nomor_tujuan' => '0123-01-000123-50-1', 'atas_nama' => 'Yayasan TerraGenesis'],
            ['nama' => 'GoPay', 'tipe' => 'e_wallet', 'nomor_tujuan' => '081234567890', 'atas_nama' => 'TerraGenesis'],
            ['nama' => 'QRIS TerraGenesis', 'tipe' => 'qris', 'instruksi' => 'Scan kode QRIS yang tersedia di sekretariat atau minta kode QR ke admin.'],
            ['nama' => 'BNI Virtual Account', 'tipe' => 'virtual_account', 'nomor_tujuan' => '8810 0812 3456 7890', 'atas_nama' => 'TerraGenesis'],
        ];

        foreach ($daftarMetode as $dataMetode) {
            MetodePembayaran::create($dataMetode);
        }
    }

    /**
     * Salin foto contoh dari public/localassets/Gambar ke public/uploads/lahan.
     * Foto disalin (bukan dipakai langsung) supaya file aslinya tidak ikut terhapus
     * saat admin mengganti atau menghapus foto lahan.
     */
    private function salinFotoLahan(string $namaFile): string
    {
        File::copy(public_path('localassets/Gambar/'.$namaFile), public_path('uploads/lahan/'.$namaFile));

        return 'uploads/lahan/'.$namaFile;
    }
}
