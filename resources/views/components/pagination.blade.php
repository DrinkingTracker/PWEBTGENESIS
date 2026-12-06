{{-- Info jumlah data + tombol halaman sebelumnya/berikutnya --}}
@props(['data'])

<div class="Pagination">
    <span class="Pagination-info">
        @if ($data->total() > 0)
            Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }} data
        @else
            Belum ada data
        @endif
    </span>

    <div class="Pagination-tombol">
        @if ($data->onFirstPage())
            <span class="Pagination-link is-disabled"><x-icon name="umum/aksi-umum/chevron_left" /></span>
        @else
            <a class="Pagination-link" href="{{ $data->previousPageUrl() }}"><x-icon name="umum/aksi-umum/chevron_left" /></a>
        @endif

        <span class="Pagination-link is-active">{{ $data->currentPage() }}</span>

        @if ($data->hasMorePages())
            <a class="Pagination-link" href="{{ $data->nextPageUrl() }}"><x-icon name="umum/aksi-umum/chevron_right" /></a>
        @else
            <span class="Pagination-link is-disabled"><x-icon name="umum/aksi-umum/chevron_right" /></span>
        @endif
    </div>
</div>
