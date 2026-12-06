<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\GrafikBulanan;
use App\Models\Lahan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $jumlahBulan = $request->integer('periode', 6);

        if (! in_array($jumlahBulan, [3, 6, 12])) {
            $jumlahBulan = 6;
        }

        $totalPohon = Donasi::has('penanaman')->sum('jumlah_pohon');
        $totalLahan = Lahan::count();
        $totalDonasi = Pembayaran::where('status', 'disetujui')->sum('jumlah');

        $grafikPohon = GrafikBulanan::pohonDitanam($jumlahBulan);
        $grafikDonasi = GrafikBulanan::donasi($jumlahBulan);

        // ringkasan per lahan untuk tabel laporan
        $ringkasanLahan = Lahan::with('petak')->orderBy('nama')->get();

        return view('admin.laporan', compact(
            'jumlahBulan',
            'totalPohon',
            'totalLahan',
            'totalDonasi',
            'grafikPohon',
            'grafikDonasi',
            'ringkasanLahan',
        ));
    }
}
