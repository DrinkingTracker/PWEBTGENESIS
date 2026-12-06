@extends('layouts.admin')
@section('title', 'Kelola Donasi')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Kelola Donasi</h1>
        <p>Daftar pembelian pohon dari donatur.</p>
    </div>
    <a class="Button" href="{{ route('admin.donasi.create') }}">
        <x-icon name="admin-kelola-donasi/add" /> Tambah Donasi
    </a>
</div>

<section class="Card">
    <form class="Filter" method="GET" action="{{ route('admin.donasi.index') }}">
        <label class="Filter-cari">
            <x-icon name="admin-kelola-donasi/search" />
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama donatur...">
        </label>
        <button class="Button Button--garis" type="submit">Cari</button>
    </form>

    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Donatur</th>
                    <th>Lahan / Slot</th>
                    <th>Jumlah Pohon</th>
                    <th>Total Biaya</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarDonasi as $donasi)
                    <tr>
                        <td>{{ $daftarDonasi->firstItem() + $loop->index }}</td>
                        <td>{{ $donasi->nama_donatur }}</td>
                        <td>{{ $donasi->petak->lahan->nama }} <small class="Teks-redup">({{ $donasi->petak->kode }})</small></td>
                        <td>{{ $donasi->jumlah_pohon }}</td>
                        <td>@rupiah($donasi->total_biaya)</td>
                        <td>{{ $donasi->tanggal_donasi->translatedFormat('d M Y') }}</td>
                        <td><span class="Badge {{ $donasi->statusKelas() }}">{{ $donasi->statusLabel() }}</span></td>
                        <td>
                            <div class="Aksi">
                                <a class="AksiTombol" href="{{ route('admin.donasi.show', $donasi) }}" title="Detail">
                                    <x-icon name="admin-kelola-donasi/visibility" />
                                </a>
                                <form method="POST" action="{{ route('admin.donasi.destroy', $donasi) }}"
                                      onsubmit="return confirm('Hapus donasi dari {{ $donasi->nama_donatur }}? Slot akan kembali tersedia.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="AksiTombol AksiTombol--merah" type="submit" title="Hapus">
                                        <x-icon name="umum/aksi-umum/delete" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="Table-kosong" colspan="8">Belum ada donasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :data="$daftarDonasi" />
</section>
@endsection
