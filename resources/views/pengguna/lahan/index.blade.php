@extends('layouts.app')
@section('title', 'Peta Lahan')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lahan.css') }}">
@endpush

@section('content')
<div class="PageHeader">
    <div>
        <h1><x-icon name="peta-lahan/location_on-fill" /> Peta Lahan</h1>
        <p>Pilih wilayah yang masih membutuhkan pohon. Klik provinsi berwarna biru untuk melihat lahannya.</p>
    </div>
    @if ($provinsiDipilih)
        <a class="Button Button--garis" href="{{ route('lahan.index') }}">
            <x-icon name="umum/aksi-umum/close" /> Tampilkan semua provinsi
        </a>
    @endif
</div>

<section class="Card PetaCard">
    <x-peta-indonesia :provinsi-berlahan="$provinsiBerlahan" :provinsi-dipilih="$provinsiDipilih" :bisa-diklik="true" />
    <div class="Legenda">
        <span><i></i> Butuh penanaman</span>
        <span><i class="is-dipilih"></i> Provinsi dipilih</span>
        <span><i class="is-kosong"></i> Belum ada lahan</span>
    </div>
</section>

<h2 class="JudulBagian">
    @if ($provinsiDipilih)
        Lahan di {{ $provinsiDipilih }}
    @else
        Semua Lahan
    @endif
</h2>

<div class="Grid Grid--3">
    @forelse ($daftarLahan as $lahan)
        <article class="Card LahanCard">
            <x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="LahanCard-foto" />
            <span class="LahanCard-persen">{{ $lahan->persenTerisi() }}% Terisi</span>

            <h3>{{ $lahan->nama }}</h3>
            <p class="Teks-redup Teks-kecil">{{ $lahan->lokasi }}, {{ $lahan->provinsi }}</p>

            <dl class="LahanCard-info">
                <div>
                    <dt>Luas</dt>
                    <dd>{{ (float) $lahan->luas_hektare }} Ha</dd>
                </div>
                <div>
                    <dt>Slot tersedia</dt>
                    <dd>{{ $lahan->jumlahSlotTersedia() }}</dd>
                </div>
                <div>
                    <dt>Harga/pohon</dt>
                    <dd>@rupiah($lahan->harga_per_pohon)</dd>
                </div>
            </dl>

            <a class="Button Button--penuh" href="{{ route('lahan.show', $lahan) }}">
                Pilih Lokasi <x-icon name="peta-lahan/arrow_forward" />
            </a>
        </article>
    @empty
        <p class="Card Kosong">Belum ada lahan di wilayah ini.</p>
    @endforelse
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/peta.js') }}"></script>
@endpush
