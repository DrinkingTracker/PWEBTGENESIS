<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Petak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonasiController extends Controller
{
    /**
     * Halaman konfirmasi donasi untuk slot yang dipilih.
     */
    public function create(Petak $petak): View|RedirectResponse
    {
        $lahan = $petak->lahan;

        if (! $lahan->isAktif() || ! $petak->isTersedia()) {
            return redirect()
                ->route('lahan.show', $lahan)
                ->with('gagal', 'Slot '.$petak->kode.' sudah tidak tersedia. Silakan pilih slot lain.');
        }

        $daftarMetode = MetodePembayaran::where('aktif', true)->orderBy('nama')->get();

        return view('pengguna.donasi.create', compact('petak', 'lahan', 'daftarMetode'));
    }

    /**
     * Simpan donasi + bukti pembayaran, lalu slot berubah menjadi "dipesan".
     */
    public function store(Request $request, Petak $petak): RedirectResponse
    {
        $data = $request->validate([
            'jumlah_pohon' => 'required|integer|min:1|max:100',
            'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'pesan' => 'nullable|string|max:255',
        ]);

        $lahan = $petak->lahan;

        if (! $lahan->isAktif() || ! $petak->isTersedia()) {
            return redirect()
                ->route('lahan.show', $lahan)
                ->with('gagal', 'Slot '.$petak->kode.' sudah tidak tersedia. Silakan pilih slot lain.');
        }

        $user = $request->user();
        $totalBiaya = $lahan->harga_per_pohon * $data['jumlah_pohon'];
        $pathBukti = $this->simpanFile($request->file('bukti_pembayaran'), 'bukti');

        // ketiga perubahan disimpan bersamaan: jika satu gagal, semuanya dibatalkan
        DB::transaction(function () use ($user, $petak, $data, $totalBiaya, $pathBukti) {
            $donasi = Donasi::create([
                'user_id' => $user->id,
                'petak_id' => $petak->id,
                'nama_donatur' => $user->name,
                'jumlah_pohon' => $data['jumlah_pohon'],
                'total_biaya' => $totalBiaya,
                'pesan' => $data['pesan'] ?? null,
                'tanggal_donasi' => now(),
            ]);

            Pembayaran::create([
                'donasi_id' => $donasi->id,
                'metode_pembayaran_id' => $data['metode_pembayaran_id'],
                'jumlah' => $totalBiaya,
                'bukti_pembayaran' => $pathBukti,
                'status' => 'menunggu',
            ]);

            $petak->update(['status' => 'dipesan']);
        });

        return redirect()
            ->route('riwayat.index')
            ->with('sukses', 'Donasi berhasil dikirim. Bukti pembayaran akan diverifikasi oleh admin.');
    }

    /**
     * Batalkan donasi yang belum diverifikasi.
     */
    public function destroy(Request $request, Donasi $donasi): RedirectResponse
    {
        if ($donasi->user_id !== $request->user()->id) {
            abort(404);
        }

        if (! $donasi->bisaDibatalkan()) {
            return back()->with('gagal', 'Donasi yang sudah diverifikasi tidak bisa dibatalkan.');
        }

        if ($donasi->pembayaran !== null) {
            $this->hapusFile($donasi->pembayaran->bukti_pembayaran);
        }

        DB::transaction(function () use ($donasi) {
            $donasi->petak->update(['status' => 'tersedia']);
            $donasi->delete();
        });

        return redirect()->route('riwayat.index')->with('sukses', 'Donasi berhasil dibatalkan.');
    }
}
