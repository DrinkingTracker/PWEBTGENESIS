<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\GrafikBulanan;
use App\Models\Lahan;
use App\Models\Pembayaran;
use App\Models\Petak;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPohon = Donasi::has('penanaman')->sum('jumlah_pohon');
        $totalDonasi = Pembayaran::where('status', 'disetujui')->sum('jumlah');
        $slotTersedia = Petak::where('status', 'tersedia')->count();
        $totalPengguna = User::count();

        $provinsiBerlahan = Lahan::where('status', 'aktif')->distinct()->pluck('provinsi');
        $grafikDonasi = GrafikBulanan::donasi(6);

        $aktivitasTerbaru = Donasi::with('petak.lahan', 'pembayaran', 'penanaman')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPohon',
            'totalDonasi',
            'slotTersedia',
            'totalPengguna',
            'provinsiBerlahan',
            'grafikDonasi',
            'aktivitasTerbaru',
        ));
    }
}
