<?php

use App\Models\Admin;
use App\Models\Donasi;
use App\Models\Lahan;
use App\Models\MetodePembayaran;
use App\Models\Petak;
use App\Models\User;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->seed();
    $this->donatur = User::where('email', 'abiyan@example.com')->first();
});

test('halaman publik bisa dibuka tanpa login', function () {
    $lahan = Lahan::first();

    $this->get(route('lahan.index'))->assertOk()->assertSee($lahan->nama);
    $this->get(route('lahan.index', ['provinsi' => 'Jawa Timur']))->assertOk()->assertSee('Lahan di Jawa Timur');
    $this->get(route('lahan.show', $lahan))->assertOk()->assertSee('A1');
    $this->get(route('login'))->assertOk();
    $this->get(route('daftar'))->assertOk();
});

test('halaman donatur mengarahkan tamu ke login', function () {
    $this->get(route('profil'))->assertRedirect(route('login'));
    $this->get(route('riwayat.index'))->assertRedirect(route('login'));
});

test('donatur bisa mendaftar lalu masuk ke dashboard', function () {
    $this->post(route('daftar.submit'), [
        'name' => 'Natasya',
        'email' => 'natasya@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertRedirect(route('profil'));

    $this->assertAuthenticated();
    $this->get(route('profil'))->assertOk()->assertSee('Natasya');
});

test('login gagal menampilkan pesan yang sama', function () {
    $this->post(route('login.submit'), [
        'email' => 'abiyan@example.com',
        'password' => 'salah',
    ])->assertSessionHasErrors(['email' => 'Email atau password salah.']);

    $this->assertGuest();
});

test('halaman login menampilkan judul TerraGenesis', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('TerraGenesis')
        ->assertSee("Let's terraform the world")
        ->assertSee('<h2>Login</h2>', false)
        ->assertDontSee('Hijaukan Bumi');
});

test('donatur bisa login lewat halaman login', function () {
    $this->post(route('login.submit'), [
        'email' => 'abiyan@example.com',
        'password' => 'password',
    ])->assertRedirect(route('profil'));

    $this->assertAuthenticatedAs($this->donatur);
    $this->assertGuest('admin');
});

test('pengguna yang sudah login tidak bisa membuka halaman login lagi', function () {
    $this->actingAs($this->donatur)->get(route('login'))->assertRedirect(route('profil'));
});

test('admin yang sudah login diarahkan ke dashboard dari halaman login', function () {
    $this->actingAs(Admin::first(), 'admin')->get(route('login'))->assertRedirect(route('admin.dashboard'));
});

test('donatur bisa berdonasi dan membatalkannya', function () {
    $petak = Petak::where('kode', 'A1')->first();
    $metode = MetodePembayaran::first();

    $this->actingAs($this->donatur)->get(route('donasi.create', $petak))->assertOk();

    $this->actingAs($this->donatur)->post(route('donasi.store', $petak), [
        'jumlah_pohon' => 3,
        'metode_pembayaran_id' => $metode->id,
        'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
    ])->assertRedirect(route('riwayat.index'));

    $donasi = Donasi::first();
    expect($donasi->total_biaya)->toEqual($petak->lahan->harga_per_pohon * 3);
    expect($donasi->pembayaran->status)->toBe('menunggu');
    expect($petak->fresh()->status)->toBe('dipesan');

    $this->actingAs($this->donatur)->get(route('riwayat.index'))->assertOk()->assertSee('Menunggu Verifikasi');
    $this->actingAs($this->donatur)->get(route('riwayat.show', $donasi))->assertOk();
    $this->actingAs($this->donatur)->get(route('profil'))->assertOk();

    // membatalkan donasi juga menghapus file bukti dari public/uploads
    $this->actingAs($this->donatur)->delete(route('donasi.destroy', $donasi))->assertRedirect(route('riwayat.index'));

    expect(Donasi::count())->toBe(0);
    expect($petak->fresh()->status)->toBe('tersedia');
});

test('slot yang sudah dipesan tidak bisa didonasikan lagi', function () {
    $petak = Petak::where('kode', 'A1')->first();
    $petak->update(['status' => 'dipesan']);

    $this->actingAs($this->donatur)->post(route('donasi.store', $petak), [
        'jumlah_pohon' => 1,
        'metode_pembayaran_id' => MetodePembayaran::first()->id,
        'bukti_pembayaran' => UploadedFile::fake()->image('bukti.jpg'),
    ])->assertRedirect(route('lahan.show', $petak->lahan));

    expect(Donasi::count())->toBe(0);
});

test('donatur tidak bisa melihat donasi milik orang lain', function () {
    $orangLain = User::create(['name' => 'Lain', 'email' => 'lain@example.com', 'password' => 'password']);
    $donasi = Donasi::create([
        'user_id' => $orangLain->id,
        'petak_id' => Petak::first()->id,
        'nama_donatur' => 'Lain',
        'jumlah_pohon' => 1,
        'total_biaya' => 20000,
        'tanggal_donasi' => now(),
    ]);

    $this->actingAs($this->donatur)->get(route('riwayat.show', $donasi))->assertNotFound();
});

test('donatur bisa mengubah profil', function () {
    $this->actingAs($this->donatur)->put(route('profil.update'), [
        'name' => 'Abiyan Baru',
        'email' => 'abiyan@example.com',
        'no_hp' => '0899',
    ])->assertRedirect(route('profil'));

    expect($this->donatur->fresh()->name)->toBe('Abiyan Baru');
});
