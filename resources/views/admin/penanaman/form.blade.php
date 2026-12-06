{{-- Satu form untuk mencatat dan mengubah penanaman --}}
@extends('layouts.admin')

@php
    $modeUbah = $penanaman->exists;
@endphp

@if ($modeUbah)
    @section('title', 'Ubah Penanaman')
@else
    @section('title', 'Catat Penanaman')
@endif

@section('content')
<a class="Kembali" href="{{ route('admin.penanaman.index') }}">
    <x-icon name="umum/aksi-umum/arrow_back" /> Kembali ke Riwayat Penanaman
</a>

<div class="PageHeader">
    <div>
        @if ($modeUbah)
            <h1>Ubah Penanaman</h1>
            <p>
                {{ $penanaman->donasi->nama_donatur }} &middot; {{ $penanaman->donasi->petak->lahan->nama }}
                slot {{ $penanaman->donasi->petak->kode }} &middot; {{ $penanaman->donasi->jumlah_pohon }} pohon
            </p>
        @else
            <h1>Catat Penanaman</h1>
            <p>Pilih donasi terverifikasi yang pohonnya sudah ditanam.</p>
        @endif
    </div>
</div>

@if ($modeUbah)
    <form class="Card" method="POST" action="{{ route('admin.penanaman.update', $penanaman) }}">
    @method('PUT')
@else
    <form class="Card" method="POST" action="{{ route('admin.penanaman.store') }}">
@endif
    @csrf

    <div class="Form-grid">
        @if (! $modeUbah)
            <label class="Form-field Form-field--penuh">
                <span>Donasi</span>
                <select name="donasi_id" required>
                    <option value="">Pilih donasi yang siap ditanam</option>
                    @foreach ($daftarDonasi as $donasi)
                        <option value="{{ $donasi->id }}" @selected(old('donasi_id') == $donasi->id)>
                            {{ $donasi->nama_donatur }} - {{ $donasi->petak->lahan->nama }} slot {{ $donasi->petak->kode }} ({{ $donasi->jumlah_pohon }} pohon)
                        </option>
                    @endforeach
                </select>
                @if ($daftarDonasi->isEmpty())
                    <small>Tidak ada donasi terverifikasi yang menunggu penanaman.</small>
                @endif
            </label>
        @endif

        <label class="Form-field">
            <span>Tanggal Tanam</span>
            <input type="date" name="tanggal_tanam" value="{{ old('tanggal_tanam', $penanaman->tanggal_tanam->format('Y-m-d')) }}" required>
        </label>
        <label class="Form-field">
            <span>Status</span>
            <select name="status" required>
                @foreach (\App\Models\Penanaman::STATUS as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('status', $penanaman->status) === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="Form-field">
            <span>Progres Pertumbuhan (%)</span>
            <input type="number" name="progres" min="0" max="100" value="{{ old('progres', $penanaman->progres) }}" required>
        </label>
        <label class="Form-field Form-field--penuh">
            <span>Catatan untuk donatur</span>
            <textarea name="catatan" placeholder="contoh: Pohon telah ditanam dengan baik dan sedang dalam tahap pemantauan.">{{ old('catatan', $penanaman->catatan) }}</textarea>
        </label>
    </div>

    <div class="Form-actions">
        <a class="Button Button--abu" href="{{ route('admin.penanaman.index') }}">Batal</a>
        <button class="Button" type="submit">Simpan</button>
    </div>
</form>

@if ($modeUbah)
    <section class="Card Galeri-admin">
        <div class="Card-header">
            <h3 class="Card-title Card-title--besar"><x-icon name="pemantauan-penanaman/photo_camera-fill" /> Dokumentasi Penanaman</h3>
        </div>

        <div class="GaleriAdmin">
            @forelse ($penanaman->portofolio as $dokumentasi)
                <figure>
                    <img src="{{ asset($dokumentasi->foto) }}" alt="{{ $dokumentasi->judul }}">
                    <figcaption>
                        <strong>{{ $dokumentasi->judul }}</strong><br>
                        {{ $dokumentasi->tanggal_update->translatedFormat('d M Y') }}
                    </figcaption>
                    <form method="POST" action="{{ route('admin.penanaman.dokumentasi.destroy', $dokumentasi) }}" onsubmit="return confirm('Hapus foto dokumentasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="AksiTombol AksiTombol--merah" type="submit" title="Hapus">
                            <x-icon name="umum/aksi-umum/delete" />
                        </button>
                    </form>
                </figure>
            @empty
                <p class="Teks-redup">Belum ada foto dokumentasi.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.penanaman.dokumentasi.store', $penanaman) }}" enctype="multipart/form-data">
            @csrf
            <div class="Form-grid">
                <label class="Form-field">
                    <span>Judul</span>
                    <input type="text" name="judul" placeholder="contoh: Penanaman bibit" required>
                </label>
                <label class="Form-field">
                    <span>Tanggal</span>
                    <input type="date" name="tanggal_update" value="{{ now()->format('Y-m-d') }}" required>
                </label>
                <label class="Form-field">
                    <span>Foto</span>
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png" required>
                </label>
                <label class="Form-field">
                    <span>Deskripsi (opsional)</span>
                    <input type="text" name="deskripsi">
                </label>
            </div>
            <div class="Form-actions">
                <button class="Button" type="submit"><x-icon name="umum/aksi-umum/add" /> Tambah Dokumentasi</button>
            </div>
        </form>
    </section>
@endif
@endsection
