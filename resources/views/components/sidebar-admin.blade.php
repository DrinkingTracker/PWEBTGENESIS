<nav class="Sidebar">
    <a class="Sidebar-logo" href="{{ route('admin.dashboard') }}">
        <span>
            TerraGenesis
            <small>Admin Panel</small>
        </span>
    </a>

    <div class="Sidebar-menu">
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">
            <x-icon name="umum/sidebar-admin/dashboard" />
            <span>Dashboard</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.lahan.*')]) href="{{ route('admin.lahan.index') }}">
            <x-icon name="umum/sidebar-admin/landscape" />
            <span>Kelola Lahan</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.slot.*')]) href="{{ route('admin.slot.index') }}">
            <x-icon name="umum/sidebar-admin/grid_view" />
            <span>Kelola Slot</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.donasi.*')]) href="{{ route('admin.donasi.index') }}">
            <x-icon name="umum/sidebar-admin/volunteer_activism" />
            <span>Kelola Donasi</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.donasi-masuk.*')]) href="{{ route('admin.donasi-masuk.index') }}">
            <x-icon name="umum/sidebar-admin/inbox" />
            <span>Donasi Masuk</span>
            @if ($jumlahMenunggu > 0)
                <span class="Sidebar-badge">{{ $jumlahMenunggu }}</span>
            @endif
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.penanaman.*')]) href="{{ route('admin.penanaman.index') }}">
            <x-icon name="umum/sidebar-admin/agriculture" />
            <span>Riwayat Penanaman</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.laporan')]) href="{{ route('admin.laporan') }}">
            <x-icon name="umum/sidebar-admin/bar_chart" />
            <span>Laporan</span>
        </a>
        <a @class(['Sidebar-link', 'is-active' => request()->routeIs('admin.pengaturan')]) href="{{ route('admin.pengaturan') }}">
            <x-icon name="umum/sidebar-admin/settings" />
            <span>Pengaturan</span>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="Sidebar-link" type="submit">
                <x-icon name="umum/sidebar-admin/logout" />
                <span>Keluar</span>
            </button>
        </form>
    </div>
</nav>
