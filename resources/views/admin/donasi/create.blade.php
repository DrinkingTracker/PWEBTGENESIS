@extends('layouts.admin')
@section('title', 'Tambah Donasi')

@section('content')
<a class="Kembali" href="{{ route('admin.donasi.index') }}">
    <x-icon name="umum/aksi-umum/arrow_back" /> Kembali ke Kelola Donasi
</a>

<div class="PageHeader">
    <div>
        <h1>Tambah Donasi</h1>
        <p>Catat donasi yang dibayar langsung ke admin. Donasi ini otomatis berstatus terverifikasi.</p>
    </div>
</div>

<form class="Card" method="POST" action="{{ route('admin.donasi.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="Form-grid">
        <label class="Form-field">
            <span>Nama Donatur</span>
            <input type="text" name="nama_donatur" value="{{ old('nama_donatur') }}" required>
        </label>
        <label class="Form-field">
            <span>Lahan &amp; Slot</span>
            <select name="petak_id" required>
                <option value="">Pilih slot yang tersedia</option>
                @foreach ($daftarLahan as $lahan)
                    @if ($lahan->petak->isNotEmpty())
                        <optgroup label="{{ $lahan->nama }} (@rupiah($lahan->harga_per_pohon)/pohon)">
                            @foreach ($lahan->petak as $slot)
                                <option value="{{ $slot->id }}" @selected(old('petak_id') == $slot->id)>{{ $lahan->nama }} - {{ $slot->kode }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
        </label>
        <label class="Form-field">
            <span>Jumlah Pohon</span>
            <input type="number" name="jumlah_pohon" min="1" max="100" value="{{ old('jumlah_pohon', 1) }}" required>
            <small>Total biaya dihitung otomatis dari harga per pohon lahan.</small>
        </label>
        <label class="Form-field">
            <span>Metode Pembayaran</span>
            <select name="metode_pembayaran_id" required>
                @foreach ($daftarMetode as $metode)
                    <option value="{{ $metode->id }}" @selected(old('metode_pembayaran_id') == $metode->id)>{{ $metode->nama }} ({{ $metode->labelTipe() }})</option>
                @endforeach
            </select>
        </label>
        <label class="Form-field">
            <span>Bukti Pembayaran</span>
            <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png" required>
            <small>JPG/PNG, maks. 5MB.</small>
        </label>
        <label class="Form-field">
            <span>Pesan (opsional)</span>
            <input type="text" name="pesan" value="{{ old('pesan') }}">
        </label>
    </div>

    <div class="Form-actions">
        <a class="Button Button--abu" href="{{ route('admin.donasi.index') }}">Batal</a>
        <button class="Button" type="submit">Simpan Donasi</button>
    </div>
</form>
@endsection
