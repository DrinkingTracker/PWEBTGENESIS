<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lahan;
use App\Models\Petak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SlotController extends Controller
{
    /**
     * Grid slot untuk lahan yang dipilih (default: lahan pertama).
     */
    public function index(Request $request): View
    {
        $daftarLahan = Lahan::orderBy('nama')->get();
        $lahanDipilih = null;

        if ($request->filled('lahan')) {
            $lahanDipilih = $daftarLahan->firstWhere('id', $request->integer('lahan'));
        }

        if ($lahanDipilih === null) {
            $lahanDipilih = $daftarLahan->first();
        }

        $slotPerBaris = collect();

        if ($lahanDipilih !== null) {
            $lahanDipilih->load('petak');
            $slotPerBaris = $lahanDipilih->petak->groupBy('baris');
        }

        return view('admin.slot.index', compact('daftarLahan', 'lahanDipilih', 'slotPerBaris'));
    }

    /**
     * Tambah slot ke lahan dalam bentuk grid baris x kolom.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lahan_id' => 'required|exists:lahan,id',
            'jumlah_baris' => 'required|integer|min:1|max:26',
            'jumlah_kolom' => 'required|integer|min:1|max:20',
        ]);

        $lahan = Lahan::findOrFail($data['lahan_id']);
        $jumlahDibuat = $lahan->buatSlot($data['jumlah_baris'], $data['jumlah_kolom']);

        return redirect()
            ->route('admin.slot.index', ['lahan' => $lahan->id])
            ->with('sukses', $jumlahDibuat.' slot baru berhasil ditambahkan.');
    }

    public function update(Request $request, Petak $petak): RedirectResponse
    {
        $data = $request->validate([
            'status' => 'required|in:tersedia,dipesan,terisi',
            'blok' => 'nullable|string|max:50',
        ]);

        $petak->update($data);

        return redirect()
            ->route('admin.slot.index', ['lahan' => $petak->lahan_id])
            ->with('sukses', 'Slot '.$petak->kode.' berhasil diperbarui.');
    }

    public function destroy(Petak $petak): RedirectResponse
    {
        if ($petak->donasi()->exists()) {
            return back()->with('gagal', 'Slot '.$petak->kode.' sudah memiliki donasi sehingga tidak bisa dihapus.');
        }

        $petak->delete();

        return redirect()
            ->route('admin.slot.index', ['lahan' => $petak->lahan_id])
            ->with('sukses', 'Slot '.$petak->kode.' berhasil dihapus.');
    }
}
