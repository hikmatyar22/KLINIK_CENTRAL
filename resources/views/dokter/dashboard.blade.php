@extends('layouts.app')
@section('title', 'Dashboard Perawat')
@section('subtitle', 'Ringkasan antrian pemeriksaan pasien hari ini, jadwal mendatang terdekat, dan riwayat perawatan terbaru')
@section('content')
@php
    $stats = [
        [
            'Menunggu Pemeriksaan',
            $menunggu.' Pasien',
            'Pasien hari ini di ruang tunggu',
            'clock',
            'Antrian Hari Ini',
        ],
        [
            'Dalam Perawatan',
            $dalamPerawatan.' Pasien',
            'Sedang diperiksa / menunggu kasir',
            'clipboard',
            'Proses Klinis',
        ],
        [
            'Selesai Hari Ini',
            $selesai.' Pasien',
            'Pemeriksaan hari ini telah tuntas',
            'check-circle',
            'Progres Harian',
        ],
        [
            'Total Kunjungan Saya',
            $totalRekam.' Kunjungan',
            'Akumulasi rekam medis ditangani',
            'users',
            'Rekam Medis',
        ],
    ];
@endphp

<div class="mb-4 grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:mb-6 xl:grid-cols-4 xl:gap-4">
    @foreach ($stats as [$label, $nilai, $ket, $icon, $tag])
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
    <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs xl:col-span-7">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-4 py-3.5 xl:gap-3 xl:px-5 xl:py-4">
                <div class="flex min-w-0 items-center gap-2.5 xl:gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs xl:size-10">
                        <x-icon name="calendar" class="size-4 xl:size-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-sm font-extrabold text-[#0A2240]">Agenda Pemeriksaan Hari Ini</h2>
                            <span class="badge badge-info shrink-0 !bg-white shadow-2xs">{{ $jadwalHariIni->count() }} Jadwal</span>
                        </div>
                        <p class="truncate text-[11px] font-medium text-[#4B6884] xl:text-xs">Daftar giliran pemeriksaan pasien Anda pada hari ini</p>
                    </div>
                </div>
                <a href="{{ route('dokter.jadwal.index') }}" class="btn shrink-0 !px-2.5 !py-1 text-xs font-semibold xl:!px-3 xl:!py-1.5">
                    <span>Buka Kalender</span>
                    <x-icon name="arrow-right" class="size-3.5" />
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="table-x w-full">
                    <thead>
                        <tr>
                            <th class="!pl-4 !pr-2 xl:!pl-5 xl:!pr-3">Pasien</th>
                            <th class="w-24 !px-2 xl:w-28 xl:!px-3">Waktu</th>
                            <th class="w-28 !px-2 text-center xl:w-36 xl:!px-3">Status</th>
                            <th class="w-32 !pl-2 !pr-4 text-center xl:w-36 xl:!pl-3 xl:!pr-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($jadwalHariIni as $j)
                        @php
                            $sudahSelesai = $j->status_antrian === 'selesai' || $j->catatan?->transaksi?->status_pembayaran === 'lunas';
                            $isDalamPerawatan = ! $sudahSelesai && ($j->status_antrian === 'dalam_perawatan' || $j->catatan);
                            $inisial = collect(explode(' ', $j->pasien->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                        @endphp
                        <tr class="transition hover:bg-[#F2F8FD]/80">
                            <td class="max-w-0 !pl-4 !pr-2 xl:!pl-5 xl:!pr-3">
                                <div class="flex items-center gap-2.5 xl:gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E6F2FC] to-[#CEE6F9] text-xs font-extrabold text-[#0A5AA8] ring-1 ring-[#9BCBEF] xl:size-9">
                                        {{ $inisial }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-extrabold text-[#0A2240]">{{ $j->pasien->nama_pasien }}</div>
                                        <div class="truncate text-xs font-medium text-[#4B6884]">
                                            {{ $j->pasien->kode_pasien }} &middot; {{ $j->pasien->usia }} Thn &middot; {{ $j->kode_jadwal }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="!px-2 whitespace-nowrap xl:!px-3">
                                <div class="font-extrabold text-[#1274D8] tabular-nums">{{ substr($j->jam_kunjungan, 0, 5) }} WIB</div>
                                <div class="text-[11px] font-medium text-[#4B6884]">Hari Ini</div>
                            </td>
                            <td class="!px-2 text-center whitespace-nowrap xl:!px-3">
                                @if ($sudahSelesai)
                                    <span class="badge badge-solid">Selesai</span>
                                @elseif ($isDalamPerawatan)
                                    <span class="badge badge-info">Dalam Perawatan</span>
                                @else
                                    <span class="badge">Menunggu</span>
                                @endif
                            </td>
                            <td class="!pl-2 !pr-4 whitespace-nowrap text-center xl:!pl-3 xl:!pr-5">
                                @if ($j->catatan)
                                    <a class="inline-flex items-center gap-1.5 rounded-xl border border-[#C4DFF5] bg-white px-3 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8]"
                                       href="{{ route('dokter.kunjungan.show', $j->catatan) }}">
                                        <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                                        <span>Detail</span>
                                    </a>
                                @else
                                    <a class="btn btn-primary !min-h-8 !px-3 !py-1.5 text-xs font-bold"
                                       href="{{ route('dokter.rekam-medis.create', [$j->pasien, 'jadwal' => $j->id_jadwal]) }}">
                                        <x-icon name="clipboard" class="size-3.5" />
                                        <span>Mulai Periksa</span>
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
                                    <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Tidak Ada Jadwal Pemeriksaan Hari Ini</div>
                                    <p class="mt-1 text-xs leading-relaxed text-[#4B6884]">Anda dapat memeriksa daftar jadwal hari berikutnya pada tabel di sebelah kanan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs xl:col-span-5">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2.5 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-4 py-3.5 xl:gap-3 xl:px-5 xl:py-4">
                <div class="flex min-w-0 items-center gap-2.5 xl:gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs xl:size-10">
                        <x-icon name="clock" class="size-4 xl:size-5" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="truncate text-sm font-extrabold text-[#0A2240]">Jadwal Mendatang Terdekat</h2>
                            <span class="badge badge-info shrink-0 !bg-white shadow-2xs">{{ $jadwalMendatang->count() }} Jadwal</span>
                        </div>
                        <p class="truncate text-[11px] font-medium text-[#4B6884] xl:text-xs">Antrian pemeriksaan pasien pada hari berikutnya</p>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="table-x w-full">
                    <thead>
                        <tr>
                            <th class="!pl-4 !pr-2 xl:!pl-5 xl:!pr-3">Pasien</th>
                            <th class="w-32 !px-2 xl:w-36 xl:!px-3">Tanggal &amp; Jam</th>
                            <th class="w-24 !pl-2 !pr-4 text-center xl:w-28 xl:!pl-3 xl:!pr-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($jadwalMendatang as $jm)
                        @php
                            $inisial = collect(explode(' ', $jm->pasien->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                            $isBesok = $jm->tanggal_kunjungan->isTomorrow();
                        @endphp
                        <tr class="transition hover:bg-[#F2F8FD]/80">
                            <td class="max-w-0 !pl-4 !pr-2 xl:!pl-5 xl:!pr-3">
                                <div class="flex items-center gap-2.5 xl:gap-3">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E6F2FC] to-[#CEE6F9] text-xs font-extrabold text-[#0A5AA8] ring-1 ring-[#9BCBEF] xl:size-9">
                                        {{ $inisial }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-extrabold text-[#0A2240]">{{ $jm->pasien->nama_pasien }}</div>
                                        <div class="truncate text-xs font-medium text-[#4B6884]">
                                            {{ $jm->pasien->kode_pasien }} &middot; {{ $jm->kode_jadwal }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="!px-2 whitespace-nowrap xl:!px-3">
                                <div class="font-extrabold text-[#1274D8] tabular-nums">{{ substr($jm->jam_kunjungan, 0, 5) }} WIB</div>
                                <div class="text-[11px] font-semibold text-[#4B6884] tabular-nums">
                                    {{ $isBesok ? 'Besok · ' : '' }}{{ $jm->tanggal_kunjungan->copy()->locale('id')->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td class="!pl-2 !pr-4 text-center whitespace-nowrap xl:!pl-3 xl:!pr-5">
                                <a href="{{ route('dokter.jadwal.index', ['bulan' => $jm->tanggal_kunjungan->format('Y-m'), 'tanggal' => $jm->tanggal_kunjungan->toDateString()]) }}"
                                   class="inline-flex items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white px-2.5 py-1 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8]">
                                    <x-icon name="calendar" class="size-3.5 text-[#1274D8]" />
                                    <span>Lihat</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-14 text-center">
                                <div class="mx-auto flex max-w-xs flex-col items-center">
                                    <span class="flex size-11 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                                        <x-icon name="clock" class="size-5" />
                                    </span>
                                    <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Belum Ada Jadwal Mendatang</div>
                                    <p class="mt-1 text-xs leading-relaxed text-[#4B6884]">Jadwal pemeriksaan untuk hari-hari berikutnya belum ditambahkan oleh Admin.</p>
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

<div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
        <div class="flex items-center gap-3">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                <x-icon name="tooth" class="size-5" />
            </span>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-sm font-extrabold text-[#0A2240]">Riwayat Pemeriksaan Terakhir Saya</h2>
                    <span class="badge badge-info !bg-white shadow-2xs">{{ $riwayatTerbaru->count() }} Kunjungan Terbaru</span>
                </div>
                <p class="text-xs font-medium text-[#4B6884]">Daftar catatan pemeriksaan klinis, diagnosa, dan odontogram terakhir yang Anda simpan</p>
            </div>
        </div>
        <a href="{{ route('dokter.kunjungan.index', ['saya' => 1]) }}" class="btn !px-3.5 !py-1.5 text-xs font-semibold">
            <span>Semua Kunjungan Saya</span>
            <x-icon name="arrow-right" class="size-3.5" />
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="table-x">
            <thead>
                <tr>
                    <th class="w-28 !pl-5 !pr-3">Tanggal</th>
                    <th class="!px-3">Pasien</th>
                    <th class="!px-3">Diagnosa &amp; Tindakan Perawatan</th>
                    <th class="hidden w-36 !px-3 md:table-cell">Elemen Gigi</th>
                    <th class="w-28 !pl-3 !pr-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($riwayatTerbaru as $c)
                @php
                    $p = $c->rekamMedis->pasien;
                    $inisial = collect(explode(' ', $p->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                    $gigiListStr = implode(', ', array_keys($c->permukaan_terpilih));
                @endphp
                <tr class="transition hover:bg-[#F2F8FD]/80">
                    <td class="!pl-5 !pr-3 whitespace-nowrap font-bold text-[#0A2240] tabular-nums">{{ $c->tanggal_periksa->format('d/m/Y') }}</td>
                    <td class="!px-3">
                        <div class="flex items-center gap-2.5 md:gap-3">
                            <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E6F2FC] to-[#CEE6F9] text-xs font-extrabold text-[#0A5AA8] ring-1 ring-[#9BCBEF] md:size-9">
                                {{ $inisial }}
                            </span>
                            <div class="min-w-0">
                                <div class="truncate font-extrabold text-[#0A2240]">{{ $p->nama_pasien }}</div>
                                <div class="text-xs font-medium text-[#4B6884]">{{ $p->kode_pasien }} &middot; {{ $p->usia }} Thn</div>
                            </div>
                        </div>
                    </td>
                    <td class="max-w-xs !px-3 sm:max-w-sm md:max-w-xl">
                        <div class="line-clamp-1 font-bold text-[#0A5AA8]" title="{{ $c->diagnosa }}">{{ \Illuminate\Support\Str::limit($c->diagnosa, 75) }}</div>
                        <div class="mt-0.5 line-clamp-1 text-xs font-medium text-[#4B6884]" title="{{ $c->tindakan_gigi }}">{{ \Illuminate\Support\Str::limit($c->tindakan_gigi, 85) }}</div>
                        @if ($gigiListStr !== '')
                            <div class="mt-0.5 text-[11px] font-semibold text-[#1274D8] md:hidden">Gigi: <span class="font-mono font-bold">{{ $gigiListStr }}</span></div>
                        @endif
                    </td>
                    <td class="hidden !px-3 md:table-cell">@include('kunjungan.gigi-mini', ['permukaan' => $c->permukaan_terpilih])</td>
                    <td class="!pl-3 !pr-5 whitespace-nowrap text-center">
                        <a href="{{ route('dokter.kunjungan.show', $c) }}"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-[#C4DFF5] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8] md:px-3">
                            <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                            <span>Detail</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-12 text-center">
                        <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="clipboard" class="size-6" />
                        </div>
                        <div class="mt-3 text-sm font-bold text-[#0A2240]">Belum ada riwayat pemeriksaan</div>
                        <p class="mt-0.5 text-xs text-[#4B6884]">Catatan rekam medis yang Anda simpan akan muncul di sini.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
