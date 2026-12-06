@extends('layouts.app')
@section('title', 'Dashboard Pengguna')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
@endpush

@section('content')
<div class="PageHeader">
    <div>
        <h1><x-icon name="dashboard-pengguna/dashboard-fill" /> Dashboard Pengguna</h1>
        <p>Terima kasih telah menjadi bagian dari penghijauan bumi.</p>
    </div>
</div>

<section class="Card Profil">
    <x-avatar :nama="$user->name" :foto="$user->foto" class="Profil-foto" />
    <div class="Profil-info">
        <h2>{{ $user->name }}</h2>
        <p class="Teks-redup">{{ $user->email }}</p>
        @if ($user->no_hp)
            <p class="Teks-redup Teks-kecil">{{ $user->no_hp }}</p>
        @endif
    </div>
    <button class="Button" type="button" onclick="document.getElementById('modal-profil').showModal()">
        <x-icon name="dashboard-pengguna/edit" /> Edit Profil
    </button>
</section>

<div class="Grid Grid--3 Profil-stat">
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="dashboard-pengguna/park-fill" /></span>
        <div>
            <p class="Stat-nilai">{{ $totalPohon }}</p>
            <p class="Stat-label">Pohon Dibeli</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="dashboard-pengguna/payments-fill" /></span>
        <div>
            <p class="Stat-nilai">@rupiah($totalDonasi)</p>
            <p class="Stat-label">Total Donasi</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="dashboard-pengguna/location_on-fill" /></span>
        <div>
            <p class="Stat-nilai">{{ $jumlahLokasi }}</p>
            <p class="Stat-label">Lokasi Dipilih</p>
        </div>
    </div>
</div>

<section class="Card Profil-riwayat">
    <div class="Card-header">
        <h3 class="Card-title Card-title--besar"><x-icon name="dashboard-pengguna/receipt_long" /> Riwayat Donasi</h3>
        <a class="Link" href="{{ route('riwayat.index') }}">Lihat Semua <x-icon name="beranda/arrow_forward" /></a>
    </div>
    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Jumlah Pohon</th>
                    <th>Nominal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donasiTerbaru as $donasi)
                    <tr>
                        <td>{{ $donasi->tanggal_donasi->translatedFormat('d M Y') }}</td>
                        <td><a class="Link" href="{{ route('riwayat.show', $donasi) }}">{{ $donasi->petak->lahan->nama }}</a></td>
                        <td>{{ $donasi->jumlah_pohon }}</td>
                        <td>@rupiah($donasi->total_biaya)</td>
                        <td><span class="Badge {{ $donasi->statusKelas() }}">{{ $donasi->statusLabel() }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td class="Table-kosong" colspan="5">Belum ada donasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<dialog class="Modal" id="modal-profil">
    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <h2 class="Modal-title">Edit Profil</h2>

        <div class="Form-grid">
            <label class="Form-field Form-field--penuh">
                <span>Nama</span>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </label>
            <label class="Form-field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </label>
            <label class="Form-field">
                <span>No. HP</span>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
            </label>
            <label class="Form-field Form-field--penuh">
                <span>Foto Profil</span>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
                <small>Kosongkan jika tidak ingin mengganti foto. Maks. 2MB.</small>
            </label>
            <label class="Form-field Form-field--penuh">
                <span>Password Lama</span>
                <input type="password" name="password_lama">
                <small>Isi bagian password hanya jika ingin mengganti password.</small>
            </label>
            <label class="Form-field">
                <span>Password Baru</span>
                <input type="password" name="password">
            </label>
            <label class="Form-field">
                <span>Ulangi Password Baru</span>
                <input type="password" name="password_confirmation">
            </label>
        </div>

        <div class="Form-actions">
            <button class="Button Button--abu" type="button" onclick="this.closest('dialog').close()">Batal</button>
            <button class="Button" type="submit">Simpan</button>
        </div>
    </form>
</dialog>
@endsection

@if ($errors->any())
    @push('scripts')
        {{-- buka kembali form jika ada isian yang salah --}}
        <script>document.getElementById('modal-profil').showModal();</script>
    @endpush
@endif
