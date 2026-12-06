<?php

use App\Models\Admin;
use App\Models\Donasi;
use App\Models\Lahan;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Penanaman;
use App\Models\Petak;
use App\Models\User;

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::first();
});

/**
 * Buat donasi beserta pembayaran untuk keperluan test (tanpa file bukti asli).
 */
function buatDonasiTest(string $statusPembayaran): Donasi
{
    $petak = Petak::where('status', 'tersedia')->first();

    $donasi = Donasi::create([
        'user_id' => User::first()->id,
        'petak_id' => $petak->id,
        'nama_donatur' => 'Budi Santoso',
        'jumlah_pohon' => 2,
        'total_biaya' => 40000,
        'tanggal_donasi' => now(),
    ]);

    Pembayaran::create([
        'donasi_id' => $donasi->id,
        'metode_pembayaran_id' => MetodePembayaran::first()->id,
        'jumlah' => 40000,
        'bukti_pembayaran' => 'uploads/bukti/contoh.jpg',
        'status' => $statusPembayaran,
    ]);

    $petak->update(['status' => 'dipesan']);

    return $donasi;
}

test('halaman admin mengarahkan tamu ke login', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('donatur tidak bisa membuka halaman admin', function () {
    $this->actingAs(User::first())->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('admin bisa login lewat halaman login yang sama dengan donatur', function () {
    $this->post(route('login.submit'), [
        'email' => 'admin@terragenesis.id',
        'password' => 'admin12345',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($this->admin, 'admin');
});

test('semua halaman admin bisa dibuka', function () {
    $donasi = buatDonasiTest('disetujui');
    $penanaman = Penanaman::create([
        'donasi_id' => $donasi->id,
        'tanggal_tanam' => now(),
        'status' => 'pemantauan',
        'progres' => 40,
    ]);

    $halaman = [
        route('admin.dashboard'),
        route('admin.lahan.index'),
        route('admin.lahan.create'),
        route('admin.lahan.edit', Lahan::first()),
        route('admin.slot.index'),
        route('admin.donasi.index'),
        route('admin.donasi.create'),
        route('admin.donasi.show', $donasi),
        route('admin.donasi-masuk.index'),
        route('admin.penanaman.index'),
        route('admin.penanaman.create'),
        route('admin.penanaman.edit', $penanaman),
        route('admin.laporan'),
        route('admin.pengaturan'),
    ];

    foreach ($halaman as $url) {
        $this->actingAs($this->admin, 'admin')->get($url)->assertOk();
    }

    // donatur bisa melihat pemantauan setelah penanaman dicatat
    $this->actingAs(User::first(), 'web')->get(route('riwayat.show', $donasi))->assertOk()->assertSee('Pemantauan');
});

test('admin bisa menambah, mengubah, dan menghapus lahan', function () {
    $this->actingAs($this->admin, 'admin')->post(route('admin.lahan.store'), [
        'kode' => 'BTN-01',
        'nama' => 'Hutan Banten',
        'lokasi' => 'Serang',
        'provinsi' => 'Banten',
        'luas_hektare' => 12.5,
        'harga_per_pohon' => 15000,
        'status' => 'aktif',
        'jumlah_baris' => 2,
        'jumlah_kolom' => 4,
    ])->assertRedirect(route('admin.lahan.index'));

    $lahan = Lahan::where('kode', 'BTN-01')->first();
    expect($lahan->petak()->count())->toBe(8);

    $this->actingAs($this->admin, 'admin')->put(route('admin.lahan.update', $lahan), [
        'kode' => 'BTN-01',
        'nama' => 'Hutan Banten Raya',
        'lokasi' => 'Serang',
        'provinsi' => 'Banten',
        'luas_hektare' => 12.5,
        'harga_per_pohon' => 15000,
        'status' => 'nonaktif',
    ])->assertRedirect(route('admin.lahan.index'));

    expect($lahan->fresh()->nama)->toBe('Hutan Banten Raya');

    $this->actingAs($this->admin, 'admin')->delete(route('admin.lahan.destroy', $lahan));

    expect(Lahan::find($lahan->id))->toBeNull();
    expect(Petak::where('lahan_id', $lahan->id)->count())->toBe(0);
});

test('lahan yang sudah punya donasi tidak bisa dihapus', function () {
    $donasi = buatDonasiTest('menunggu');
    $lahan = $donasi->petak->lahan;

    $this->actingAs($this->admin, 'admin')->delete(route('admin.lahan.destroy', $lahan))->assertSessionHas('gagal');

    expect(Lahan::find($lahan->id))->not->toBeNull();
});

test('admin bisa menyetujui donasi dan slot menjadi terisi', function () {
    $donasi = buatDonasiTest('menunggu');

    $this->actingAs($this->admin, 'admin')->put(route('admin.donasi-masuk.setujui', $donasi->pembayaran));

    expect($donasi->pembayaran->fresh()->status)->toBe('disetujui');
    expect($donasi->pembayaran->fresh()->diverifikasi_oleh)->toBe($this->admin->id);
    expect($donasi->petak->fresh()->status)->toBe('terisi');
});

test('admin bisa menolak donasi dan slot kembali tersedia', function () {
    $donasi = buatDonasiTest('menunggu');

    $this->actingAs($this->admin, 'admin')->put(route('admin.donasi-masuk.tolak', $donasi->pembayaran), [
        'catatan' => 'Nominal tidak sesuai',
    ]);

    expect($donasi->pembayaran->fresh()->status)->toBe('ditolak');
    expect($donasi->pembayaran->fresh()->catatan)->toBe('Nominal tidak sesuai');
    expect($donasi->petak->fresh()->status)->toBe('tersedia');
});

test('admin bisa mencatat penanaman untuk donasi yang disetujui', function () {
    $donasi = buatDonasiTest('disetujui');

    $this->actingAs($this->admin, 'admin')->post(route('admin.penanaman.store'), [
        'donasi_id' => $donasi->id,
        'tanggal_tanam' => now()->format('Y-m-d'),
        'status' => 'ditanam',
        'progres' => 10,
    ]);

    expect($donasi->penanaman()->exists())->toBeTrue();
    expect($donasi->fresh()->statusLabel())->toBe('Ditanam');
});

test('donasi yang belum disetujui tidak bisa dicatat penanamannya', function () {
    $donasi = buatDonasiTest('menunggu');

    $this->actingAs($this->admin, 'admin')->post(route('admin.penanaman.store'), [
        'donasi_id' => $donasi->id,
        'tanggal_tanam' => now()->format('Y-m-d'),
        'status' => 'ditanam',
        'progres' => 10,
    ])->assertSessionHas('gagal');

    expect(Penanaman::count())->toBe(0);
});

test('admin bisa mengelola slot', function () {
    $lahan = Lahan::first();
    $petak = $lahan->petak()->first();

    $this->actingAs($this->admin, 'admin')->post(route('admin.slot.store'), [
        'lahan_id' => $lahan->id,
        'jumlah_baris' => 4,
        'jumlah_kolom' => 5,
    ]);
    expect($lahan->petak()->count())->toBe(20);

    $this->actingAs($this->admin, 'admin')->put(route('admin.slot.update', $petak), ['status' => 'terisi', 'blok' => 'Blok A - Selatan']);
    expect($petak->fresh()->status)->toBe('terisi');

    $this->actingAs($this->admin, 'admin')->delete(route('admin.slot.destroy', $petak));
    expect(Petak::find($petak->id))->toBeNull();
});

test('admin bisa mengelola metode pembayaran', function () {
    $this->actingAs($this->admin, 'admin')->post(route('admin.metode.store'), [
        'nama' => 'OVO',
        'tipe' => 'e_wallet',
        'aktif' => '1',
    ]);

    $metode = MetodePembayaran::where('nama', 'OVO')->first();
    expect($metode->aktif)->toBeTrue();

    $this->actingAs($this->admin, 'admin')->put(route('admin.metode.update', $metode), [
        'nama' => 'OVO',
        'tipe' => 'e_wallet',
    ]);
    expect($metode->fresh()->aktif)->toBeFalse();

    $this->actingAs($this->admin, 'admin')->delete(route('admin.metode.destroy', $metode));
    expect(MetodePembayaran::find($metode->id))->toBeNull();
});

test('admin bisa mengganti password', function () {
    $this->actingAs($this->admin, 'admin')->put(route('admin.pengaturan.password'), [
        'password_lama' => 'admin12345',
        'password' => 'passwordbaru',
        'password_confirmation' => 'passwordbaru',
    ])->assertSessionHas('sukses');

    expect(Hash::check('passwordbaru', $this->admin->fresh()->password))->toBeTrue();
});
