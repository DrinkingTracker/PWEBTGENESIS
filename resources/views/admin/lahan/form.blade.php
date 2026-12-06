{{-- Satu form untuk tambah dan ubah lahan --}}
@extends('layouts.admin')

@php
    $modeUbah = $lahan->exists;
@endphp

@if ($modeUbah)
    @section('title', 'Ubah Lahan')
@else
    @section('title', 'Tambah Lahan')
@endif

@section('content')
<a class="Kembali" href="{{ route('admin.lahan.index') }}">
    <x-icon name="umum/aksi-umum/arrow_back" /> Kembali ke Kelola Lahan
</a>

<div class="PageHeader">
    <div>
        @if ($modeUbah)
            <h1>Ubah Lahan</h1>
            <p>Perbarui data {{ $lahan->nama }}.</p>
        @else
            <h1>Tambah Lahan</h1>
            <p>Isi data lahan baru beserta ukuran grid slotnya.</p>
        @endif
    </div>
</div>

@if ($modeUbah)
    <form class="Card" method="POST" action="{{ route('admin.lahan.update', $lahan) }}" enctype="multipart/form-data">
    @method('PUT')
@else
    <form class="Card" method="POST" action="{{ route('admin.lahan.store') }}" enctype="multipart/form-data">
@endif
    @csrf

    <div class="Form-grid">
        <label class="Form-field">
            <span>Kode Lahan</span>
            <input type="text" name="kode" value="{{ old('kode', $lahan->kode) }}" placeholder="contoh: JBR-01" required>
        </label>
        <label class="Form-field">
            <span>Nama Lahan</span>
            <input type="text" name="nama" value="{{ old('nama', $lahan->nama) }}" placeholder="contoh: Kawasan Hutan Jember" required>
        </label>
        <label class="Form-field">
            <span>Lokasi (kota/kabupaten)</span>
            <input type="text" name="lokasi" value="{{ old('lokasi', $lahan->lokasi) }}" placeholder="contoh: Jember" required>
        </label>
        <label class="Form-field">
            <span>Provinsi</span>
            <select name="provinsi" required>
                <option value="">Pilih provinsi</option>
                @foreach (\App\Models\Lahan::DAFTAR_PROVINSI as $provinsi)
                    <option value="{{ $provinsi }}" @selected(old('provinsi', $lahan->provinsi) === $provinsi)>{{ $provinsi }}</option>
                @endforeach
            </select>
        </label>
        <label class="Form-field">
            <span>Luas (hektare)</span>
            <input type="number" name="luas_hektare" step="0.01" min="0.01" value="{{ old('luas_hektare', $lahan->luas_hektare) }}" required>
        </label>
        <label class="Form-field">
            <span>Harga per Pohon (Rp)</span>
            <input type="number" name="harga_per_pohon" step="1000" min="1000" value="{{ old('harga_per_pohon', (int) $lahan->harga_per_pohon) }}" required>
        </label>
        <label class="Form-field">
            <span>Kondisi Lahan</span>
            <input type="text" name="kondisi" value="{{ old('kondisi', $lahan->kondisi) }}" placeholder="contoh: Lahan kritis, degradasi sedang">
        </label>
        <label class="Form-field">
            <span>Status</span>
            <select name="status" required>
                <option value="aktif" @selected(old('status', $lahan->status) === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $lahan->status) === 'nonaktif')>Nonaktif</option>
            </select>
        </label>
        <label class="Form-field Form-field--penuh">
            <span>Deskripsi</span>
            <textarea name="deskripsi" placeholder="Ceritakan kondisi dan alasan lahan ini perlu dihijaukan">{{ old('deskripsi', $lahan->deskripsi) }}</textarea>
        </label>
        <label class="Form-field">
            <span>Foto Utama</span>
            <input type="file" name="foto" accept=".jpg,.jpeg,.png">
            <small>JPG/PNG, maks. 5MB. @if ($modeUbah) Kosongkan jika tidak diganti. @endif</small>
        </label>
        @if ($modeUbah)
            <div class="Form-field">
                <span>Foto Saat Ini</span>
                <x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="FotoPratinjau" />
            </div>
        @else
            <div class="Form-field">
                <span>Ukuran Grid Slot</span>
                <div class="GridUkuran">
                    <input type="number" name="jumlah_baris" min="1" max="26" value="{{ old('jumlah_baris', 3) }}" required>
                    <span>baris &times;</span>
                    <input type="number" name="jumlah_kolom" min="1" max="20" value="{{ old('jumlah_kolom', 5) }}" required>
                    <span>kolom</span>
                </div>
                <small>Slot dibuat otomatis dengan kode A1, A2, ... B1, B2, dan seterusnya.</small>
            </div>
        @endif
    </div>

    <div class="Form-actions">
        <a class="Button Button--abu" href="{{ route('admin.lahan.index') }}">Batal</a>
        <button class="Button" type="submit">Simpan</button>
    </div>
</form>

@if ($modeUbah)
    <section class="Card Galeri-admin">
        <div class="Card-header">
            <h3 class="Card-title Card-title--besar"><x-icon name="detail-lahan/photo_library" /> Galeri Foto</h3>
        </div>

        <div class="GaleriAdmin">
            @forelse ($lahan->fotoGaleri as $foto)
                <figure>
                    <img src="{{ asset($foto->foto) }}" alt="{{ $foto->keterangan }}">
                    <figcaption>{{ $foto->keterangan }}</figcaption>
                    <form method="POST" action="{{ route('admin.lahan.foto.destroy', $foto) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="AksiTombol AksiTombol--merah" type="submit" title="Hapus foto">
                            <x-icon name="umum/aksi-umum/delete" />
                        </button>
                    </form>
                </figure>
            @empty
                <p class="Teks-redup">Belum ada foto galeri.</p>
            @endforelse
        </div>

        <form class="Filter GaleriAdmin-form" method="POST" action="{{ route('admin.lahan.foto.store', $lahan) }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="foto_galeri" accept=".jpg,.jpeg,.png" required>
            <input type="text" name="keterangan" placeholder="Keterangan foto (opsional)">
            <button class="Button" type="submit"><x-icon name="umum/aksi-umum/add" /> Tambah Foto</button>
        </form>
    </section>
@endif
@endsection
