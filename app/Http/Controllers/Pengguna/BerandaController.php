<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Lahan;
use App\Models\User;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $pohonDitanam = Donasi::has('penanaman')->sum('jumlah_pohon');
        $lahanTersedia = Lahan::where('status', 'aktif')->count();
        $jumlahDonatur = User::count();

        $lahanPrioritas = Lahan::with('petak')
            ->where('status', 'aktif')
            ->latest()
            ->take(3)
            ->get();

        return view('pengguna.beranda', compact('pohonDitanam', 'lahanTersedia', 'jumlahDonatur', 'lahanPrioritas'));
    }
}
