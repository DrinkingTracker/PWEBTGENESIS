{{--
    Grafik batang sederhana dari CSS.
    $data   : array berisi label, nilai, persen (lihat App\Models\GrafikBulanan)
    $rupiah : true jika nilai berupa uang
--}}
<div class="Chart">
    @foreach ($data as $item)
        <div class="Chart-kolom">
            <span class="Chart-nilai">
                @if ($rupiah)
                    @rupiah($item['nilai'])
                @else
                    {{ number_format($item['nilai'], 0, ',', '.') }}
                @endif
            </span>
            <div class="Chart-batang" style="height: {{ $item['persen'] }}%"></div>
        </div>
    @endforeach
</div>
<div class="Chart-label">
    @foreach ($data as $item)
        <span>{{ $item['label'] }}</span>
    @endforeach
</div>
