{{-- Ikon SVG dari public/localassets/icons, warnanya mengikuti warna teks (currentColor) --}}
@props(['name'])

<span {{ $attributes->merge(['class' => 'Icon']) }}
      style="--icon: url('{{ asset('localassets/icons/' . $name . '.svg') }}')"
      aria-hidden="true"></span>
