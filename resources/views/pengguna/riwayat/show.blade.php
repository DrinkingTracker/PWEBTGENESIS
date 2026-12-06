@extends('layouts.app')
@section('title', 'Pemantauan Penanaman')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
@endpush

@php
    $lahan = $donasi->petak->lahan;
    $pembayaran = $donasi->pembayaran;
    $penanaman = $donasi->penanaman;
    $tahap = $donasi->tahapPemantauan();
@endphp

@section('content')
<a class="Kembali" href="{{ route('riwayat.index') }}">
    <x-icon name="detail-lahan/arrow_back" /> Kembali ke Riwayat
</a>

<div class="PageHeader">
    <div>
        <h1><x-icon name="pemantauan-penanaman/psychiatry-fill" /> Pemantauan Penanaman</h1>
        <p>Pantau perkembangan penanaman di lokasi yang Anda pilih.</p>
    </div>
    <span class="Badge {{ $donasi->statusKelas() }} Badge--besar">{{ $donasi->statusLabel() }}</span>
</div>

<section class="Card Pantau">
    <x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="Pantau-foto" />

    <div class="Pantau-info">
        <h2>{{ $lahan->nama }}</h2>
        <p class="Teks-redup">
            <x-icon name="pemantauan-penanaman/location_on" class="Icon--kecil" />
            {{ $lahan->lokasi }}, {{ $lahan->provinsi }} &middot; Slot {{ $donasi->petak->kode }}
        </p>

        <dl class="Pantau-detail">
            <div><dt>Tanggal donasi</dt><dd>{{ $donasi->tanggal_donasi->translatedFormat('d F Y') }}</dd></div>
            <div><dt>Jumlah pohon</dt><dd>{{ $donasi->jumlah_pohon }} pohon</dd></div>
            <div><dt>Total donasi</dt><dd>@rupiah($donasi->total_biaya)</dd></div>
            @if ($pembayaran)
                <div><dt>Metode</dt><dd>{{ $pembayaran->metodePembayaran->nama }}</dd></div>
            @endif
        </dl>

        <ol class="Timeline">
            <li @class(['is-selesai' => $tahap >= 1])>
                <span class="Timeline-titik"><x-icon name="pemantauan-penanaman/verified-fill" /></span>
                <strong>Donasi Terverifikasi</strong>
                @if ($tahap >= 1 && $pembayaran->diverifikasi_pada)
                    <small>{{ $pembayaran->diverifikasi_pada->translatedFormat('d M Y') }}</small>
                @elseif ($tahap >= 1)
                    <small>sudah diverifikasi</small>
                @else
                    <small>menunggu</small>
                @endif
            </li>
            <li @class(['is-selesai' => $tahap >= 2])>
                <span class="Timeline-titik"><x-icon name="pemantauan-penanaman/psychiatry-fill" /></span>
                <strong>Penanaman Dilakukan</strong>
                @if ($tahap >= 2)
                    <small>{{ $penanaman->tanggal_tanam->translatedFormat('d M Y') }}</small>
                @else
                    <small>belum</small>
                @endif
            </li>
            <li @class(['is-selesai' => $tahap >= 3])>
                <span class="Timeline-titik"><x-icon name="pemantauan-penanaman/monitoring" /></span>
                <strong>Pemantauan Berkala</strong>
                @if ($tahap >= 3)
                    <small>{{ $penanaman->labelStatus() }}</small>
                @else
                    <small>belum</small>
                @endif
            </li>
        </ol>

        @if ($penanaman)
            <div class="Pantau-progres">
                <span>Progres pertumbuhan</span>
                <strong>{{ $penanaman->progres }}%</strong>
            </div>
            <div class="Progress"><div class="Progress-isi" style="width: {{ $penanaman->progres }}%"></div></div>
        @endif
    </div>
</section>

@if ($pembayaran && $pembayaran->status === 'ditolak')
    <div class="Alert Alert--gagal">
        <x-icon name="pemantauan-penanaman/info-fill" />
        <span>
            Bukti pembayaran ditolak oleh admin.
            @if ($pembayaran->catatan)
                Alasan: {{ $pembayaran->catatan }}
            @endif
        </span>
    </div>
@endif

@if ($penanaman && $penanaman->catatan)
    <div class="Alert Alert--sukses">
        <x-icon name="pemantauan-penanaman/info-fill" />
        <span><strong>Catatan:</strong> {{ $penanaman->catatan }}</span>
    </div>
@endif

<section class="Card">
    <div class="Card-header">
        <h3 class="Card-title Card-title--besar"><x-icon name="pemantauan-penanaman/photo_camera-fill" /> Dokumentasi Penanaman</h3>
    </div>

    @if ($penanaman && $penanaman->portofolio->isNotEmpty())
        <div class="Dokumentasi">
            @foreach ($penanaman->portofolio as $dokumentasi)
                <figure>
                    <a href="{{ asset($dokumentasi->foto) }}" target="_blank">
                        <img src="{{ asset($dokumentasi->foto) }}" alt="{{ $dokumentasi->judul }}">
                    </a>
                    <figcaption>
                        <strong>{{ $dokumentasi->judul }}</strong>
                        <small>{{ $dokumentasi->tanggal_update->translatedFormat('d M Y') }}</small>
                        @if ($dokumentasi->deskripsi)
                            <span>{{ $dokumentasi->deskripsi }}</span>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @else
        <p class="Kosong">Dokumentasi akan muncul setelah pohon Anda ditanam.</p>
    @endif
</section>
@endsection
