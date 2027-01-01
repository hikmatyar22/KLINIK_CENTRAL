@php
    $bentuk = ($n % 10) >= 4
        ? ['atas' => '0,0 40,0 29,11 11,11', 'bawah' => '0,40 40,40 29,29 11,29', 'kiri' => '0,0 11,11 11,29 0,40', 'kanan' => '40,0 40,40 29,29 29,11', 'tengah' => '11,11 29,11 29,29 11,29']
        : ['atas' => '0,0 40,0 29,20 11,20', 'bawah' => '0,40 40,40 29,20 11,20', 'kiri' => '0,0 11,20 0,40', 'kanan' => '40,0 29,20 40,40'];
@endphp
<svg viewBox="-1 -1 42 42" class="{{ $kelas }}">
    @foreach ($bentuk as $nama => $titik)
        @php $on = in_array($nama, $sisi, true); @endphp
        <polygon points="{{ $titik }}" data-sisi="{{ $nama }}" fill="{{ $on ? '#000000' : '#ffffff' }}" stroke="{{ $on ? '#6b7280' : '#000000' }}" stroke-width="1.2" stroke-linejoin="round"
            @if ($interaktif) class="cursor-pointer" role="button" tabindex="0" aria-pressed="{{ $on ? 'true' : 'false' }}" aria-label="Gigi {{ $n }} sisi {{ $nama }}" @endif/>
    @endforeach
    <rect x="0" y="0" width="40" height="40" fill="none" stroke="#000000" stroke-width="1.5" pointer-events="none"/>
</svg>
