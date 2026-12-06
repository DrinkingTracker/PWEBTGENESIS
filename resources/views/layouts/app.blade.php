{{-- Layout halaman donatur: sidebar + topbar + konten --}}
<!DOCTYPE HTML>
<html lang="id">
<head>
    <title>@yield('title') | TerraGenesis</title>
    <x-head />
    @stack('styles')
</head>
<body>

    <div class="Shell">
        <x-sidebar-pengguna />

        <div class="Shell-konten">
            <header class="Topbar">
                @auth
                    <a class="Topbar-profil" href="{{ route('profil') }}">
                        <span class="Topbar-nama">
                            <small>Donatur</small>
                            {{ auth()->user()->name }}
                        </span>
                        <x-avatar :nama="auth()->user()->name" :foto="auth()->user()->foto" />
                    </a>
                @else
                    <a class="Button Button--garis" href="{{ route('login') }}">Masuk</a>
                    <a class="Button" href="{{ route('daftar') }}">Daftar</a>
                @endauth
            </header>

            <main class="Main">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
