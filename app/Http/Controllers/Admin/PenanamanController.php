<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\Penanaman;
use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PenanamanController extends Controller
{
    public function index(Request $request): View
    {
        // filter periode berformat "2026-11" dari input type="month"
        $periode = $request->query('periode');

        $query = Penanaman::with('donasi.petak.lahan');

        if ($periode !== null && $periode !== '') {
            $bulan = Carbon::createFromFormat('Y-m', $periode);
            $query->whereYear('tanggal_tanam', $bulan->year)->whereMonth('tanggal_tanam', $bulan->month);
        }

        $daftarPenanaman = $query->latest('tanggal_tanam')->paginate(10)->withQueryString();
        $jumlahMenunggu = $this->donasiSiapTanam()->count();

        return view('admin.penanaman.index', compact('daftarPenanaman', 'periode', 'jumlahMenunggu'));
    }

    public function create(): View
    {
        $penanaman = new Penanaman(['status' => 'ditanam', 'progres' => 0, 'tanggal_tanam' => now()]);
        $daftarDonasi = $this->donasiSiapTanam();

        return view('admin.penanaman.form', compact('penanaman', 'daftarDonasi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        $request->validate([
            'donasi_id' => 'required|exists:donasi,id|unique:penanaman,donasi_id',
        ]);

        $donasi = Donasi::with('pembayaran')->findOrFail($request->integer('donasi_id'));

        if ($donasi->pembayaran === null || $donasi->pembayaran->status !== 'disetujui') {
            return back()->withInput()->with('gagal', 'Donasi ini belum diverifikasi sehingga belum bisa ditanam.');
        }

        $data['donasi_id'] = $donasi->id;
        $data['admin_id'] = Auth::guard('admin')->id();

        $penanaman = Penanaman::create($data);

        return redirect()
            ->route('admin.penanaman.edit', $penanaman)
            ->with('sukses', 'Penanaman berhasil dicatat. Silakan tambahkan foto dokumentasi.');
    }

    public function edit(Penanaman $penanaman): View
    {
        $penanaman->load('donasi.petak.lahan', 'portofolio');
        $daftarDonasi = new Collection;

        return view('admin.penanaman.form', compact('penanaman', 'daftarDonasi'));
    }

    public function update(Request $request, Penanaman $penanaman): RedirectResponse
    {
        $penanaman->update($this->validasi($request));

        return redirect()->route('admin.penanaman.index')->with('sukses', 'Data penanaman berhasil diperbarui.');
    }

    public function destroy(Penanaman $penanaman): RedirectResponse
    {
        foreach ($penanaman->portofolio as $dokumentasi) {
            $this->hapusFile($dokumentasi->foto);
        }

        $penanaman->delete();

        return redirect()->route('admin.penanaman.index')->with('sukses', 'Data penanaman berhasil dihapus.');
    }

    public function tambahDokumentasi(Request $request, Penanaman $penanaman): RedirectResponse
    {
        $data = $request->validate([
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'tanggal_update' => 'required|date',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $data['foto'] = $this->simpanFile($request->file('foto'), 'dokumentasi');
        $data['admin_id'] = Auth::guard('admin')->id();

        $penanaman->portofolio()->create($data);

        return back()->with('sukses', 'Foto dokumentasi berhasil ditambahkan.');
    }

    public function hapusDokumentasi(Portofolio $portofolio): RedirectResponse
    {
        $this->hapusFile($portofolio->foto);
        $portofolio->delete();

        return back()->with('sukses', 'Foto dokumentasi berhasil dihapus.');
    }

    /**
     * Donasi yang sudah disetujui tetapi belum dicatat penanamannya.
     */
    private function donasiSiapTanam(): Collection
    {
        return Donasi::with('petak.lahan')
            ->whereHas('pembayaran', function ($query) {
                $query->where('status', 'disetujui');
            })
            ->doesntHave('penanaman')
            ->oldest('tanggal_donasi')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal_tanam' => 'required|date',
            'status' => 'required|in:ditanam,pemantauan,selesai',
            'progres' => 'required|integer|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);
    }
}
