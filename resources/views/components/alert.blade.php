@if (session('sukses'))
    <div class="Alert Alert--sukses">
        <x-icon name="umum/aksi-umum/check_circle-fill" />
        <span>{{ session('sukses') }}</span>
    </div>
@endif

@if (session('gagal'))
    <div class="Alert Alert--gagal">
        <x-icon name="umum/aksi-umum/info-fill" />
        <span>{{ session('gagal') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="Alert Alert--gagal">
        <x-icon name="umum/aksi-umum/info-fill" />
        <div>
            <strong>Periksa kembali isian Anda:</strong>
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
