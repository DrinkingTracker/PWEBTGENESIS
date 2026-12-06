@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Kelola dan pantau seluruh aktivitas TerraGenesis.</p>
    </div>
    <span class="Tanggal">
        <x-icon name="admin-dashboard/calendar_month" />
        {{ now()->translatedFormat('l, d F Y') }}
    </span>
</div>

<div class="Grid Grid--4 StatBaris">
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-dashboard/park-fill" /></span>
        <div>
            <p class="Stat-label">Total Pohon Ditanam</p>
            <p class="Stat-nilai">{{ number_format($totalPohon, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-dashboard/payments-fill" /></span>
        <div>
            <p class="Stat-label">Total Donasi</p>
            <p class="Stat-nilai">@rupiah($totalDonasi)</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-dashboard/location_on-fill" /></span>
        <div>
            <p class="Stat-label">Slot Tersedia</p>
            <p class="Stat-nilai">{{ $slotTersedia }} Slot</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-dashboard/group-fill" /></span>
        <div>
            <p class="Stat-label">Total Pengguna</p>
            <p class="Stat-nilai">{{ number_format($totalPengguna, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="Grid Grid--2 DashboardBaris">
    <section class="Card">
        <div class="Card-header">
            <h3 class="Card-title Card-title--besar"><x-icon name="admin-dashboard/location_on-fill" /> Peta Lahan</h3>
            <div class="Legenda">
                <span><i></i> Ada lahan aktif</span>
                <span><i class="is-kosong"></i> Belum ada lahan</span>
            </div>
        </div>
        <x-peta-indonesia :provinsi-berlahan="$provinsiBerlahan" />
    </section>

    <section class="Card">
        <div class="Card-header">
            <h3 class="Card-title Card-title--besar"><x-icon name="admin-dashboard/bar_chart-fill" /> Grafik Donasi</h3>
            <span class="Teks-redup Teks-kecil">6 bulan terakhir</span>
        </div>
        @include('admin.partials.chart', ['data' => $grafikDonasi, 'rupiah' => true])
    </section>
</div>

<div class="Grid Grid--2">
    <section class="Card">
        <div class="Card-header">
            <h3 class="Card-title Card-title--besar"><x-icon name="admin-dashboard/history" /> Aktivitas Terbaru</h3>
            <a class="Link" href="{{ route('admin.donasi.index') }}">Lihat Semua <x-icon name="umum/aksi-umum/arrow_forward" /></a>
        </div>

        <ul class="Aktivitas">
            @forelse ($aktivitasTerbaru as $donasi)
                <li>
                    <span class="Aktivitas-ikon"><x-icon name="admin-dashboard/park-fill" /></span>
                    <div>
                        <p>Donasi {{ $donasi->jumlah_pohon }} pohon dari <strong>{{ $donasi->nama_donatur }}</strong> di {{ $donasi->petak->lahan->nama }}</p>
                        <small class="Teks-redup">{{ $donasi->created_at->translatedFormat('d M Y • H:i') }}</small>
                    </div>
                    <span class="Badge {{ $donasi->statusKelas() }}">{{ $donasi->statusLabel() }}</span>
                </li>
            @empty
                <li class="Kosong">Belum ada aktivitas.</li>
            @endforelse
        </ul>
    </section>

    <section class="Card">
        <div class="Card-header">
            <h3 class="Card-title Card-title--besar"><x-icon name="admin-dashboard/bolt-fill" /> Pengelolaan Cepat</h3>
        </div>
        <div class="AksiCepat">
            <a href="{{ route('admin.lahan.create') }}">
                <x-icon name="admin-dashboard/add_location_alt-fill" />
                Tambah Lahan
            </a>
            <a href="{{ route('admin.donasi-masuk.index', ['status' => 'menunggu']) }}">
                <x-icon name="admin-donasi-masuk/inbox-fill" />
                Verifikasi Donasi
            </a>
            <a href="{{ route('admin.laporan') }}">
                <x-icon name="admin-dashboard/description-fill" />
                Lihat Laporan
            </a>
            <a href="{{ route('admin.pengaturan') }}">
                <x-icon name="admin-dashboard/settings-fill" />
                Pengaturan Sistem
            </a>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/peta.js') }}"></script>
@endpush
