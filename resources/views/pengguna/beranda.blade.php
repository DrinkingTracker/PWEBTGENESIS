@extends('layouts.app')
@section('title', 'Beranda')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
@endpush

@section('content')
<section class="Hero" style="--poster: url('{{ asset('localassets/video/earth-poster.jpg') }}')">
    <video class="Hero-video" autoplay muted loop playsinline aria-hidden="true"
           poster="{{ asset('localassets/video/earth-poster.jpg') }}">
        <source src="{{ asset('localassets/video/earth-web.mp4') }}" type="video/mp4">
    </video>

    <div class="Hero-teks">
        <h1>TerraGenesis</h1>
        <h2>Satu Langkah Kecil,<br>Untuk Bumi yang Lebih Hijau</h2>
        <p>Beli pohon, pilih lahan, dan bantu penghijauan bersama kami. Setiap pohon yang Anda donasikan ditanam dan dipantau hingga tumbuh.</p>
        <a class="Button Hero-tombol" href="{{ route('lahan.index') }}"> Mulai Sekarang <x-icon name="beranda/arrow_forward" />
        </a>
    </div>
</section>

<section class="Card Ringkasan">
    <h3 class="Card-title">Ringkasan Program</h3>
    <div class="Grid Grid--3">
        <div class="Stat">
            <span class="Stat-ikon"><x-icon name="beranda/park-fill" /></span>
            <div>
                <p class="Stat-nilai">{{ number_format($pohonDitanam, 0, ',', '.') }}</p>
                <p class="Stat-label">Pohon Ditanam</p>
            </div>
        </div>
        <div class="Stat">
            <span class="Stat-ikon"><x-icon name="beranda/location_on-fill" /></span>
            <div>
                <p class="Stat-nilai">{{ $lahanTersedia }}</p>
                <p class="Stat-label">Lahan Tersedia</p>
            </div>
        </div>
        <div class="Stat">
            <span class="Stat-ikon"><x-icon name="beranda/groups-fill" /></span>
            <div>
                <p class="Stat-nilai">{{ number_format($jumlahDonatur, 0, ',', '.') }}</p>
                <p class="Stat-label">Donatur</p>
            </div>
        </div>
    </div>
</section>

<section class="Card">
    <div class="Card-header">
        <h3 class="Card-title Card-title--besar"><x-icon name="beranda/landscape-fill" /> Lahan Prioritas</h3>
        <a class="Link" href="{{ route('lahan.index') }}">Lihat Semua <x-icon name="beranda/arrow_forward" /></a>
    </div>

    <div class="LahanList">
        @forelse ($lahanPrioritas as $lahan)
            <article class="LahanItem">
                <x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="LahanItem-foto" />
                <div class="LahanItem-info">
                    <h4>{{ $lahan->nama }}</h4>
                    <p class="Teks-redup Teks-kecil">
                        <x-icon name="beranda/location_on" class="Icon--kecil" /> {{ $lahan->lokasi }}, {{ $lahan->provinsi }}
                    </p>
                    <p class="Teks-kecil">{{ $lahan->persenTerisi() }}% lahan telah ditanami</p>
                    <div class="Progress"><div class="Progress-isi" style="width: {{ $lahan->persenTerisi() }}%"></div></div>
                </div>
                <a class="Button Button--kecil" href="{{ route('lahan.show', $lahan) }}">Pilih Lahan</a>
            </article>
        @empty
            <p class="Kosong">Belum ada lahan yang tersedia.</p>
        @endforelse
    </div>
</section>
@endsection
