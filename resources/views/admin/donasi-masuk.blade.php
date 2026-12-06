@extends('layouts.admin')
@section('title', 'Donasi Masuk')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Donasi Masuk</h1>
        <p>Verifikasi bukti pembayaran donasi.</p>
    </div>
    <form method="GET" action="{{ route('admin.donasi-masuk.index') }}">
        <select name="status" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
        </select>
    </form>
</div>

<section class="Card">
    <div class="TableWrap">
        <table class="Table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Donatur</th>
                    <th>Lahan / Slot</th>
                    <th>Jumlah Pohon</th>
                    <th>Total Biaya</th>
                    <th>Metode</th>
                    <th>Bukti Pembayaran</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPembayaran as $pembayaran)
                    <tr>
                        <td>{{ $daftarPembayaran->firstItem() + $loop->index }}</td>
                        <td>
                            {{ $pembayaran->donasi->nama_donatur }}<br>
                            <small class="Teks-redup">{{ $pembayaran->created_at->translatedFormat('d M Y H:i') }}</small>
                        </td>
                        <td>{{ $pembayaran->donasi->petak->lahan->nama }} <small class="Teks-redup">({{ $pembayaran->donasi->petak->kode }})</small></td>
                        <td>{{ $pembayaran->donasi->jumlah_pohon }}</td>
                        <td>@rupiah($pembayaran->jumlah)</td>
                        <td>{{ $pembayaran->metodePembayaran->nama }}</td>
                        <td>
                            <a href="{{ asset($pembayaran->bukti_pembayaran) }}" target="_blank" title="Lihat bukti ukuran penuh">
                                <img class="Table-gambar" src="{{ asset($pembayaran->bukti_pembayaran) }}" alt="Bukti pembayaran">
                            </a>
                        </td>
                        <td><span class="Badge {{ $pembayaran->kelasStatus() }}">{{ $pembayaran->labelStatus() }}</span></td>
                        <td>
                            @if ($pembayaran->status === 'menunggu')
                                <div class="Aksi">
                                    <form method="POST" action="{{ route('admin.donasi-masuk.setujui', $pembayaran) }}"
                                          onsubmit="return confirm('Setujui donasi dari {{ $pembayaran->donasi->nama_donatur }}?')">
                                        @csrf
                                        @method('PUT')
                                        <button class="AksiTombol AksiTombol--hijau" type="submit" title="Setujui">
                                            <x-icon name="admin-donasi-masuk/check" />
                                        </button>
                                    </form>
                                    <button class="AksiTombol AksiTombol--merah" type="button" title="Tolak"
                                            data-url-tolak="{{ route('admin.donasi-masuk.tolak', $pembayaran) }}"
                                            data-nama="{{ $pembayaran->donasi->nama_donatur }}">
                                        <x-icon name="admin-donasi-masuk/close" />
                                    </button>
                                </div>
                            @else
                                <small class="Teks-redup">Sudah diverifikasi</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="Table-kosong" colspan="9">Tidak ada donasi masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-pagination :data="$daftarPembayaran" />
</section>

<dialog class="Modal" id="modal-tolak">
    <form method="POST" id="form-tolak">
        @csrf
        @method('PUT')
        <h2 class="Modal-title">Tolak Donasi <span id="tolak-nama"></span></h2>
        <label class="Form-field">
            <span>Alasan penolakan (opsional)</span>
            <textarea name="catatan" placeholder="contoh: Nominal transfer tidak sesuai"></textarea>
        </label>
        <div class="Form-actions">
            <button class="Button Button--abu" type="button" onclick="this.closest('dialog').close()">Batal</button>
            <button class="Button Button--merah" type="submit">Tolak Donasi</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
    <script>
        // tombol tolak membuka form alasan penolakan
        document.querySelectorAll('[data-url-tolak]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                document.getElementById('form-tolak').action = tombol.dataset.urlTolak;
                document.getElementById('tolak-nama').textContent = tombol.dataset.nama;
                document.getElementById('modal-tolak').showModal();
            });
        });
    </script>
@endpush
