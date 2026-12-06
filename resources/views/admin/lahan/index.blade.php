@extends('layouts.admin')
@section('title', 'Kelola Lahan')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Kelola Lahan</h1>
        <p>Kelola data lahan yang tersedia untuk penanaman pohon.</p>
    </div>
    <a class="Button" href="{{ route('admin.lahan.create') }}">
        <x-icon name="admin-kelola-lahan/add" /> Tambah Lahan
    </a>
</div>

<section class="Card">
    <form class="Filter" method="GET" action="{{ route('admin.lahan.index') }}">
        <label class="Filter-cari">
            <x-icon name="admin-kelola-lahan/search" />
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama lahan...">
        </label>
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="Button Button--garis" type="submit">Cari</button>
    </form>

    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Kode</th>
                    <th>Nama Lahan</th>
                    <th>Wilayah</th>
                    <th>Luas</th>
                    <th>Harga/Pohon</th>
                    <th>Slot</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarLahan as $lahan)
                    <tr>
                        <td>{{ $daftarLahan->firstItem() + $loop->index }}</td>
                        <td><x-gambar :src="$lahan->foto" :alt="$lahan->nama" class="Table-gambar" /></td>
                        <td>{{ $lahan->kode }}</td>
                        <td><strong>{{ $lahan->nama }}</strong><br><small class="Teks-redup">{{ $lahan->lokasi }}</small></td>
                        <td>{{ $lahan->provinsi }}</td>
                        <td>{{ (float) $lahan->luas_hektare }} Ha</td>
                        <td>@rupiah($lahan->harga_per_pohon)</td>
                        <td>{{ $lahan->petak_count }}</td>
                        <td>
                            @if ($lahan->isAktif())
                                <span class="Badge Badge--hijau">Aktif</span>
                            @else
                                <span class="Badge Badge--merah">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="Aksi">
                                <a class="AksiTombol" href="{{ route('lahan.show', $lahan) }}" target="_blank" title="Lihat halaman donatur">
                                    <x-icon name="admin-kelola-lahan/visibility" />
                                </a>
                                <a class="AksiTombol" href="{{ route('admin.lahan.edit', $lahan) }}" title="Ubah">
                                    <x-icon name="admin-kelola-lahan/edit" />
                                </a>
                                <form method="POST" action="{{ route('admin.lahan.destroy', $lahan) }}"
                                      onsubmit="return confirm('Hapus lahan {{ $lahan->nama }} beserta semua slotnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="AksiTombol AksiTombol--merah" type="submit" title="Hapus">
                                        <x-icon name="admin-kelola-lahan/delete" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td class="Table-kosong" colspan="10">Belum ada data lahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :data="$daftarLahan" />
</section>
@endsection
