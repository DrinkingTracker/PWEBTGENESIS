@extends('layouts.app')
@section('title', 'Konfirmasi Donasi')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/donasi.css') }}">
@endpush

@section('content')
<a class="Kembali" href="{{ route('lahan.show', $lahan) }}">
    <x-icon name="detail-lahan/arrow_back" /> Kembali ke {{ $lahan->nama }}
</a>

<div class="PageHeader">
    <div>
        <h1><x-icon name="donasi/volunteer_activism-fill" /> Konfirmasi Donasi</h1>
        <p>Periksa pilihan Anda, lakukan pembayaran, lalu unggah buktinya.</p>
    </div>
</div>

<form class="Donasi" method="POST" action="{{ route('donasi.store', $petak) }}" enctype="multipart/form-data">
    @csrf

    <section class="Card Donasi-ringkasan">
        <x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="Donasi-foto" />
        <h2>{{ $lahan->nama }}</h2>
        <p class="Teks-redup Teks-kecil">
            <x-icon name="detail-lahan/location_on" class="Icon--kecil" /> {{ $lahan->lokasi }}, {{ $lahan->provinsi }}
        </p>
        <p class="Donasi-slot">Slot <strong>{{ $petak->kode }}</strong> &middot; {{ $petak->blok }}</p>

        <span class="Form-field-label">Jumlah Pohon</span>
        <div class="Jumlah">
            <button class="Jumlah-tombol" type="button" data-ubah-jumlah="-1" title="Kurangi">
                <x-icon name="donasi/remove" />
            </button>
            <input type="number" name="jumlah_pohon" id="jumlah-pohon" min="1" max="100"
                   value="{{ old('jumlah_pohon', 1) }}" data-harga="{{ (int) $lahan->harga_per_pohon }}">
            <button class="Jumlah-tombol" type="button" data-ubah-jumlah="1" title="Tambah">
                <x-icon name="donasi/add" />
            </button>
        </div>

        <span class="Form-field-label">Total Donasi</span>
        <p class="Donasi-total" id="total-donasi">@rupiah($lahan->harga_per_pohon)</p>
        <p class="Teks-redup Teks-kecil">@rupiah($lahan->harga_per_pohon) per pohon</p>

        <label class="Form-field Donasi-pesan">
            <span>Pesan (opsional)</span>
            <textarea name="pesan" placeholder="Contoh: Untuk masa depan anak cucu kita">{{ old('pesan') }}</textarea>
        </label>
    </section>

    <section class="Card Donasi-bayar">
        <h3 class="Card-title Card-title--besar">Metode Pembayaran</h3>

        <div class="Metode">
            @forelse ($daftarMetode as $metode)
                <label class="Metode-pilihan">
                    <input type="radio" name="metode_pembayaran_id" value="{{ $metode->id }}"
                           @checked(old('metode_pembayaran_id', $daftarMetode->first()->id) == $metode->id)>
                    <x-icon :name="$metode->ikon()" class="Metode-ikon" />
                    <span class="Metode-nama">
                        {{ $metode->nama }}
                        <small>{{ $metode->labelTipe() }}</small>
                    </span>
                    <x-icon name="donasi/check_circle-fill" class="Metode-centang" />
                </label>

                <div class="Instruksi" data-instruksi="{{ $metode->id }}" hidden>
                    <strong>Instruksi Pembayaran</strong>
                    <ol>
                        <li>Lakukan pembayaran sebesar <b data-total-teks>@rupiah($lahan->harga_per_pohon)</b>
                            @if ($metode->nomor_tujuan)
                                ke <b>{{ $metode->nomor_tujuan }}</b>
                            @endif
                            @if ($metode->atas_nama)
                                a.n. <b>{{ $metode->atas_nama }}</b>
                            @endif
                        </li>
                        @if ($metode->instruksi)
                            <li>{{ $metode->instruksi }}</li>
                        @endif
                        <li>Unggah bukti pembayaran di bawah ini.</li>
                    </ol>
                </div>
            @empty
                <p class="Kosong">Belum ada metode pembayaran yang aktif. Silakan hubungi admin.</p>
            @endforelse
        </div>

        <label class="Unggah">
            <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png" required data-nama-file="nama-bukti">
            <x-icon name="donasi/cloud_upload" class="Unggah-ikon" />
            <strong>Unggah Bukti Pembayaran</strong>
            <span class="Teks-redup Teks-kecil" id="nama-bukti">PNG, JPG, maksimal 5MB</span>
        </label>

        <button class="Button Button--penuh" type="submit">
            <x-icon name="donasi/send" /> Konfirmasi Donasi
        </button>
    </section>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('js/donasi.js') }}"></script>
@endpush
