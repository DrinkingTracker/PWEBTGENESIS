@extends('layouts.admin')
@section('title', 'Detail Donasi')

@php
    $pembayaran = $donasi->pembayaran;
@endphp

@section('content')
<a class="Kembali" href="{{ route('admin.donasi.index') }}">
    <x-icon name="umum/aksi-umum/arrow_back" /> Kembali ke Kelola Donasi
</a>

<div class="PageHeader">
    <div>
        <h1>Detail Donasi #{{ $donasi->id }}</h1>
        <p>Dari {{ $donasi->nama_donatur }} pada {{ $donasi->tanggal_donasi->translatedFormat('d F Y, H:i') }}</p>
    </div>
    <span class="Badge {{ $donasi->statusKelas() }}">{{ $donasi->statusLabel() }}</span>
</div>

<div class="Grid Grid--2">
    <section class="Card">
        <h3 class="Card-title">Data Donasi</h3>
        <dl class="InfoRingkas">
            <div><dt>Nama Donatur</dt><dd>{{ $donasi->nama_donatur }}</dd></div>
            <div>
                <dt>Akun</dt>
                <dd>
                    @if ($donasi->user)
                        {{ $donasi->user->email }}
                    @else
                        Dicatat oleh admin
                    @endif
                </dd>
            </div>
            <div><dt>Lahan</dt><dd>{{ $donasi->petak->lahan->nama }}</dd></div>
            <div><dt>Slot</dt><dd>{{ $donasi->petak->kode }} ({{ $donasi->petak->blok }})</dd></div>
            <div><dt>Jumlah Pohon</dt><dd>{{ $donasi->jumlah_pohon }}</dd></div>
            <div><dt>Total Biaya</dt><dd>@rupiah($donasi->total_biaya)</dd></div>
            <div><dt>Pesan</dt><dd>{{ $donasi->pesan ?? '-' }}</dd></div>
            @if ($donasi->penanaman)
                <div><dt>Ditanam</dt><dd>{{ $donasi->penanaman->tanggal_tanam->translatedFormat('d M Y') }} ({{ $donasi->penanaman->progres }}%)</dd></div>
            @endif
        </dl>
        @if ($donasi->penanaman)
            <a class="Button Button--garis DetailTombol" href="{{ route('admin.penanaman.edit', $donasi->penanaman) }}">Lihat Data Penanaman</a>
        @endif
    </section>

    <section class="Card">
        <h3 class="Card-title">Pembayaran</h3>
        @if ($pembayaran)
            <dl class="InfoRingkas">
                <div><dt>Metode</dt><dd>{{ $pembayaran->metodePembayaran->nama }}</dd></div>
                <div><dt>Jumlah</dt><dd>@rupiah($pembayaran->jumlah)</dd></div>
                <div><dt>Status</dt><dd><span class="Badge {{ $pembayaran->kelasStatus() }}">{{ $pembayaran->labelStatus() }}</span></dd></div>
                @if ($pembayaran->verifikator)
                    <div><dt>Diverifikasi oleh</dt><dd>{{ $pembayaran->verifikator->nama }}, {{ $pembayaran->diverifikasi_pada->translatedFormat('d M Y H:i') }}</dd></div>
                @endif
                @if ($pembayaran->catatan)
                    <div><dt>Catatan</dt><dd>{{ $pembayaran->catatan }}</dd></div>
                @endif
            </dl>
            <a href="{{ asset($pembayaran->bukti_pembayaran) }}" target="_blank">
                <img class="BuktiBesar" src="{{ asset($pembayaran->bukti_pembayaran) }}" alt="Bukti pembayaran">
            </a>
        @else
            <p class="Kosong">Belum ada pembayaran.</p>
        @endif
    </section>
</div>
@endsection
