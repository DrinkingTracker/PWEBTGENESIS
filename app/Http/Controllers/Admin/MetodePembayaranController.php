<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodePembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        MetodePembayaran::create($this->validasi($request));

        return back()->with('sukses', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function update(Request $request, MetodePembayaran $metodePembayaran): RedirectResponse
    {
        $metodePembayaran->update($this->validasi($request));

        return back()->with('sukses', 'Metode pembayaran '.$metodePembayaran->nama.' berhasil diperbarui.');
    }

    public function destroy(MetodePembayaran $metodePembayaran): RedirectResponse
    {
        if ($metodePembayaran->pembayaran()->exists()) {
            return back()->with('gagal', 'Metode '.$metodePembayaran->nama.' sudah dipakai donatur sehingga tidak bisa dihapus. Nonaktifkan saja.');
        }

        $metodePembayaran->delete();

        return back()->with('sukses', 'Metode pembayaran berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:50',
            'tipe' => 'required|in:transfer_bank,e_wallet,qris,virtual_account',
            'nomor_tujuan' => 'nullable|string|max:50',
            'atas_nama' => 'nullable|string|max:100',
            'instruksi' => 'nullable|string',
        ]);

        // checkbox yang tidak dicentang tidak ikut terkirim, jadi dicek manual
        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
