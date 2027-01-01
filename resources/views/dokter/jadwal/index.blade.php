@extends('layouts.app')
@section('title', 'Penjadwalan')
@section('subtitle', 'Kalender agenda pemeriksaan dan kunjungan pasien')
@section('content')
@php
    $labels = ['menunggu' => 'Menunggu', 'dalam_perawatan' => 'Dalam Perawatan', 'selesai' => 'Selesai'];
    $bulanLalu = (clone $awalBulan)->subMonth();
    $bulanDepan = (clone $awalBulan)->addMonth();
    $mulaiGrid = (clone $awalBulan)->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
    $akhirGrid = (clone $akhirBulan)->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
    $tanggalTerpilih = \Illuminate\Support\Carbon::parse($tanggal);
@endphp

<div class="mb-4 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
    @foreach ([
        ['Total Jadwal Bulan Ini', 'bulan_ini', 'calendar', 'Terjadwal pada bulan terpilih'],
        ['Jadwal Aktif', 'aktif', 'clock', 'Menunggu & sedang diperiksa'],
        ['Jadwal Selesai', 'selesai', 'check-circle', 'Pemeriksaan telah selesai'],
    ] as [$l, $k, $icon, $sub])
        <div class="card !p-4 border-l-4 border-l-[#1274D8] flex items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-muted">{{ $l }}</div>
                <div class="mt-1 text-2xl font-extrabold text-ink tabular-nums">{{ $stat[$k] }}</div>
                <div class="mt-0.5 text-[11px] font-medium text-muted">{{ $sub }}</div>
            </div>
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                <x-icon :name="$icon" class="size-5" />
            </span>
        </div>
    @endforeach
</div>

<div class="card mb-4 flex flex-wrap items-center justify-between gap-3 p-4">
    <div class="flex items-center gap-1.5" role="tablist">
        @foreach (['jadwal' => 'Jadwal', 'riwayat' => 'Riwayat'] as $m => $mLabel)
            <a href="{{ route('dokter.jadwal.index', ['mode' => $m, 'bulan' => $awalBulan->format('Y-m'), 'tanggal' => $tanggal]) }}"
               role="tab"
               aria-selected="{{ $mode === $m ? 'true' : 'false' }}"
               class="btn {{ $mode === $m ? 'btn-primary' : '' }}">
                {{ $mLabel }}
            </a>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @if ($mode === 'jadwal' && $awalBulan->lte(today()->startOfMonth()))
            <span class="btn cursor-not-allowed opacity-40" aria-disabled="true"><x-icon name="arrow-left" class="size-4" /></span>
        @else
            <a href="{{ route('dokter.jadwal.index', ['mode' => $mode, 'bulan' => $bulanLalu->format('Y-m'), 'tanggal' => $bulanLalu->toDateString()]) }}" class="btn" aria-label="Bulan sebelumnya"><x-icon name="arrow-left" class="size-4" /></a>
        @endif
        <div class="flex items-center gap-1.5" data-url="{{ route('dokter.jadwal.index') }}"
             onchange="const y = this.querySelector('[name=tahun]').value, m = this.querySelector('[name=bulan]').value; location.href = this.dataset.url + '?mode={{ $mode }}&bulan=' + y + '-' + m + '&tanggal=' + y + '-' + m + '-01'">
            <select name="bulan" class="input !w-auto !py-1.5 font-semibold" aria-label="Pilih bulan">
                @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $i => $namaBulan)
                    @php
                        $bulanLewat = $mode === 'jadwal' && $awalBulan->year === today()->year && ($i + 1) < today()->month;
                    @endphp
                    <option value="{{ sprintf('%02d', $i + 1) }}" @selected($awalBulan->month === $i + 1) @disabled($bulanLewat)>{{ $namaBulan }}</option>
                @endforeach
            </select>
            <select name="tahun" class="input !w-auto !py-1.5 font-semibold" aria-label="Pilih tahun">
                @foreach (range(min($mode === 'jadwal' ? today()->year : today()->year - 5, $awalBulan->year), max(today()->year + 3, $awalBulan->year)) as $th)
                    <option value="{{ $th }}" @selected($awalBulan->year === $th)>{{ $th }}</option>
                @endforeach
            </select>
        </div>
        <a href="{{ route('dokter.jadwal.index', ['mode' => $mode, 'bulan' => $bulanDepan->format('Y-m'), 'tanggal' => $bulanDepan->toDateString()]) }}" class="btn" aria-label="Bulan berikutnya"><x-icon name="arrow-right" class="size-4" /></a>
        <a href="{{ route('dokter.jadwal.index', ['mode' => $mode, 'bulan' => today()->format('Y-m'), 'tanggal' => today()->toDateString()]) }}" class="btn ml-1">Hari Ini</a>
    </div>
</div>

<div class="grid grid-cols-1 gap-4 lg:grid-cols-3 xl:gap-5">
    <div class="overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white shadow-xs lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-3.5 text-white">
            <div class="flex items-center gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/30">
                    <x-icon name="calendar" class="size-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold tracking-tight text-white">Kalender {{ $awalBulan->copy()->locale('id')->translatedFormat('F Y') }}</h3>
                    <p class="text-[11px] font-medium text-[#E6F2FC]">Klik tanggal untuk melihat agenda pemeriksaan</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
        <div class="min-w-[34rem] sm:min-w-0">
        <div class="grid grid-cols-7 border-b border-[#C4DFF5] bg-[#F2F8FD] text-center text-xs font-extrabold uppercase tracking-wider text-[#0A5AA8]">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hariLabel)
                <div class="border-r border-[#C4DFF5]/70 py-2.5 last:border-r-0">{{ $hariLabel }}</div>
            @endforeach
        </div>
        <div class="grid grid-cols-7">
            @for ($d = clone $mulaiGrid; $d->lte($akhirGrid); $d->addDay())
                @php
                    $dStr = $d->toDateString();
                    $sebulan = $d->month === $awalBulan->month;
                    $terpilih = $dStr === $tanggal;
                    $adalahHariIni = $d->isToday();
                    $listHari = $perTanggal->get($dStr, collect());
                    $jumlahHari = $listHari->count();
                    $nonaktif = $mode === 'jadwal' && $dStr < today()->toDateString();
                @endphp
                <a @unless ($nonaktif) href="{{ route('dokter.jadwal.index', ['mode' => $mode, 'bulan' => $d->format('Y-m'), 'tanggal' => $dStr]) }}" @endunless aria-disabled="{{ $nonaktif ? 'true' : 'false' }}"
                   class="flex min-h-22 flex-col border-b border-r border-[#C4DFF5]/70 p-1.5 text-left transition sm:min-h-24 sm:p-2 xl:min-h-28 {{ $nonaktif ? 'cursor-not-allowed bg-[#F2F8FD]/70 text-muted/50 opacity-60' : 'hover:bg-[#F2F8FD]' }} {{ ! $sebulan ? 'bg-[#F2F8FD]/40 text-muted/60' : 'bg-white' }} {{ $terpilih ? 'ring-2 ring-inset ring-[#1274D8] bg-[#E6F2FC]/60' : '' }}">
                    <div class="mb-1.5 flex items-center justify-between">
                        <span class="inline-flex size-6 items-center justify-center rounded-lg text-xs font-extrabold tabular-nums {{ $adalahHariIni ? 'bg-[#1274D8] text-white shadow-2xs' : 'text-[#0A2240]' }}">
                            {{ $d->day }}
                        </span>
                        @if ($jumlahHari > 0)
                            <span class="badge badge-info text-[10px]">{{ $jumlahHari }}</span>
                        @endif
                    </div>
                    <div class="space-y-1 overflow-hidden">
                        @foreach ($listHari->take(3) as $item)
                            @php
                                $itemSelesai = $item->status_antrian === 'selesai' || $item->catatan?->transaksi?->status_pembayaran === 'lunas';
                                $itemPerawatan = ! $itemSelesai && ($item->status_antrian === 'dalam_perawatan' || $item->catatan !== null);
                                $pillClass = $itemSelesai
                                    ? 'border-[#BBF7D0] border-l-[#16A34A] bg-[#F0FDF4] text-[#166534]'
                                    : ($itemPerawatan
                                        ? 'border-[#99E2F0] border-l-[#0BA4C5] bg-[#ECFAFD] text-[#085E75] font-semibold'
                                        : 'border-[#C4DFF5] border-l-[#1274D8] bg-[#EDF6FD] text-[#0B4A8B] font-semibold');
                                $jamClass = $itemSelesai ? 'text-[#15803D]' : ($itemPerawatan ? 'text-[#0A8FB5]' : 'text-[#0E71D4]');
                            @endphp
                            <div class="truncate rounded-md border border-l-[3px] px-1.5 py-0.5 text-[11px] {{ $pillClass }}">
                                <span class="font-extrabold tabular-nums {{ $jamClass }}">{{ substr($item->jam_kunjungan, 0, 5) }}</span>
                                {{ $item->pasien->nama_pasien }}@if ($itemSelesai)<span class="ml-0.5 text-[#16A34A]">&#10003;</span>@endif
                            </div>
                        @endforeach
                        @if ($jumlahHari > 3)
                            <div class="text-[10px] font-bold text-[#1274D8]">+{{ $jumlahHari - 3 }} lainnya</div>
                        @endif
                    </div>
                </a>
            @endfor
        </div>
        </div>
        </div>
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-[#D6E8F8] bg-[#F2F8FD]/75 px-5 py-3 text-xs font-medium text-[#4B6884]">
            <span class="flex items-center gap-1.5"><span class="inline-block size-3 rounded bg-[#1274D8]"></span> Hari Ini</span>
            <span class="flex items-center gap-1.5"><span class="inline-block size-3 rounded border border-[#1274D8] bg-[#E6F2FC] ring-1 ring-[#1274D8]"></span> Terpilih</span>
            <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded border border-[#C4DFF5] border-l-[3px] border-l-[#1274D8] bg-[#EDF6FD]"></span> Menunggu</span>
            <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded border border-[#99E2F0] border-l-[3px] border-l-[#0BA4C5] bg-[#ECFAFD]"></span> Dalam Perawatan</span>
            <span class="flex items-center gap-1.5"><span class="inline-block h-3 w-3 rounded border border-[#BBF7D0] border-l-[3px] border-l-[#16A34A] bg-[#F0FDF4]"></span> Selesai</span>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs lg:col-span-1">
        <div class="flex items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                    <x-icon name="clock" class="size-5" />
                </span>
                <div>
                    <h2 class="text-sm font-extrabold text-[#0A2240]">{{ $tanggalTerpilih->copy()->locale('id')->translatedFormat('d F Y') }}</h2>
                    <p class="text-xs font-medium text-[#4B6884]">{{ $agenda->count() }} jadwal terdaftar pada tanggal ini</p>
                </div>
            </div>
        </div>

        <div class="divide-y divide-[#D6E8F8]">
            @forelse ($agenda as $j)
                @php
                    $sudahSelesai = $j->status_antrian === 'selesai' || $j->catatan?->transaksi?->status_pembayaran === 'lunas';
                @endphp
                <div class="space-y-2.5 bg-white p-4 text-sm transition hover:bg-[#F2F8FD]/60 {{ $sudahSelesai ? '!bg-[#F2F8FD]/40' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-lg bg-[#0E71D4] px-2 py-0.5 text-xs font-extrabold text-white tabular-nums">
                                    {{ substr($j->jam_kunjungan, 0, 5) }}
                                </span>
                                <span class="inline-flex items-center rounded-lg border border-[#9BCBEF] bg-[#E6F2FC] px-2 py-0.5 font-mono text-[11px] font-bold text-[#0A5AA8] tabular-nums">
                                    {{ $j->kode_jadwal }}
                                </span>
                            </div>
                            <div class="mt-1.5 font-extrabold text-[#0A2240]">{{ $j->pasien->nama_pasien }}</div>
                            <div class="mt-0.5 text-xs font-medium text-[#4B6884]">{{ $j->pasien->kode_pasien }} &middot; {{ $j->pasien->usia }} Thn</div>
                        </div>
                        <span class="badge {{ $sudahSelesai ? 'badge-solid' : ($j->status_antrian === 'dalam_perawatan' || $j->catatan ? 'badge-info' : '') }} text-[10px]">
                            {{ $sudahSelesai ? 'Selesai' : ($j->catatan ? 'Dalam Perawatan' : ($labels[$j->status_antrian] ?? $j->status_antrian)) }}
                        </span>
                    </div>

                    @if (! $sudahSelesai)
                        <div class="flex flex-wrap gap-2 pt-1">
                            @if ($j->catatan)
                                <div class="flex w-full items-center justify-between rounded-xl border border-[#9BCBEF] bg-[#E6F2FC] px-3 py-2 text-xs">
                                    <span class="font-semibold text-[#0A5AA8]">Sudah diperiksa (Menunggu kasir)</span>
                                    <a href="{{ route('dokter.kunjungan.show', $j->catatan) }}" class="font-extrabold text-[#1274D8] hover:underline">Lihat Rekam &rarr;</a>
                                </div>
                            @elseif ($j->tanggal_kunjungan->isToday())
                                <a class="btn btn-primary w-full text-xs" href="{{ route('dokter.rekam-medis.create', [$j->pasien, 'jadwal' => $j->id_jadwal]) }}">
                                    <x-icon name="clipboard" class="size-3.5" />
                                    <span>Input Rekam Medis</span>
                                </a>
                            @else
                                <button type="button"
                                        disabled
                                        title="{{ $j->tanggal_kunjungan->isFuture() ? 'Pemeriksaan hanya dapat diinput tepat pada hari kunjungan' : 'Jadwal kunjungan ini telah melewati hari pemeriksaan' }}"
                                        class="btn btn-primary w-full cursor-not-allowed text-xs opacity-45">
                                    <x-icon name="clipboard" class="size-3.5" />
                                    <span>Input Rekam Medis</span>
                                </button>
                            @endif
                        </div>
                    @elseif ($j->catatan)
                        <div class="flex items-center justify-between rounded-xl border border-[#D6E8F8] bg-[#F2F8FD] px-3 py-2 text-xs">
                            <span class="font-medium text-[#4B6884]">Pemeriksaan selesai</span>
                            <a href="{{ route('dokter.kunjungan.show', $j->catatan) }}" class="font-extrabold text-[#1274D8] hover:underline">Lihat Detail &rarr;</a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white px-5 py-12 text-center">
                    <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="calendar" class="size-6" />
                    </div>
                    <div class="mt-3 text-sm font-bold text-[#0A2240]">Tidak ada agenda kunjungan pada tanggal ini</div>
                    <p class="mt-0.5 text-xs text-[#4B6884]">Pilih tanggal lain pada kalender untuk melihat jadwal pemeriksaan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
