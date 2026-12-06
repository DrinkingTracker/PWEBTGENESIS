<nav class="Sidebar">
    <a class="Sidebar-logo" href="{{ route('beranda') }}">
        <span>TerraGenesis</span>
    </a>

    <div class="Sidebar-menu">
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('beranda')]) href="{{ route('beranda') }}">
            <x-icon name="umum/navbar-pengguna/home" />
            <span>Beranda</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('lahan.*', 'donasi.*')]) href="{{ route('lahan.index') }}">
            <x-icon name="umum/navbar-pengguna/map" />
            <span>Peta Lahan</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('riwayat.*')]) href="{{ route('riwayat.index') }}">
            <x-icon name="umum/navbar-pengguna/history" />
            <span>Riwayat</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('profil')]) href="{{ route('profil') }}">
            <x-icon name="umum/navbar-pengguna/person" />
            <span>Profil</span>
        </a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="Sidebar-link" type="submit">
                    <x-icon name="umum/navbar-pengguna/logout" />
                    <span>Keluar</span>
                </button>
            </form>
        @endauth
    </div>
</nav>
