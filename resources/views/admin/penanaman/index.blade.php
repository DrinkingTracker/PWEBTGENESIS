@extends('layouts.admin')
@section('title', 'Riwayat Penanaman')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Riwayat Penanaman</h1>
        <p>Data lokasi yang sudah ditanami pohon.</p>
    </div>
    <div class="PageHeader-aksi">
        <form method="GET" action="{{ route('admin.penanaman.index') }}">
            <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()" title="Pilih periode">
        </form>
        <a class="Button" href="{{ route('admin.penanaman.create') }}">
            <x-icon name="umum/aksi-umum/add" /> Catat Penanaman
            @if ($jumlahMenunggu > 0)
                <span class="Sidebar-badge">{{ $jumlahMenunggu }}</span>
            @endif
        </a>
    </div>
</div>

<section class="Card">
    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Tanam</th>
                    <th>Nama Lahan</th>
                    <th>Lokasi Slot</th>
                    <th>Donatur</th>
                    <th>Jumlah Pohon</th>
                    <th>Progres</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPenanaman as $penanaman)
                    <tr>
                        <td>{{ $daftarPenanaman->firstItem() + $loop->index }}</td>
                        <td>{{ $penanaman->tanggal_tanam->translatedFormat('d M Y') }}</td>
                        <td>{{ $penanaman->donasi->petak->lahan->nama }}</td>
                        <td>{{ $penanaman->donasi->petak->kode }} &middot; {{ $penanaman->donasi->petak->blok }}</td>
                        <td>{{ $penanaman->donasi->nama_donatur }}</td>
                        <td>{{ $penanaman->donasi->jumlah_pohon }}</td>
                        <td class="KolomProgres">
                            <div class="Progress"><div class="Progress-isi" style="width: {{ $penanaman->progres }}%"></div></div>
                            <small>{{ $penanaman->progres }}%</small>
                        </td>
                        <td><span class="Badge Badge--hijau">{{ $penanaman->labelStatus() }}</span></td>
                        <td>
                            <div class="Aksi">
                                <a class="AksiTombol" href="{{ route('admin.penanaman.edit', $penanaman) }}" title="Ubah & dokumentasi">
                                    <x-icon name="umum/aksi-umum/edit" />
                                </a>
                                <form method="POST" action="{{ route('admin.penanaman.destroy', $penanaman) }}"
                                      onsubmit="return confirm('Hapus data penanaman ini beserta dokumentasinya?')">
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
                    <tr><td class="Table-kosong" colspan="9">Belum ada data penanaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :data="$daftarPenanaman" />
</section>
@endsection
