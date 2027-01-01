@if (count($permukaan ?? []))
    <div class="flex flex-wrap items-center gap-1.5">
        @foreach ($permukaan as $n => $sisi)
            <div class="inline-flex flex-col items-center" title="Elemen Gigi {{ $n }}: {{ implode(', ', $sisi) }}">
                <span class="mb-0.5 text-[10px] font-extrabold leading-none text-black">{{ $n }}</span>
                @include('kunjungan.gigi-svg', ['n' => (int) $n, 'sisi' => $sisi, 'kelas' => 'h-7 w-7 shrink-0', 'interaktif' => false])
            </div>
        @endforeach
    </div>
@else
    <span>-</span>
@endif
