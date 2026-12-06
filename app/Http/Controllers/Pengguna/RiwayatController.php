<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    /**
     * Daftar semua donasi milik pengguna yang sedang login.
     */
    public function index(Request $request): View
    {
        $daftarDonasi = $request->user()
            ->donasi()
            ->with('petak.lahan', 'pembayaran', 'penanaman')
            ->latest('tanggal_donasi')
            ->paginate(10);

        return view('pengguna.riwayat.index', compact('daftarDonasi'));
    }

    /**
     * Pemantauan penanaman untuk satu donasi.
     */
    public function show(Request $request, Donasi $donasi): View
    {
        if ($donasi->user_id !== $request->user()->id) {
            abort(404);
        }

        $donasi->load('petak.lahan', 'pembayaran.metodePembayaran', 'penanaman.portofolio');

        return view('pengguna.riwayat.show', compact('donasi'));
    }
}
