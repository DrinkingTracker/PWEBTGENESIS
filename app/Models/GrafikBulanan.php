<?php

namespace App\Models;

use Illuminate\Support\Carbon;

/**
 * Menyiapkan data grafik per bulan untuk dashboard admin dan laporan.
 * Bukan tabel database, hanya kumpulan query ringkasan.
 */
class GrafikBulanan
{
    private const NAMA_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /**
     * Total nominal donasi yang sudah disetujui per bulan.
     *
     * @return array<int, array{label: string, nilai: float, persen: int}>
     */
    public static function donasi(int $jumlahBulan): array
    {
        $data = [];

        foreach (self::daftarBulan($jumlahBulan) as $bulan) {
            $nilai = Pembayaran::where('status', 'disetujui')
                ->whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->sum('jumlah');

            $data[] = ['label' => self::NAMA_BULAN[$bulan->month - 1], 'nilai' => (float) $nilai];
        }

        return self::tambahPersen($data);
    }

    /**
     * Jumlah pohon yang ditanam per bulan.
     *
     * @return array<int, array{label: string, nilai: float, persen: int}>
     */
    public static function pohonDitanam(int $jumlahBulan): array
    {
        $data = [];

        foreach (self::daftarBulan($jumlahBulan) as $bulan) {
            $nilai = Donasi::whereHas('penanaman', function ($query) use ($bulan) {
                $query->whereYear('tanggal_tanam', $bulan->year)
                    ->whereMonth('tanggal_tanam', $bulan->month);
            })->sum('jumlah_pohon');

            $data[] = ['label' => self::NAMA_BULAN[$bulan->month - 1], 'nilai' => (float) $nilai];
        }

        return self::tambahPersen($data);
    }

    /**
     * Daftar awal bulan, dari yang paling lama sampai bulan ini.
     *
     * @return array<int, Carbon>
     */
    private static function daftarBulan(int $jumlahBulan): array
    {
        $daftar = [];

        for ($mundur = $jumlahBulan - 1; $mundur >= 0; $mundur--) {
            $daftar[] = now()->startOfMonth()->subMonths($mundur);
        }

        return $daftar;
    }

    /**
     * Tinggi batang grafik dalam persen, dibandingkan dengan nilai terbesar.
     *
     * @param  array<int, array{label: string, nilai: float}>  $data
     * @return array<int, array{label: string, nilai: float, persen: int}>
     */
    private static function tambahPersen(array $data): array
    {
        $nilaiTerbesar = 0;

        foreach ($data as $item) {
            if ($item['nilai'] > $nilaiTerbesar) {
                $nilaiTerbesar = $item['nilai'];
            }
        }

        foreach ($data as $index => $item) {
            if ($nilaiTerbesar > 0) {
                $data[$index]['persen'] = (int) round($item['nilai'] / $nilaiTerbesar * 100);
            } else {
                $data[$index]['persen'] = 0;
            }
        }

        return $data;
    }
}
