@extends('layouts.app')
@section('title', 'Riwayat Donasi')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
@endpush

@section('content')
<div class="PageHeader">
    <div>
        <h1><x-icon name="dashboard-pengguna/history" /> Riwayat Donasi</h1>
        <p>Semua donasi pohon yang pernah Anda lakukan beserta statusnya.</p>
    </div>
    <a class="Button" href="{{ route('lahan.index') }}">
        <x-icon name="umum/aksi-umum/add" /> Donasi Lagi
    </a>
</div>

<section class="Card">
    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Slot</th>
                    <th>Jumlah Pohon</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarDonasi as $donasi)
                    <tr>
                        <td>{{ $donasi->tanggal_donasi->translatedFormat('d M Y') }}</td>
                        <td>{{ $donasi->petak->lahan->nama }}</td>
                        <td>{{ $donasi->petak->kode }}</td>
                        <td>{{ $donasi->jumlah_pohon }}</td>
                        <td>@rupiah($donasi->total_biaya)</td>
                        <td><span class="Badge {{ $donasi->statusKelas() }}">{{ $donasi->statusLabel() }}</span></td>
                        <td>
                            <div class="Aksi">
                                <a class="AksiTombol" href="{{ route('riwayat.show', $donasi) }}" title="Pantau penanaman">
                                    <x-icon name="umum/aksi-umum/visibility" />
                                </a>
                                @if ($donasi->bisaDibatalkan())
                                    <form method="POST" action="{{ route('donasi.destroy', $donasi) }}"
                                          onsubmit="return confirm('Batalkan donasi di slot {{ $donasi->petak->kode }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="AksiTombol AksiTombol--merah" type="submit" title="Batalkan donasi">
                                            <x-icon name="umum/aksi-umum/close" />
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="Table-kosong" colspan="7">
                            Anda belum pernah berdonasi. <a class="Link" href="{{ route('lahan.index') }}">Pilih lahan sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :data="$daftarDonasi" />
</section>
@endsection
