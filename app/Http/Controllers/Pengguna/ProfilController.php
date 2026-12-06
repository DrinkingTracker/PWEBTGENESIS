<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Dashboard pengguna: profil, ringkasan donasi, dan riwayat terbaru.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $donasiTerverifikasi = $user->donasi()
            ->whereHas('pembayaran', function ($query) {
                $query->where('status', 'disetujui');
            })
            ->with('petak')
            ->get();

        $totalPohon = $donasiTerverifikasi->sum('jumlah_pohon');
        $totalDonasi = $donasiTerverifikasi->sum('total_biaya');
        $jumlahLokasi = $donasiTerverifikasi->pluck('petak.lahan_id')->unique()->count();

        $donasiTerbaru = $user->donasi()
            ->with('petak.lahan', 'pembayaran', 'penanaman')
            ->latest('tanggal_donasi')
            ->take(5)
            ->get();

        return view('pengguna.profil', compact('user', 'totalPohon', 'totalDonasi', 'jumlahLokasi', 'donasiTerbaru'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password_lama' => 'nullable|required_with:password|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            if (! Hash::check($data['password_lama'], $user->password)) {
                return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.']);
            }

            $user->password = $data['password'];
        }

        if ($request->hasFile('foto')) {
            $this->hapusFile($user->foto);
            $user->foto = $this->simpanFile($request->file('foto'), 'profil');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->no_hp = $data['no_hp'] ?? null;
        $user->save();

        return redirect()->route('profil')->with('sukses', 'Profil berhasil diperbarui.');
    }
}
