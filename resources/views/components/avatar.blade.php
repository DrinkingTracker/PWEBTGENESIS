{{-- Foto profil; jika belum ada foto, tampilkan huruf depan nama --}}
@props(['nama', 'foto' => null])

@if ($foto)
    <img {{ $attributes->merge(['class' => 'Avatar']) }} src="{{ asset($foto) }}" alt="Foto {{ $nama }}">
@else
    <span {{ $attributes->merge(['class' => 'Avatar Avatar--inisial']) }}>{{ strtoupper(substr($nama, 0, 1)) }}</span>
@endif
