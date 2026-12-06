<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Lahan;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Petak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->query('cari');

        $query = Donasi::with('petak.lahan', 'pembayaran', 'penanaman');

        if ($cari !== null && $cari !== '') {
            $query->where('nama_donatur', 'like', '%'.$cari.'%');
        }

        $daftarDonasi = $query->latest('tanggal_donasi')->paginate(10)->withQueryString();

        return view('admin.donasi.index', compact('daftarDonasi', 'cari'));
    }

    /**
     * Form donasi manual oleh admin (misalnya donatur yang membayar langsung).
     */
    public function create(): View
    {
        $daftarLahan = Lahan::where('status', 'aktif')
            ->with(['petak' => function ($query) {
                $query->where('status', 'tersedia');
            }])
            ->orderBy('nama')
            ->get();

        $daftarMetode = MetodePembayaran::where('aktif', true)->orderBy('nama')->get();

        return view('admin.donasi.create', compact('daftarLahan', 'daftarMetode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_donatur' => 'required|string|max:100',
            'petak_id' => 'required|exists:petak,id',
            'jumlah_pohon' => 'required|integer|min:1|max:100',
            'metode_pembayaran_id' => 'required|exists:metode_pembayaran,id',
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'pesan' => 'nullable|string|max:255',
        ]);

        $petak = Petak::with('lahan')->findOrFail($data['petak_id']);

        if (! $petak->isTersedia()) {
            return back()->withInput()->with('gagal', 'Slot '.$petak->kode.' sudah tidak tersedia.');
        }

        $totalBiaya = $petak->lahan->harga_per_pohon * $data['jumlah_pohon'];
        $pathBukti = $this->simpanFile($request->file('bukti_pembayaran'), 'bukti');
        $adminId = Auth::guard('admin')->id();

        // donasi dari admin langsung dianggap sudah diverifikasi
        DB::transaction(function () use ($data, $petak, $totalBiaya, $pathBukti, $adminId) {
            $donasi = Donasi::create([
                'user_id' => null,
                'petak_id' => $petak->id,
                'nama_donatur' => $data['nama_donatur'],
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
                'status' => 'disetujui',
                'diverifikasi_oleh' => $adminId,
                'diverifikasi_pada' => now(),
            ]);

            $petak->update(['status' => 'terisi']);
        });

        return redirect()->route('admin.donasi.index')->with('sukses', 'Donasi dari '.$data['nama_donatur'].' berhasil ditambahkan.');
    }

    public function show(Donasi $donasi): View
    {
        $donasi->load('user', 'petak.lahan', 'pembayaran.metodePembayaran', 'pembayaran.verifikator', 'penanaman');

        return view('admin.donasi.show', compact('donasi'));
    }

    public function destroy(Donasi $donasi): RedirectResponse
    {
        if ($donasi->pembayaran !== null) {
            $this->hapusFile($donasi->pembayaran->bukti_pembayaran);
        }

        if ($donasi->penanaman !== null) {
            foreach ($donasi->penanaman->portofolio as $dokumentasi) {
                $this->hapusFile($dokumentasi->foto);
            }
        }

        DB::transaction(function () use ($donasi) {
            $donasi->petak->update(['status' => 'tersedia']);
            $donasi->delete();
        });

        return redirect()->route('admin.donasi.index')->with('sukses', 'Donasi berhasil dihapus dan slot kembali tersedia.');
    }
}
