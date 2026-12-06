<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Pengguna;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Donatur (pengguna)
|--------------------------------------------------------------------------
*/

// bisa dibuka tanpa login
Route::get('/', [Pengguna\BerandaController::class, 'index'])->name('beranda');
Route::get('/lahan', [Pengguna\LahanController::class, 'index'])->name('lahan.index');
Route::get('/lahan/{lahan}', [Pengguna\LahanController::class, 'show'])->name('lahan.show');

// hanya untuk tamu (belum login sebagai donatur maupun admin)
Route::middleware('cek.tamu:web,admin')->group(function () {
    Route::get('/login', [Pengguna\AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [Pengguna\AuthController::class, 'login'])->name('login.submit');
    Route::get('/daftar', [Pengguna\AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [Pengguna\AuthController::class, 'daftar'])->name('daftar.submit');
});

// wajib login sebagai donatur
Route::middleware('cek.login:web')->group(function () {
    Route::post('/logout', [Pengguna\AuthController::class, 'logout'])->name('logout');

    Route::get('/donasi/{petak}/buat', [Pengguna\DonasiController::class, 'create'])->name('donasi.create');
    Route::post('/donasi/{petak}', [Pengguna\DonasiController::class, 'store'])->name('donasi.store');
    Route::delete('/donasi/{donasi}', [Pengguna\DonasiController::class, 'destroy'])->name('donasi.destroy');

    Route::get('/riwayat', [Pengguna\RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{donasi}', [Pengguna\RiwayatController::class, 'show'])->name('riwayat.show');

    Route::get('/profil', [Pengguna\ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [Pengguna\ProfilController::class, 'update'])->name('profil.update');
});

/*
|--------------------------------------------------------------------------
| Halaman Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('cek.login:admin')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // kelola lahan + galeri foto
        Route::resource('lahan', Admin\LahanController::class)
            ->except('show')
            ->parameters(['lahan' => 'lahan']);
        Route::post('/lahan/{lahan}/foto', [Admin\LahanController::class, 'tambahFoto'])->name('lahan.foto.store');
        Route::delete('/foto-lahan/{fotoLahan}', [Admin\LahanController::class, 'hapusFoto'])->name('lahan.foto.destroy');

        // kelola slot (petak)
        Route::get('/slot', [Admin\SlotController::class, 'index'])->name('slot.index');
        Route::post('/slot/buat', [Admin\SlotController::class, 'store'])->name('slot.store');
        Route::put('/slot/{petak}', [Admin\SlotController::class, 'update'])->name('slot.update');
        Route::delete('/slot/{petak}', [Admin\SlotController::class, 'destroy'])->name('slot.destroy');

        // kelola donasi
        Route::resource('donasi', Admin\DonasiController::class)
            ->except(['edit', 'update'])
            ->parameters(['donasi' => 'donasi']);

        // verifikasi bukti pembayaran
        Route::get('/donasi-masuk', [Admin\DonasiMasukController::class, 'index'])->name('donasi-masuk.index');
        Route::put('/donasi-masuk/{pembayaran}/setujui', [Admin\DonasiMasukController::class, 'setujui'])->name('donasi-masuk.setujui');
        Route::put('/donasi-masuk/{pembayaran}/tolak', [Admin\DonasiMasukController::class, 'tolak'])->name('donasi-masuk.tolak');

        // riwayat penanaman + dokumentasi
        Route::resource('penanaman', Admin\PenanamanController::class)
            ->except('show')
            ->parameters(['penanaman' => 'penanaman']);
        Route::post('/penanaman/{penanaman}/dokumentasi', [Admin\PenanamanController::class, 'tambahDokumentasi'])->name('penanaman.dokumentasi.store');
        Route::delete('/dokumentasi/{portofolio}', [Admin\PenanamanController::class, 'hapusDokumentasi'])->name('penanaman.dokumentasi.destroy');

        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan');

        // pengaturan akun + metode pembayaran
        Route::get('/pengaturan', [Admin\PengaturanController::class, 'index'])->name('pengaturan');
        Route::put('/pengaturan/profil', [Admin\PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
        Route::put('/pengaturan/password', [Admin\PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
        Route::post('/metode-pembayaran', [Admin\MetodePembayaranController::class, 'store'])->name('metode.store');
        Route::put('/metode-pembayaran/{metodePembayaran}', [Admin\MetodePembayaranController::class, 'update'])->name('metode.update');
        Route::delete('/metode-pembayaran/{metodePembayaran}', [Admin\MetodePembayaranController::class, 'destroy'])->name('metode.destroy');
    });
});
