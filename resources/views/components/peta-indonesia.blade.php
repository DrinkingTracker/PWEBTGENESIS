@props(['provinsiBerlahan', 'provinsiDipilih' => null, 'bisaDiklik' => false])

@php
    // deklarasi xml di baris pertama file svg dibuang karena tidak diperlukan di dalam HTML
    $isiPeta = preg_replace('/<\?xml.*?\?>/', '', file_get_contents(public_path('localassets/peta.svg')));
@endphp

<div {{ $attributes->merge(['class' => 'PetaIndonesia']) }}
     data-url="{{ route('lahan.index') }}"
     @if ($bisaDiklik) data-bisa-diklik @endif>
    <style>
        @foreach ($provinsiBerlahan as $provinsi)
            .PetaIndonesia path[name="{{ $provinsi }}"] { fill: var(--cyan); }
        @endforeach
        @if ($provinsiDipilih)
            .PetaIndonesia path[name="{{ $provinsiDipilih }}"] { fill: var(--amber); }
        @endif
    </style>

    {!! $isiPeta !!}

    <p class="PetaIndonesia-label" hidden></p>
</div>
