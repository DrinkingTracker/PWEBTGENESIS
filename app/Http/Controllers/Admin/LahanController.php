<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FotoLahan;
use App\Models\Lahan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LahanController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->query('cari');
        $status = $request->query('status');

        $query = Lahan::withCount('petak');

        if ($cari !== null && $cari !== '') {
            $query->where('nama', 'like', '%'.$cari.'%');
        }

        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        $daftarLahan = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('admin.lahan.index', compact('daftarLahan', 'cari', 'status'));
    }

    public function create(): View
    {
        $lahan = new Lahan(['status' => 'aktif']);

        return view('admin.lahan.form', compact('lahan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, null);

        $request->validate([
            'jumlah_baris' => 'required|integer|min:1|max:26',
            'jumlah_kolom' => 'required|integer|min:1|max:20',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $this->simpanFile($request->file('foto'), 'lahan');
        }

        $lahan = Lahan::create($data);
        $lahan->buatSlot($request->integer('jumlah_baris'), $request->integer('jumlah_kolom'));

        return redirect()->route('admin.lahan.index')->with('sukses', 'Lahan '.$lahan->nama.' berhasil ditambahkan.');
    }

    public function edit(Lahan $lahan): View
    {
        $lahan->load('fotoGaleri');

        return view('admin.lahan.form', compact('lahan'));
    }

    public function update(Request $request, Lahan $lahan): RedirectResponse
    {
        $data = $this->validasi($request, $lahan);

        if ($request->hasFile('foto')) {
            $this->hapusFile($lahan->foto);
            $data['foto'] = $this->simpanFile($request->file('foto'), 'lahan');
        }

        $lahan->update($data);

        return redirect()->route('admin.lahan.index')->with('sukses', 'Lahan '.$lahan->nama.' berhasil diperbarui.');
    }

    public function destroy(Lahan $lahan): RedirectResponse
    {
        if ($lahan->donasi()->exists()) {
            return back()->with('gagal', 'Lahan '.$lahan->nama.' sudah memiliki donasi sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        $this->hapusFile($lahan->foto);

        foreach ($lahan->fotoGaleri as $foto) {
            $this->hapusFile($foto->foto);
        }

        $lahan->delete();

        return redirect()->route('admin.lahan.index')->with('sukses', 'Lahan berhasil dihapus.');
    }

    public function tambahFoto(Request $request, Lahan $lahan): RedirectResponse
    {
        $request->validate([
            'foto_galeri' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'keterangan' => 'nullable|string|max:100',
        ]);

        $lahan->fotoGaleri()->create([
            'foto' => $this->simpanFile($request->file('foto_galeri'), 'lahan'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return back()->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    public function hapusFoto(FotoLahan $fotoLahan): RedirectResponse
    {
        $this->hapusFile($fotoLahan->foto);
        $fotoLahan->delete();

        return back()->with('sukses', 'Foto galeri berhasil dihapus.');
    }

    /**
     * Aturan validasi yang sama untuk tambah dan ubah lahan.
     *
     * @return array<string, mixed>
     */
    private function validasi(Request $request, ?Lahan $lahan): array
    {
        $aturanKode = Rule::unique('lahan', 'kode');

        if ($lahan !== null) {
            $aturanKode->ignore($lahan->id);
        }

        return $request->validate([
            'kode' => ['required', 'string', 'max:20', $aturanKode],
            'nama' => 'required|string|max:100',
            'lokasi' => 'required|string|max:100',
            'provinsi' => ['required', Rule::in(Lahan::DAFTAR_PROVINSI)],
            'luas_hektare' => 'required|numeric|min:0.01',
            'harga_per_pohon' => 'required|numeric|min:1000',
            'kondisi' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);
    }
}
