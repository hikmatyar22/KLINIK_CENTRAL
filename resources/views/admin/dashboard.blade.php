@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan kegiatan harian klinik, jadwal pemeriksaan pasien, dan pembayaran kasir')
@section('content')
@php
    $stats = [
        [
            'Total Pasien Terdaftar',
            $totalPasien.' Pasien',
            'Jumlah pasien terdaftar di klinik',
            'users',
            'Data Pasien',
        ],
        [
            'Total Pendapatan',
            'Rp '.number_format($totalPendapatan ?? 0, 0, ',', '.'),
            'Pemasukan dari pembayaran lunas',
            'banknotes',
            'Keuangan Klinik',
        ],
        [
            'Total Kunjungan',
            $totalKunjungan.' Kunjungan',
            'Riwayat pemeriksaan gigi selesai',
            'clipboard',
            'Rekam Kunjungan',
        ],
        [
            'Jadwal Hari Ini',
            $jadwalHariIniCount.' Jadwal',
            $antrianAktifHariIni.' menunggu · '.$selesaiHariIniCount.' selesai hari ini',
            'calendar',
            'Antrian Harian',
        ],
    ];

    $totalKunjungan7Hari = (int) $grafikKunjungan->sum(fn ($d) => $d[1]);
    $totalPendapatan7Hari = (int) $grafikPendapatan->sum(fn ($d) => $d[1]);
    $rataKunjungan = round($totalKunjungan7Hari / 7, 1);
    $labelRataKunjungan = 'Rata-rata '.str_replace('.', ',', (string) $rataKunjungan).'/hari';
    $rataPendapatan = (int) round($totalPendapatan7Hari / 7);

    $maxKunjungan = max(1, (int) $grafikKunjungan->max(fn ($d) => $d[1]));
    $maxPendapatan = max(1, (int) $grafikPendapatan->max(fn ($d) => $d[1]));
    $lastIdx = max(0, $grafikPendapatan->count() - 1);

    $svgW = 600;
    $svgH = 195;
    $padX = 36;
    $padTop = 30;
    $padBot = 26;
    $usableW = $svgW - ($padX * 2);
    $usableH = $svgH - $padTop - $padBot;
    $countPts = max(1, $grafikPendapatan->count());

    $pts = [];
    foreach ($grafikPendapatan->values() as $i => [$hariLabel, $val]) {
        $x = $countPts > 1 ? round($padX + ($i * ($usableW / ($countPts - 1))), 1) : $svgW / 2;
        $ratio = $maxPendapatan > 0 ? ($val / $maxPendapatan) : 0;
        $y = round($padTop + $usableH - ($ratio * $usableH), 1);
        $pts[] = [
            'i' => $i,
            'x' => $x,
            'y' => $y,
            'hari' => $hariLabel,
            'nilai' => (int) $val,
            'format_rp' => 'Rp '.number_format((int) $val, 0, ',', '.'),
            'singkat' => $val >= 1000000
                ? number_format($val / 1000000, 1, ',', '.').' jt'
                : ($val > 0 ? number_format($val / 1000, 0, ',', '.').' rb' : 'Rp 0'),
        ];
    }

    $linePath = '';
    foreach ($pts as $idx => $pt) {
        if ($idx === 0) {
            $linePath .= "M {$pt['x']} {$pt['y']}";
        } else {
            $prev = $pts[$idx - 1];
            $cpx1 = round($prev['x'] + ($pt['x'] - $prev['x']) / 2.2, 1);
            $cpy1 = $prev['y'];
            $cpx2 = round($pt['x'] - ($pt['x'] - $prev['x']) / 2.2, 1);
            $cpy2 = $pt['y'];
            $linePath .= " C {$cpx1} {$cpy1}, {$cpx2} {$cpy2}, {$pt['x']} {$pt['y']}";
        }
    }
    $baseY = $padTop + $usableH;
    $firstX = $pts[0]['x'] ?? $padX;
    $lastX = $pts[count($pts) - 1]['x'] ?? ($svgW - $padX);
    $areaPath = $linePath ? "{$linePath} L {$lastX} {$baseY} L {$firstX} {$baseY} Z" : '';
@endphp

<div class="mb-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:mb-6 xl:grid-cols-4 xl:gap-4">
    @foreach ($stats as $idx => [$label, $nilai, $ket, $icon, $tag])
        <div class="relative flex h-full flex-col justify-between overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-4 shadow-xs xl:p-5">
            <div class="pointer-events-none absolute -top-10 -right-10 size-28 rounded-full bg-gradient-to-br from-[#7CE7F7]/25 to-transparent"></div>
            <div class="pointer-events-none absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-[#1274D8] via-[#0E71D4] to-[#0A5AA8]"></div>

            <div class="relative z-10 flex items-start justify-between gap-3 pl-1.5">
                <div class="min-w-0 flex-1">
                    <span class="inline-flex items-center whitespace-nowrap rounded-md bg-[#EDF6FD] px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-[#1274D8] ring-1 ring-[#C4DFF5]">
                        {{ $tag }}
                    </span>
                    <div class="mt-2 truncate text-[11px] font-extrabold uppercase tracking-wider text-[#4B6884] xl:text-xs" title="{{ $label }}">
                        {{ $label }}
                    </div>
                    <div class="mt-1 truncate text-xl font-extrabold tracking-tight text-[#0A2240] tabular-nums xl:text-2xl" title="{{ $nilai }}">
                        {{ $nilai }}
                    </div>
                </div>
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E6F2FC] to-[#DAECFA] text-[#1274D8] shadow-2xs ring-1 ring-[#9BCBEF] xl:size-12 xl:rounded-2xl">
                    <x-icon :name="$icon" class="size-4.5 xl:size-5" />
                </span>
            </div>

            <div class="relative z-10 mt-3.5 border-t border-[#D8EAF8] pt-2.5 pl-1.5 text-xs font-medium text-[#4B6884] xl:mt-4">
                {{ $ket }}
            </div>
        </div>
    @endforeach
</div>

<div class="mb-4 grid grid-cols-1 gap-4 xl:mb-6 xl:grid-cols-12 xl:gap-5">
    <div class="flex flex-col overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs xl:col-span-7" id="card-chart-pendapatan">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-4 py-3.5 sm:px-5 xl:px-6 xl:py-4">
            <div class="flex min-w-0 flex-1 items-center gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs xl:size-10">
                    <x-icon name="banknotes" class="size-4 xl:size-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm font-extrabold text-[#0A2240] sm:text-base">Pendapatan Klinik 7 Hari Terakhir</h2>
                    <p class="text-[11px] font-medium text-[#4B6884] sm:text-xs">Klik atau arahkan kursor untuk rincian harian</p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2 xl:gap-2.5">
                <div class="rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-right shadow-2xs">
                    <div class="text-[9.5px] font-bold uppercase tracking-wider text-[#1274D8] xl:text-[10px]">Total 7 Hari</div>
                    <div class="text-xs font-extrabold text-[#0A2240] tabular-nums">Rp {{ number_format($totalPendapatan7Hari, 0, ',', '.') }}</div>
                </div>
                <div class="hidden rounded-xl border border-[#CCE2F6] bg-white/85 px-3 py-1.5 text-right shadow-2xs sm:block">
                    <div class="text-[9.5px] font-bold uppercase tracking-wider text-[#4B6884] xl:text-[10px]">Rata-rata / Hari</div>
                    <div class="text-xs font-extrabold text-[#0A5AA8] tabular-nums">Rp {{ number_format($rataPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="flex flex-1 flex-col p-4 sm:p-5 xl:p-6">
            <div class="mb-3.5 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#CCE2F6] bg-[#F2F8FD] px-3.5 py-2.5 xl:mb-4 xl:px-4">
                <div class="flex items-center gap-2">
                    <span class="inline-block size-2.5 shrink-0 rounded-full bg-[#1274D8] ring-4 ring-[#1274D8]/15"></span>
                    <span class="text-xs font-bold text-[#4B6884]">Rincian Hari:</span>
                    <span id="rev-hover-day" class="text-xs font-extrabold text-[#0A2240]">{{ $pts[$lastIdx]['hari'] ?? '-' }} (Hari Ini)</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span id="rev-hover-val" class="text-sm font-extrabold text-[#1274D8] tabular-nums">{{ $pts[$lastIdx]['format_rp'] ?? 'Rp 0' }}</span>
                    <span id="rev-hover-badge" class="rounded-md border border-[#9BCBEF] bg-white px-2 py-0.5 text-[10px] font-bold text-[#0A5AA8]">
                        Klik / sentuh titik grafik
                    </span>
                </div>
            </div>

            <div class="relative mt-auto rounded-2xl border border-[#CCE2F6] bg-gradient-to-b from-[#F2F8FD]/60 to-white px-2 pt-3 pb-2 sm:px-3">
                <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="h-48 w-full overflow-visible sm:h-52" aria-label="Grafik Kurva Pendapatan 7 Hari Terakhir">
                    <defs>
                        <linearGradient id="oceanAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#0BA4C5" stop-opacity="0.38"/>
                            <stop offset="65%" stop-color="#1274D8" stop-opacity="0.10"/>
                            <stop offset="100%" stop-color="#1274D8" stop-opacity="0.0"/>
                        </linearGradient>
                        <linearGradient id="oceanLineGrad" x1="0" y1="0" x2="1" y2="0">
                            <stop offset="0%" stop-color="#0A5AA8"/>
                            <stop offset="50%" stop-color="#0E71D4"/>
                            <stop offset="100%" stop-color="#0BA4C5"/>
                        </linearGradient>
                    </defs>

                    @foreach ([0.0, 0.25, 0.5, 0.75] as $gRatio)
                        @php $gy = round($padTop + ($usableH * $gRatio), 1); @endphp
                        <line x1="{{ $padX }}" y1="{{ $gy }}" x2="{{ $svgW - $padX }}" y2="{{ $gy }}" stroke="#C4DFF5" stroke-dasharray="4 4" stroke-width="1"/>
                    @endforeach
                    @foreach ($pts as $ptGrid)
                        <line x1="{{ $ptGrid['x'] }}" y1="{{ $padTop }}" x2="{{ $ptGrid['x'] }}" y2="{{ $baseY }}" stroke="#BDDAF3" stroke-dasharray="3 3" stroke-width="1"/>
                        <line x1="{{ $ptGrid['x'] }}" y1="{{ $baseY }}" x2="{{ $ptGrid['x'] }}" y2="{{ $baseY + 4 }}" stroke="#6DB5E6" stroke-width="1.2"/>
                    @endforeach
                    <line x1="{{ $padX }}" y1="{{ $padTop }}" x2="{{ $padX }}" y2="{{ $baseY }}" stroke="#89C2EB" stroke-width="1.2"/>
                    <line x1="{{ $padX }}" y1="{{ $baseY }}" x2="{{ $svgW - $padX }}" y2="{{ $baseY }}" stroke="#89C2EB" stroke-width="1.2"/>

                    @if ($areaPath)
                        <path d="{{ $areaPath }}" fill="url(#oceanAreaGrad)" class="chart-area-animate"/>
                        <path d="{{ $linePath }}" fill="none" stroke="url(#oceanLineGrad)" stroke-width="3.2" stroke-linecap="round" class="chart-line-animate"/>
                    @endif

                    @foreach ($pts as $pt)
                        @php
                            $isLast = $pt['i'] === $lastIdx;
                            $isPeak = $pt['nilai'] > 0 && $pt['nilai'] === $maxPendapatan;
                        @endphp
                        <g class="group cursor-pointer"
                           data-rev-point
                           data-day="{{ $pt['hari'] }}{{ $isLast ? ' (Hari Ini)' : '' }}"
                           data-val="{{ $pt['format_rp'] }}"
                           data-raw="{{ $pt['nilai'] }}"
                           data-avg="{{ $rataPendapatan }}"
                           data-peak="{{ $isPeak ? '1' : '0' }}">
                            <line x1="{{ $pt['x'] }}" y1="{{ $padTop - 8 }}" x2="{{ $pt['x'] }}" y2="{{ $baseY }}"
                                  stroke="#0E71D4" stroke-width="1.2" stroke-dasharray="3 3"
                                  class="opacity-0 transition-opacity duration-150 group-hover:opacity-70" data-guide-line/>

                            @if ($isPeak)
                                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] - 31 }}" r="2.5" fill="#0BA4C5"/>
                            @endif

                            <g class="transition-transform duration-200 group-hover:-translate-y-1">
                                <rect x="{{ $pt['x'] - 26 }}" y="{{ $pt['y'] - 25 }}" width="52" height="17" rx="5"
                                      fill="{{ $isLast || $isPeak ? '#0B4A8B' : '#FFFFFF' }}"
                                      stroke="{{ $isLast || $isPeak ? '#0B4A8B' : '#9BCBEF' }}" stroke-width="1"/>
                                <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 13.5 }}" text-anchor="middle"
                                      fill="{{ $isLast || $isPeak ? '#7CE7F7' : '#0A2240' }}"
                                      class="text-[9.5px] font-extrabold tabular-nums">
                                    {{ $pt['singkat'] }}
                                </text>
                            </g>

                            <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="11"
                                    fill="#0BA4C5" fill-opacity="0.18"
                                    class="{{ $isLast ? 'opacity-100' : 'opacity-0' }} transition-opacity duration-150 group-hover:opacity-100" data-halo/>
                            <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="5.5"
                                    fill="{{ $isLast ? '#0B4A8B' : '#1274D8' }}" stroke="#FFFFFF" stroke-width="2.2"
                                    class="transition-colors duration-150 group-hover:fill-[#0B4A8B]"/>

                            <text x="{{ $pt['x'] }}" y="{{ $svgH - 5 }}" text-anchor="middle"
                                  fill="{{ $isLast ? '#0B4A8B' : '#4B6884' }}"
                                  class="text-[10.5px] {{ $isLast ? 'font-extrabold' : 'font-semibold' }} transition-colors group-hover:fill-[#1274D8] group-hover:font-extrabold">
                                {{ $pt['hari'] }}
                            </text>

                            <rect x="{{ $pt['x'] - 32 }}" y="0" width="64" height="{{ $svgH }}" fill="transparent"/>
                        </g>
                    @endforeach
                </svg>
            </div>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs xl:col-span-5" id="card-chart-kunjungan">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-4 py-3.5 sm:px-5 xl:px-6 xl:py-4">
            <div class="flex min-w-0 flex-1 items-center gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs xl:size-10">
                    <x-icon name="calendar" class="size-4 xl:size-5" />
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm font-extrabold text-[#0A2240] sm:text-base">Kunjungan 7 Hari Terakhir</h2>
                    <p class="text-[11px] font-medium text-[#4B6884] sm:text-xs">Kedatangan pasien harian dalam seminggu</p>
                </div>
            </div>

            <div class="shrink-0 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-right shadow-2xs">
                <div class="text-[9.5px] font-bold uppercase tracking-wider text-[#1274D8] xl:text-[10px]">Total Mingguan</div>
                <div class="text-xs font-extrabold text-[#0A2240] tabular-nums">{{ $totalKunjungan7Hari }} Kunjungan</div>
            </div>
        </div>

        <div class="flex flex-1 flex-col p-4 sm:p-5 xl:p-6">
            <div class="mb-3.5 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#CCE2F6] bg-[#F2F8FD] px-3.5 py-2.5 xl:mb-4 xl:px-4">
                <div class="flex items-center gap-2">
                    <span class="inline-block size-2.5 shrink-0 rounded-full bg-[#1274D8] ring-4 ring-[#1274D8]/15"></span>
                    <span id="vis-hover-day" class="text-xs font-extrabold text-[#0A2240]">
                        {{ $grafikKunjungan->last()[0] ?? '-' }} (Hari Ini)
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="vis-hover-val" class="text-sm font-extrabold text-[#1274D8] tabular-nums">
                        {{ $grafikKunjungan->last()[1] ?? 0 }} Pasien
                    </span>
                    <span id="vis-hover-badge" class="rounded-md border border-[#9BCBEF] bg-white px-2 py-0.5 text-[10px] font-bold text-[#0A5AA8]">
                        Rata-rata {{ str_replace('.', ',', (string) $rataKunjungan) }}/hari
                    </span>
                </div>
            </div>

            <div class="relative mt-auto grid h-52 grid-cols-7 items-end rounded-2xl border border-[#CCE2F6] bg-gradient-to-b from-[#F2F8FD]/60 to-white px-1.5 pt-8 pb-3 sm:h-56 sm:px-2.5" id="vis-chart-box">
                <div class="pointer-events-none absolute inset-x-3 top-8 bottom-10 flex flex-col justify-between border-b border-l border-[#89C2EB] sm:inset-x-3.5">
                    <div class="border-b border-dashed border-[#C4DFF5]"></div>
                    <div class="border-b border-dashed border-[#C4DFF5]"></div>
                    <div class="border-b border-dashed border-[#C4DFF5]"></div>
                    <div></div>
                </div>

                @foreach ($grafikKunjungan->values() as $idx => [$hari, $nilai])
                    @php
                        $isTodayBar = $idx === ($grafikKunjungan->count() - 1);
                        $isPeakBar = $nilai > 0 && $nilai === $maxKunjungan;
                        $tinggiPersen = $nilai > 0 ? max(16, round($nilai / $maxKunjungan * 100)) : 7;
                        $delayMs = $idx * 65;
                        $hariParts = explode(' ', (string) $hari, 2);
                    @endphp
                    <div class="group relative z-10 flex h-full min-w-0 cursor-pointer flex-col items-center justify-end border-r border-dashed border-[#BDDAF3]/90 px-0.5 text-xs last:border-r-0 sm:px-1.5"
                         data-vis-bar
                         data-day="{{ $hari }}{{ $isTodayBar ? ' (Hari Ini)' : '' }}"
                         data-val="{{ $nilai }} Pasien"
                         data-peak="{{ $isPeakBar ? '1' : '0' }}">
                        <div class="pointer-events-none absolute top-0 bottom-7 left-1/2 -z-10 w-px -translate-x-1/2 border-l border-dotted border-[#9BCBEF] transition-colors group-hover:border-[#1274D8]"></div>
                        <span class="mb-1.5 rounded-md border px-1.5 py-0.5 text-[10px] font-extrabold tabular-nums transition-all duration-200 group-hover:-translate-y-1 group-hover:border-[#1274D8] group-hover:bg-[#0B4A8B] group-hover:text-[#7CE7F7] {{ $isTodayBar || $isPeakBar ? 'border-[#0B4A8B] bg-[#0B4A8B] text-[#7CE7F7]' : ($nilai > 0 ? 'border-[#9BCBEF] bg-white text-[#0A2240]' : 'border-transparent text-[#7C98B3]') }}">
                            {{ $nilai }}
                        </span>

                        <div class="chart-bar-animate w-full max-w-8 rounded-t-xl transition-all duration-200 group-hover:scale-x-105 group-hover:brightness-110 sm:max-w-10 {{ $nilai > 0 ? ($isTodayBar ? 'bg-gradient-to-t from-[#072852] via-[#0A5AA8] to-[#0BA4C5] ring-2 ring-[#0BA4C5]/50 shadow-sm' : 'bg-gradient-to-t from-[#0B87B8] via-[#1274D8] to-[#14B8D4] shadow-2xs') : 'bg-[#C4DFF5]/70' }}"
                             style="height: {{ $tinggiPersen }}%; animation-delay: {{ $delayMs }}ms;"></div>

                        <span class="mt-2 flex flex-col items-center text-center text-[10px] leading-tight transition-colors group-hover:font-extrabold group-hover:text-[#1274D8] sm:text-[10.5px] {{ $isTodayBar ? 'font-extrabold text-[#0B4A8B]' : 'font-semibold text-[#4B6884]' }}">
                            <span>{{ $hariParts[0] ?? $hari }}</span>
                            @if (isset($hariParts[1]))
                                <span class="tabular-nums">{{ $hariParts[1] }}</span>
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 gap-4 xl:grid-cols-12 xl:gap-5">
    <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs xl:col-span-5">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-4 py-3.5 sm:flex-nowrap xl:gap-3 xl:px-5 xl:py-4">
                <div class="flex min-w-0 flex-1 items-center gap-2.5 xl:gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs xl:size-10">
                        <x-icon name="wallet" class="size-4 xl:size-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 class="truncate text-sm font-extrabold text-[#0A2240]">Pembayaran Kasir Tertunda</h2>
                            <span class="badge badge-info shrink-0 !bg-white shadow-2xs">{{ $menungguPembayaranCount }} Pasien</span>
                        </div>
                        <p class="truncate text-[11px] font-medium text-[#4B6884] xl:text-xs">Pasien selesai diperiksa &amp; menunggu pembayaran</p>
                    </div>
                </div>
                <a href="{{ route('admin.kunjungan.index') }}" class="btn shrink-0 !px-2.5 !py-1 text-xs font-semibold xl:!px-3 xl:!py-1.5">
                    <span>Kunjungan</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="table-x w-full">
                    <thead>
                        <tr>
                            <th class="!pl-4 !pr-2 xl:!pl-5 xl:!pr-3">Pasien &amp; Tindakan</th>
                            <th class="w-32 !px-2 xl:w-36 xl:!px-3">Tagihan</th>
                            <th class="w-28 !pl-2 !pr-4 text-center xl:w-32 xl:!pl-3 xl:!pr-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($menungguPembayaran as $c)
                        @php
                            $p = $c->rekamMedis->pasien;
                            $t = $c->transaksi;
                            $adaHargaKosong = $c->detailTindakan->contains(fn ($d) => $d->harga === null);
                            $inisial = collect(explode(' ', $p->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                        @endphp
                        <tr>
                            <td class="max-w-0 !pl-4 !pr-2 xl:!pl-5 xl:!pr-3">
                                <div class="flex items-center gap-2.5 xl:gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF] xl:size-9">
                                        {{ $inisial }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-extrabold text-[#0A2240]" title="{{ $p->nama_pasien }}">{{ $p->nama_pasien }}</div>
                                        <div class="truncate text-xs font-medium text-[#4B6884]" title="{{ $c->tanggal_periksa->format('d/m/Y') }} · {{ $c->dokter->nama_lengkap }}">
                                            {{ $c->tanggal_periksa->format('d/m/Y') }} &middot; {{ $c->dokter->nama_lengkap }}
                                        </div>
                                        <div class="mt-0.5 truncate text-[11px] font-semibold text-[#1274D8]" title="{{ $c->tindakan_gigi }}">
                                            {{ $c->tindakan_gigi }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="!px-2 align-middle whitespace-nowrap xl:!px-3">
                                @if ($t && $adaHargaKosong)
                                    <div class="font-extrabold text-[#0A2240] tabular-nums">{{ $t->total_rupiah }}</div>
                                    <div class="mt-0.5 text-[10px] leading-tight font-semibold text-red-700">
                                        {{ $t->kode }} &middot; Harga baru kosong
                                    </div>
                                @elseif ($t)
                                    <div class="font-extrabold text-[#0A2240] tabular-nums">{{ $t->total_rupiah }}</div>
                                    <div class="mt-0.5 text-[10px] leading-tight font-semibold text-[#1274D8]">
                                        {{ $t->kode }} &middot; Belum Bayar
                                    </div>
                                @elseif ($adaHargaKosong)
                                    <span class="badge badge-info text-[10px]">Perlu Isi Harga</span>
                                @else
                                    <div class="font-extrabold text-[#0A2240] tabular-nums">Rp {{ number_format($c->totalHarga(), 0, ',', '.') }}</div>
                                    <div class="mt-0.5 text-[10px] leading-tight font-semibold text-[#1274D8]">Belum Diproses</div>
                                @endif
                            </td>
                            <td class="!pl-2 !pr-4 text-center whitespace-nowrap xl:!pl-3 xl:!pr-5">
                                <a href="{{ route('admin.kunjungan.show', ['catatan' => $c, 'pembayaran' => 1]) }}"
                                   class="btn btn-primary !min-h-8 !px-2.5 !py-1 text-xs font-bold xl:!px-3 xl:!py-1.5">
                                    <span>{{ ($t && ! $adaHargaKosong) ? 'Lunasi' : 'Isi Harga' }}</span>
                                    <x-icon name="arrow-right" class="size-3.5" />
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-14 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="flex size-11 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                                        <x-icon name="check-circle" class="size-5" />
                                    </span>
                                    <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Tidak Ada Pembayaran Tertunda</div>
                                    <p class="mt-1 text-xs leading-relaxed text-[#4B6884]">Seluruh biaya pemeriksaan pasien saat ini sudah diselesaikan dengan baik.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs xl:col-span-7">
        <div>
            @php
                $tampilHariIni = $jadwalHariIni->isNotEmpty();
                $daftarJadwalTampil = $tampilHariIni ? $jadwalHariIni : $jadwalMendatang;
            @endphp
            <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-4 py-3.5 sm:flex-nowrap xl:gap-3 xl:px-5 xl:py-4">
                <div class="flex min-w-0 flex-1 items-center gap-2.5 xl:gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs xl:size-10">
                        <x-icon name="calendar" class="size-4 xl:size-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 class="truncate text-sm font-extrabold text-[#0A2240]">
                                {{ $tampilHariIni ? 'Jadwal Pemeriksaan Hari Ini' : 'Jadwal Pemeriksaan Terdekat' }}
                            </h2>
                            <span class="badge badge-info shrink-0 !bg-white shadow-2xs">
                                {{ $daftarJadwalTampil->count() }} Jadwal
                            </span>
                        </div>
                        <p class="truncate text-[11px] font-medium text-[#4B6884] xl:text-xs">
                            {{ $tampilHariIni ? 'Daftar giliran pemeriksaan pasien pada hari ini' : 'Daftar jadwal pemeriksaan pasien pada hari terdekat berikutnya' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin.jadwal.index') }}" class="btn shrink-0 !px-2.5 !py-1 text-xs font-semibold xl:!px-3 xl:!py-1.5">
                    <span>Buka Kalender</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="table-x w-full">
                    <thead>
                        <tr>
                            <th class="!pl-4 !pr-2 xl:!pl-5 xl:!pr-3">Pasien &amp; Perawat</th>
                            <th class="w-28 !px-2 xl:w-32 xl:!px-3">Waktu</th>
                            <th class="w-28 !px-2 text-center xl:w-36 xl:!px-3">Status</th>
                            <th class="w-32 !pl-2 !pr-4 text-center xl:w-36 xl:!pl-3 xl:!pr-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                @forelse ($daftarJadwalTampil as $a)
                    @php
                        $isSelesai = $a->status_antrian === 'selesai' || $a->catatan?->transaksi?->status_pembayaran === 'lunas';
                        $isDalamPerawatan = ! $isSelesai && ($a->status_antrian === 'dalam_perawatan' || $a->catatan);
                        $isHariIni = $a->tanggal_kunjungan->isToday();
                        $inisial = collect(explode(' ', $a->pasien->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                    @endphp
                    <tr>
                        <td class="max-w-0 !pl-4 !pr-2 xl:!pl-5 xl:!pr-3">
                            <div class="flex items-center gap-2.5 xl:gap-3">
                                <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF] xl:size-9">
                                    {{ $inisial }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="truncate font-extrabold text-[#0A2240]">{{ $a->pasien->nama_pasien }}</div>
                                    <div class="truncate text-xs font-medium text-[#4B6884]">{{ $a->dokter->nama_lengkap }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="!px-2 whitespace-nowrap xl:!px-3">
                            <div class="font-extrabold text-[#1274D8] tabular-nums">{{ substr($a->jam_kunjungan, 0, 5) }} WIB</div>
                            <div class="text-[11px] font-medium text-[#4B6884] tabular-nums">
                                {{ $isHariIni ? 'Hari Ini' : $a->tanggal_kunjungan->copy()->locale('id')->translatedFormat('d M Y') }}
                            </div>
                        </td>
                        <td class="!px-2 text-center whitespace-nowrap xl:!px-3">
                            @if ($isSelesai)
                                <span class="badge badge-solid">Selesai</span>
                            @elseif ($isDalamPerawatan)
                                <span class="badge badge-info">Sedang Diperiksa</span>
                            @else
                                <span class="badge">Menunggu</span>
                            @endif
                        </td>
                        <td class="!pl-2 !pr-4 text-center whitespace-nowrap xl:!pl-3 xl:!pr-5">
                            @if (! $isSelesai && $a->catatan)
                                <a href="{{ route('admin.kunjungan.edit', $a->catatan) }}"
                                   class="btn btn-primary !min-h-8 !px-2.5 !py-1 text-xs font-bold xl:!px-3 xl:!py-1.5">
                                    <span>Proses Bayar</span>
                                    <x-icon name="arrow-right" class="size-3.5" />
                                </a>
                            @elseif ($a->catatan)
                                <a href="{{ route('admin.kunjungan.show', $a->catatan) }}"
                                   class="btn !min-h-8 !px-2.5 !py-1 text-xs font-bold xl:!px-3 xl:!py-1.5">
                                    <x-icon name="eye" class="size-3.5" />
                                    <span>Detail</span>
                                </a>
                            @else
                                <a href="{{ route('admin.jadwal.index', ['tanggal' => $a->tanggal_kunjungan->toDateString(), 'bulan' => $a->tanggal_kunjungan->format('Y-m')]) }}"
                                   class="btn !min-h-8 !px-2.5 !py-1 text-xs font-bold xl:!px-3 xl:!py-1.5">
                                    <span>Lihat Jadwal</span>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-14 text-center">
                            <div class="mx-auto flex max-w-xs flex-col items-center">
                                <span class="flex size-11 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                                    <x-icon name="calendar" class="size-5" />
                                </span>
                                <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Belum Ada Jadwal Pemeriksaan</div>
                                <p class="mt-1 text-xs leading-relaxed text-[#4B6884]">Silakan tambahkan jadwal pemeriksaan baru melalui menu Jadwal Kontrol.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const revCard = document.getElementById('card-chart-pendapatan');
    const revDayEl = document.getElementById('rev-hover-day');
    const revValEl = document.getElementById('rev-hover-val');
    const revBadgeEl = document.getElementById('rev-hover-badge');
    const revPoints = [...document.querySelectorAll('[data-rev-point]')];
    const lastRevPt = revPoints[revPoints.length - 1];

    const renderRevPoint = pt => {
        if (!pt || !revDayEl || !revValEl || !revBadgeEl) return;
        revDayEl.textContent = pt.dataset.day || '-';
        revValEl.textContent = pt.dataset.val || 'Rp 0';
        const raw = parseInt(pt.dataset.raw || '0', 10);
        const avg = parseInt(pt.dataset.avg || '0', 10);
        const isPeak = pt.dataset.peak === '1';

        if (isPeak) {
            revBadgeEl.textContent = '★ Puncak Mingguan';
        } else if (raw === 0) {
            revBadgeEl.textContent = 'Belum ada transaksi';
        } else if (raw >= avg) {
            revBadgeEl.textContent = 'Di atas rata-rata harian';
        } else {
            revBadgeEl.textContent = 'Di bawah rata-rata harian';
        }
    };

    revPoints.forEach(pt => {
        pt.addEventListener('mouseenter', () => renderRevPoint(pt));
        pt.addEventListener('click', () => renderRevPoint(pt));
    });
    if (revCard && lastRevPt) {
        renderRevPoint(lastRevPt);
        revCard.addEventListener('mouseleave', () => renderRevPoint(lastRevPt));
    }

    const visCard = document.getElementById('card-chart-kunjungan');
    const visDayEl = document.getElementById('vis-hover-day');
    const visValEl = document.getElementById('vis-hover-val');
    const visBadgeEl = document.getElementById('vis-hover-badge');
    const visBars = [...document.querySelectorAll('[data-vis-bar]')];
    const lastVisBar = visBars[visBars.length - 1];
    const defaultVisAvgLabel = @json($labelRataKunjungan);

    const renderVisBar = bar => {
        if (!bar || !visDayEl || !visValEl) return;
        visDayEl.textContent = bar.dataset.day || '-';
        visValEl.textContent = bar.dataset.val || '0 Pasien';
        if (visBadgeEl) {
            visBadgeEl.textContent = bar.dataset.peak === '1' ? '★ Puncak Mingguan' : defaultVisAvgLabel;
        }
    };

    visBars.forEach(bar => {
        bar.addEventListener('mouseenter', () => renderVisBar(bar));
        bar.addEventListener('click', () => renderVisBar(bar));
    });
    if (visCard && lastVisBar) {
        renderVisBar(lastVisBar);
        visCard.addEventListener('mouseleave', () => renderVisBar(lastVisBar));
    }
})();
</script>
@endsection
