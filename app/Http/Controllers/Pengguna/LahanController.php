<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Lahan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LahanController extends Controller
{
    /**
     * Peta lahan: daftar lahan aktif, bisa difilter per provinsi.
     */
    public function index(Request $request): View
    {
        $provinsiDipilih = $request->query('provinsi');

        $query = Lahan::with('petak')->where('status', 'aktif');

        if ($provinsiDipilih !== null && $provinsiDipilih !== '') {
            $query->where('provinsi', $provinsiDipilih);
        }

        $daftarLahan = $query->orderBy('nama')->get();

        // provinsi yang punya lahan aktif, untuk diwarnai di peta
        $provinsiBerlahan = Lahan::where('status', 'aktif')->distinct()->pluck('provinsi');

        return view('pengguna.lahan.index', compact('daftarLahan', 'provinsiDipilih', 'provinsiBerlahan'));
    }

    /**
     * Detail lahan beserta slot yang bisa dipilih.
     */
    public function show(Lahan $lahan): View
    {
        if (! $lahan->isAktif()) {
            abort(404);
        }

        $lahan->load('petak', 'fotoGaleri');

        // slot dikelompokkan per baris (A, B, C, ...) supaya mudah ditampilkan sebagai grid
        $slotPerBaris = $lahan->petak->groupBy('baris');

        return view('pengguna.lahan.show', compact('lahan', 'slotPerBaris'));
    }
}
