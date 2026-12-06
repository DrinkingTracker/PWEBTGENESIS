@extends('layouts.admin')
@section('title', 'Pengaturan')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Pengaturan</h1>
        <p>Atur akun admin, keamanan, dan metode pembayaran.</p>
    </div>
</div>

<div class="Grid Grid--2 DashboardBaris">
    <form class="Card" method="POST" action="{{ route('admin.pengaturan.profil') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <h3 class="Card-title Card-title--besar"><x-icon name="admin-pengaturan/manage_accounts" /> Informasi Akun</h3>

        <div class="AkunRingkas">
            <x-avatar :nama="$admin->nama" :foto="$admin->foto" class="AkunRingkas-foto" />
            <div>
                <strong>{{ $admin->nama }}</strong>
                <p class="Teks-redup">{{ $admin->email }}</p>
            </div>
        </div>

        <div class="Form-grid">
            <label class="Form-field">
                <span>Nama</span>
                <input type="text" name="nama" value="{{ old('nama', $admin->nama) }}" required>
            </label>
            <label class="Form-field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required>
            </label>
            <label class="Form-field">
                <span>No. HP</span>
                <input type="text" name="no_hp" value="{{ old('no_hp', $admin->no_hp) }}">
            </label>
            <label class="Form-field">
                <span>Jenis Kelamin</span>
                <select name="jenis_kelamin">
                    <option value="">-</option>
                    <option value="L" @selected(old('jenis_kelamin', $admin->jenis_kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $admin->jenis_kelamin) === 'P')>Perempuan</option>
                </select>
            </label>
            <label class="Form-field Form-field--penuh">
                <span>Foto Profil</span>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
            </label>
        </div>
        <div class="Form-actions">
            <button class="Button" type="submit"><x-icon name="admin-pengaturan/save" /> Ubah Profil</button>
        </div>
    </form>

    <form class="Card" method="POST" action="{{ route('admin.pengaturan.password') }}">
        @csrf
        @method('PUT')
        <h3 class="Card-title Card-title--besar"><x-icon name="admin-pengaturan/security" /> Ubah Kata Sandi</h3>

        <div class="Stack StackForm">
            <label class="Form-field InputMata">
                <span>Kata Sandi Lama</span>
                <input type="password" name="password_lama" required>
                <button type="button" data-toggle-password title="Tampilkan"><x-icon name="admin-pengaturan/visibility" /></button>
            </label>
            <label class="Form-field InputMata">
                <span>Kata Sandi Baru</span>
                <input type="password" name="password" required>
                <button type="button" data-toggle-password title="Tampilkan"><x-icon name="admin-pengaturan/visibility" /></button>
            </label>
            <label class="Form-field InputMata">
                <span>Konfirmasi Kata Sandi</span>
                <input type="password" name="password_confirmation" required>
                <button type="button" data-toggle-password title="Tampilkan"><x-icon name="admin-pengaturan/visibility" /></button>
            </label>
        </div>
        <div class="Form-actions">
            <button class="Button" type="submit"><x-icon name="admin-pengaturan/lock" /> Simpan Perubahan</button>
        </div>
    </form>
</div>

<section class="Card">
    <div class="Card-header">
        <h3 class="Card-title Card-title--besar"><x-icon name="donasi/payments" /> Metode Pembayaran</h3>
        <button class="Button" type="button" data-metode-baru>
            <x-icon name="umum/aksi-umum/add" /> Tambah Metode
        </button>
    </div>

    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Nomor Tujuan</th>
                    <th>Atas Nama</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarMetode as $metode)
                    <tr>
                        <td><strong>{{ $metode->nama }}</strong></td>
                        <td>{{ $metode->labelTipe() }}</td>
                        <td>{{ $metode->nomor_tujuan ?? '-' }}</td>
                        <td>{{ $metode->atas_nama ?? '-' }}</td>
                        <td>
                            @if ($metode->aktif)
                                <span class="Badge Badge--hijau">Aktif</span>
                            @else
                                <span class="Badge Badge--abu">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="Aksi">
                                <button class="AksiTombol" type="button" title="Ubah"
                                        data-metode-ubah="{{ route('admin.metode.update', $metode) }}"
                                        data-nama="{{ $metode->nama }}"
                                        data-tipe="{{ $metode->tipe }}"
                                        data-nomor="{{ $metode->nomor_tujuan }}"
                                        data-atas-nama="{{ $metode->atas_nama }}"
                                        data-instruksi="{{ $metode->instruksi }}"
                                        @if ($metode->aktif) data-aktif @endif>
                                    <x-icon name="umum/aksi-umum/edit" />
                                </button>
                                <form method="POST" action="{{ route('admin.metode.destroy', $metode) }}"
                                      onsubmit="return confirm('Hapus metode {{ $metode->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="AksiTombol AksiTombol--merah" type="submit" title="Hapus">
                                        <x-icon name="umum/aksi-umum/delete" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="Table-kosong" colspan="6">Belum ada metode pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<dialog class="Modal" id="modal-metode">
    <form method="POST" id="form-metode" action="{{ route('admin.metode.store') }}" data-url-tambah="{{ route('admin.metode.store') }}">
        @csrf
        <input type="hidden" name="_method" id="metode-method" value="POST">
        <h2 class="Modal-title" id="metode-judul">Tambah Metode Pembayaran</h2>

        <div class="Form-grid">
            <label class="Form-field">
                <span>Nama</span>
                <input type="text" name="nama" id="metode-nama" placeholder="contoh: Bank BRI" required>
            </label>
            <label class="Form-field">
                <span>Tipe</span>
                <select name="tipe" id="metode-tipe" required>
                    @foreach (\App\Models\MetodePembayaran::TIPE as $nilai => $label)
                        <option value="{{ $nilai }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="Form-field">
                <span>Nomor Tujuan</span>
                <input type="text" name="nomor_tujuan" id="metode-nomor" placeholder="No. rekening / no. e-wallet">
            </label>
            <label class="Form-field">
                <span>Atas Nama</span>
                <input type="text" name="atas_nama" id="metode-atas-nama">
            </label>
            <label class="Form-field Form-field--penuh">
                <span>Instruksi Tambahan</span>
                <textarea name="instruksi" id="metode-instruksi" placeholder="contoh: Cantumkan kode slot pada berita transfer"></textarea>
            </label>
            <label class="Checkbox">
                <input type="checkbox" name="aktif" value="1" id="metode-aktif" checked>
                Aktif (tampil di halaman donasi)
            </label>
        </div>

        <div class="Form-actions">
            <button class="Button Button--abu" type="button" onclick="this.closest('dialog').close()">Batal</button>
            <button class="Button" type="submit">Simpan</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
    <script src="{{ asset('js/password.js') }}"></script>
    <script src="{{ asset('js/metode.js') }}"></script>
@endpush
