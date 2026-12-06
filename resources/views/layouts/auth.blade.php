{{-- Layout halaman login & daftar: tanpa sidebar, latar video bumi dari luar angkasa --}}
<!DOCTYPE HTML>
<html lang="id">
<head>
    <title>@yield('title') | TerraGenesis</title>
    <x-head />
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}" />
</head>
<body class="AuthPage">

    <div class="Auth-latar" style="--poster: url('{{ asset('localassets/video/earth-poster.jpg') }}')" aria-hidden="true">
        <video class="Auth-video" autoplay muted loop playsinline preload="auto"
               poster="{{ asset('localassets/video/earth-poster.jpg') }}">
            <source src="{{ asset('localassets/video/earth-web.mp4') }}" type="video/mp4">
        </video>
    </div>

    <div class="Auth">
        <section class="Auth-sambutan">
            @sectionMissing('tanpa-logo')
                <a class="Auth-logo" href="{{ route('beranda') }}">
                    <span>
                        TerraGenesis
                    </span>
                </a>
            @endif

            <h1>@yield('judul-sambutan')</h1>

            @hasSection('subjudul-sambutan')
                <p>@yield('subjudul-sambutan')</p>
            @endif

            <ul class="Auth-fitur">
                <li><x-icon name="login/park-fill" /> Pilih Lokasi Penanaman</li>
                <li><x-icon name="login/verified_user-fill" /> Donasi dengan Mudah &amp; Aman</li>
                <li><x-icon name="login/psychiatry-fill" /> Pantau Progres Penanaman</li>
            </ul>
        </section>

        <section class="Auth-panel">
            @yield('content')
        </section>
    </div>

    <script src="{{ asset('js/password.js') }}"></script>
</body>
</html>
