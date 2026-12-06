@extends('layouts.admin')
@section('title', 'Kelola Slot')

@section('content')
<div class="PageHeader">
    <div>
        <h1>Kelola Slot</h1>
        <p>Atur slot lokasi penanaman pada peta lahan.</p>
    </div>
    @if ($lahanDipilih)
        <form method="GET" action="{{ route('admin.slot.index') }}">
            <label class="Form-field">
                <span>Pilih Lahan</span>
                <select name="lahan" onchange="this.form.submit()">
                    @foreach ($daftarLahan as $lahan)
                        <option value="{{ $lahan->id }}" @selected($lahan->id === $lahanDipilih->id)>{{ $lahan->nama }}</option>
                    @endforeach
                </select>
            </label>
        </form>
    @endif
</div>

@if ($lahanDipilih === null)
    <section class="Card Kosong">
        Belum ada lahan. <a class="Link" href="{{ route('admin.lahan.create') }}">Tambah lahan terlebih dahulu</a>
    </section>
@else
    <div class="SlotAdmin">
        <section class="Card">
            <div class="Card-header">
                <h3 class="Card-title Card-title--besar"><x-icon name="admin-kelola-slot/grid_view-fill" /> {{ $lahanDipilih->nama }}</h3>
                <div class="Legenda">
                    <span><i class="is-tersedia"></i> Tersedia</span>
                    <span><i class="is-dipesan"></i> Dipesan</span>
                    <span><i class="is-terisi"></i> Terisi</span>
                </div>
            </div>

            @if ($slotPerBaris->isEmpty())
                <p class="Kosong">Lahan ini belum memiliki slot. Tambahkan lewat form di samping.</p>
            @else
                <div class="SlotGrid">
                    @foreach ($slotPerBaris as $baris => $daftarSlot)
                        <div class="SlotGrid-baris">
                            @foreach ($daftarSlot as $slot)
                                <button class="Slot Slot--{{ $slot->status }}" type="button"
                                        data-slot-kode="{{ $slot->kode }}"
                                        data-slot-status="{{ $slot->status }}"
                                        data-slot-blok="{{ $slot->blok }}"
                                        data-url-ubah="{{ route('admin.slot.update', $slot) }}"
                                        data-url-hapus="{{ route('admin.slot.destroy', $slot) }}">
                                    {{ $slot->kode }}
                                </button>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <aside class="Stack">
            <section class="Card">
                <h3 class="Card-title">Info Lahan</h3>
                <dl class="InfoRingkas">
                    <div><dt>Nama Lahan</dt><dd>{{ $lahanDipilih->nama }}</dd></div>
                    <div><dt>Wilayah</dt><dd>{{ $lahanDipilih->provinsi }}</dd></div>
                    <div><dt>Luas</dt><dd>{{ (float) $lahanDipilih->luas_hektare }} Ha</dd></div>
                    <div><dt>Jumlah Slot</dt><dd>{{ $lahanDipilih->petak->count() }}</dd></div>
                    <div><dt>Tersedia</dt><dd>{{ $lahanDipilih->jumlahSlotTersedia() }}</dd></div>
                    <div><dt>Terisi</dt><dd>{{ $lahanDipilih->persenTerisi() }}%</dd></div>
                </dl>
            </section>

            <div class="Alert Alert--info">
                <x-icon name="admin-kelola-slot/info-fill" />
                <span>Klik pada slot untuk mengubah status atau menghapusnya.</span>
            </div>

            <form class="Card" method="POST" action="{{ route('admin.slot.store') }}">
                @csrf
                <input type="hidden" name="lahan_id" value="{{ $lahanDipilih->id }}">
                <h3 class="Card-title">Tambah Slot</h3>
                <div class="GridUkuran GridUkuran--atas">
                    <input type="number" name="jumlah_baris" min="1" max="26" value="3" required>
                    <span>baris &times;</span>
                    <input type="number" name="jumlah_kolom" min="1" max="20" value="5" required>
                    <span>kolom</span>
                </div>
                <p class="Teks-redup Teks-kecil">Slot yang sudah ada tidak akan dibuat ulang.</p>
                <button class="Button Button--penuh GridUkuran-tombol" type="submit">
                    <x-icon name="umum/aksi-umum/add" /> Buat Slot
                </button>
            </form>
        </aside>
    </div>

    <dialog class="Modal" id="modal-slot">
        <form method="POST" id="form-ubah-slot">
            @csrf
            @method('PUT')
            <h2 class="Modal-title">Slot <span id="slot-kode"></span></h2>

            <div class="Form-grid">
                <label class="Form-field">
                    <span>Status</span>
                    <select name="status" id="slot-status">
                        <option value="tersedia">Tersedia</option>
                        <option value="dipesan">Dipesan</option>
                        <option value="terisi">Terisi</option>
                    </select>
                </label>
                <label class="Form-field">
                    <span>Blok / Keterangan Lokasi</span>
                    <input type="text" name="blok" id="slot-blok" placeholder="contoh: Blok A - Selatan">
                </label>
            </div>

            <div class="Form-actions">
                <button class="Button Button--merah" type="submit" form="form-hapus-slot">Hapus Slot</button>
                <button class="Button Button--abu" type="button" onclick="this.closest('dialog').close()">Batal</button>
                <button class="Button" type="submit">Simpan</button>
            </div>
        </form>

        <form method="POST" id="form-hapus-slot" onsubmit="return confirm('Hapus slot ini?')">
            @csrf
            @method('DELETE')
        </form>
    </dialog>
@endif
@endsection

@push('scripts')
    <script src="{{ asset('js/slot.js') }}"></script>
@endpush
