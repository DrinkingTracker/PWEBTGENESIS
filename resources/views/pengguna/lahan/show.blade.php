@extends('layouts.app')
@section('title', $lahan->nama)
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/lahan.css') }}">
@endpush

@section('content')
<a class="Kembali" href="{{ route('lahan.index') }}">
    <x-icon name="detail-lahan/arrow_back" /> Kembali ke Peta Lahan
</a>

<div class="PageHeader">
    <div>
        <h1><x-icon name="detail-lahan/landscape-fill" /> Detail Lokasi</h1>
        <p>Pilih slot yang masih tersedia untuk menanam pohon Anda.</p>
    </div>
</div>

<div class="Detail">
    <section class="Card Detail-utama">
        <div class="Detail-fotoWrap">
            <x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="Detail-foto" />
            <span class="LahanCard-persen">{{ $lahan->persenTerisi() }}% Terisi</span>
        </div>

        @if ($lahan->fotoGaleri->isNotEmpty())
            <div class="Galeri">
                @foreach ($lahan->fotoGaleri as $foto)
                    <a href="{{ asset($foto->foto) }}" target="_blank" title="{{ $foto->keterangan }}">
                        <img src="{{ asset($foto->foto) }}" alt="{{ $foto->keterangan }}">
                    </a>
                @endforeach
            </div>
        @endif

        <h2 class="Detail-nama">{{ $lahan->nama }}</h2>
        <p class="Teks-redup">
            <x-icon name="detail-lahan/location_on" class="Icon--kecil" /> {{ $lahan->lokasi }}, {{ $lahan->provinsi }}
        </p>

        @if ($lahan->deskripsi)
            <p class="Detail-deskripsi">{{ $lahan->deskripsi }}</p>
        @endif
    </section>

    <aside class="Stack">
        <section class="Card Harga">
            <x-icon name="detail-lahan/park-fill" class="Harga-ikon" />
            <div>
                <p class="Teks-redup">Harga per Pohon</p>
                <p class="Harga-nilai">@rupiah($lahan->harga_per_pohon)</p>
            </div>
        </section>

        <section class="Card">
            <dl class="InfoList">
                <div>
                    <dt><x-icon name="detail-lahan/straighten" /> Luas Area</dt>
                    <dd>{{ (float) $lahan->luas_hektare }} Hektare</dd>
                </div>
                <div>
                    <dt><x-icon name="detail-lahan/landscape" /> Kondisi Lahan</dt>
                    <dd>{{ $lahan->kondisi ?? '-' }}</dd>
                </div>
                <div>
                    <dt><x-icon name="detail-lahan/check_circle" /> Slot Tersedia</dt>
                    <dd>{{ $lahan->jumlahSlotTersedia() }} dari {{ $lahan->petak->count() }}</dd>
                </div>
            </dl>
        </section>
    </aside>
</div>

<section class="Card">
    <div class="Card-header">
        <h3 class="Card-title Card-title--besar"><x-icon name="peta-lahan/square-fill" /> Slot Penanaman</h3>
        <div class="Legenda">
            <span><i class="is-tersedia"></i> Tersedia</span>
            <span><i class="is-dipesan"></i> Dipesan</span>
            <span><i class="is-terisi"></i> Terisi</span>
        </div>
    </div>

    @if ($slotPerBaris->isEmpty())
        <p class="Kosong">Lahan ini belum memiliki slot.</p>
    @else
        <div class="SlotGrid">
            @foreach ($slotPerBaris as $baris => $daftarSlot)
                <div class="SlotGrid-baris">
                    @foreach ($daftarSlot as $slot)
                        @if ($slot->isTersedia())
                            <a class="Slot Slot--tersedia" href="{{ route('donasi.create', $slot) }}" title="Pilih slot {{ $slot->kode }}">
                                {{ $slot->kode }}
                            </a>
                        @else
                            <span class="Slot Slot--{{ $slot->status }}" title="Slot {{ $slot->kode }} {{ $slot->status }}">
                                <x-icon name="peta-lahan/park-fill" />
                            </span>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </div>
        <p class="Teks-redup Teks-kecil SlotGrid-catatan">Klik slot berwarna biru untuk melanjutkan ke donasi.</p>
    @endif
</section>
@endsection
