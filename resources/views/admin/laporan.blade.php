@extends('layouts.admin')
@section('title', 'Laporan')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Laporan</h1>
        <p>Ringkasan statistik dan laporan sistem, {{ $jumlahBulan }} bulan terakhir.</p>
    </div>
    <div class="PageHeader-aksi Tidak-dicetak">
        <form method="GET" action="{{ route('admin.laporan') }}">
            <select name="periode" onchange="this.form.submit()">
                <option value="3" @selected($jumlahBulan === 3)>Periode: 3 Bulan Terakhir</option>
                <option value="6" @selected($jumlahBulan === 6)>Periode: 6 Bulan Terakhir</option>
                <option value="12" @selected($jumlahBulan === 12)>Periode: 12 Bulan Terakhir</option>
            </select>
        </form>
        <button class="Button" type="button" onclick="window.print()">
            <x-icon name="admin-laporan/picture_as_pdf" /> Cetak / PDF
        </button>
    </div>
</div>

<div class="Grid Grid--3 StatBaris">
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-laporan/park-fill" /></span>
        <div>
            <p class="Stat-label">Total Pohon Ditanam</p>
            <p class="Stat-nilai">{{ number_format($totalPohon, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-laporan/landscape-fill" /></span>
        <div>
            <p class="Stat-label">Total Lahan</p>
            <p class="Stat-nilai">{{ $totalLahan }}</p>
        </div>
    </div>
    <div class="Card Stat">
        <span class="Stat-ikon"><x-icon name="admin-laporan/payments-fill" /></span>
        <div>
            <p class="Stat-label">Total Donasi Diterima</p>
            <p class="Stat-nilai">@rupiah($totalDonasi)</p>
        </div>
    </div>
</div>

<div class="Grid Grid--2 DashboardBaris">
    <section class="Card">
        <h3 class="Card-title Card-title--besar"><x-icon name="admin-laporan/show_chart" /> Pohon Ditanam per Bulan</h3>
        @include('admin.partials.chart', ['data' => $grafikPohon, 'rupiah' => false])
    </section>
    <section class="Card">
        <h3 class="Card-title Card-title--besar"><x-icon name="admin-laporan/bar_chart" /> Donasi per Bulan</h3>
        @include('admin.partials.chart', ['data' => $grafikDonasi, 'rupiah' => true])
    </section>
</div>

<section class="Card">
    <h3 class="Card-title Card-title--besar">Ringkasan per Lahan</h3>
    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>Nama Lahan</th>
                    <th>Wilayah</th>
                    <th>Jumlah Slot</th>
                    <th>Slot Tersedia</th>
                    <th>Terisi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ringkasanLahan as $lahan)
                    <tr>
                        <td>{{ $lahan->nama }}</td>
                        <td>{{ $lahan->provinsi }}</td>
                        <td>{{ $lahan->petak->count() }}</td>
                        <td>{{ $lahan->jumlahSlotTersedia() }}</td>
                        <td class="KolomProgres">
                            <div class="Progress"><div class="Progress-isi" style="width: {{ $lahan->persenTerisi() }}%"></div></div>
                            <small>{{ $lahan->persenTerisi() }}%</small>
                        </td>
                        <td>
                            @if ($lahan->isAktif())
                                <span class="Badge Badge--hijau">Aktif</span>
                            @else
                                <span class="Badge Badge--merah">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="Table-kosong" colspan="6">Belum ada lahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
