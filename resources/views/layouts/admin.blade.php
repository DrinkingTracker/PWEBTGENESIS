{{-- Layout halaman admin: sidebar admin + topbar + konten --}}
<!DOCTYPE HTML>
<html lang="id">
<head>
    <title>@yield('title') | TerraGenesis</title>
    <x-head />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
    @stack('styles')
</head>
<body>

    <div class="Shell">
        <x-sidebar-admin />

        <div class="Shell-konten">
            <header class="Topbar">
                <a class="Topbar-profil" href="{{ route('admin.pengaturan') }}">
                    <span class="Topbar-nama">
                        <small>Admin</small>
                        {{ auth('admin')->user()->nama }}
                    </span>
                    <x-avatar :nama="auth('admin')->user()->nama" :foto="auth('admin')->user()->foto" />
                </a>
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
