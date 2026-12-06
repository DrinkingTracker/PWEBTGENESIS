<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonasiMasukController extends Controller
{
    /**
     * Daftar bukti pembayaran yang perlu diverifikasi.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Pembayaran::with('donasi.petak.lahan', 'metodePembayaran');

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        $daftarPembayaran = $query->latest()->paginate(10)->withQueryString();

        return view('admin.donasi-masuk', compact('daftarPembayaran', 'status'));
    }

    /**
     * Bukti valid: pembayaran disetujui dan slot menjadi terisi.
     */
    public function setujui(Pembayaran $pembayaran): RedirectResponse
    {
        if ($pembayaran->status !== 'menunggu') {
            return back()->with('gagal', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $adminId = Auth::guard('admin')->id();

        DB::transaction(function () use ($pembayaran, $adminId) {
            $pembayaran->update([
                'status' => 'disetujui',
                'diverifikasi_oleh' => $adminId,
                'diverifikasi_pada' => now(),
            ]);

            $pembayaran->donasi->petak->update(['status' => 'terisi']);
        });

        return back()->with('sukses', 'Donasi dari '.$pembayaran->donasi->nama_donatur.' disetujui.');
    }

    /**
     * Bukti tidak valid: pembayaran ditolak dan slot kembali tersedia.
     */
    public function tolak(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        $request->validate([
            'catatan' => 'nullable|string|max:255',
        ]);

        if ($pembayaran->status !== 'menunggu') {
            return back()->with('gagal', 'Pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $adminId = Auth::guard('admin')->id();

        DB::transaction(function () use ($request, $pembayaran, $adminId) {
            $pembayaran->update([
                'status' => 'ditolak',
                'diverifikasi_oleh' => $adminId,
                'diverifikasi_pada' => now(),
                'catatan' => $request->input('catatan'),
            ]);

            $pembayaran->donasi->petak->update(['status' => 'tersedia']);
        });

        return back()->with('sukses', 'Donasi dari '.$pembayaran->donasi->nama_donatur.' ditolak.');
    }
}
