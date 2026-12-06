@props(['src' => null, 'alt' => ''])

@if ($src)
    <img {{ $attributes->merge(['class' => 'Gambar']) }} src="{{ asset($src) }}" alt="{{ $alt }}">
@else
    <div {{ $attributes->merge(['class' => 'Gambar Gambar--kosong']) }}>
        <x-icon name="beranda/forest-fill" />
    </div>
@endif
