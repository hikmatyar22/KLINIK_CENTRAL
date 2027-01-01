@extends('layouts.app')
@section('title', 'Kunjungan')
@section('subtitle', 'Daftar pasien yang telah melakukan kunjungan pemeriksaan gigi')
@section('content')
@if ($pasien)
    @php $medis = $pasien->rekamMedis; @endphp

    <div class="mb-3 flex justify-end">
        <a href="{{ route('dokter.kunjungan.index') }}"
           class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-[#9BCBEF] bg-white px-4 py-2 text-xs font-extrabold text-[#0B4A8B] shadow-xs transition hover:border-[#0BA4C5] hover:bg-[#EDF6FD] hover:text-[#072852]">
            <x-icon name="arrow-left" class="size-3.5 text-[#1274D8]" />
            <span>Kembali</span>
        </a>
    </div>

    <div class="mb-5 overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white shadow-xs">
        <div class="bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-7 py-5 text-white">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/30 backdrop-blur-xs">
                        <svg class="size-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-lg font-extrabold tracking-wide text-white uppercase sm:text-xl">{{ $pasien->nama_pasien }}</h2>
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                                Riwayat Kunjungan
                            </span>
                        </div>
                        <div class="mt-0.5 font-mono text-sm font-semibold tracking-widest text-[#D4F0FB]">{{ $pasien->kode_pasien }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="users" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Usia &amp; Gender</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]">{{ $pasien->usia }} Tahun &middot; {{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>
                </div>

                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="heart" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Riwayat Penyakit</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]" title="{{ ($medis?->riwayat_penyakit && $medis->riwayat_penyakit !== '-') ? $medis->riwayat_penyakit : 'Tidak ada' }}">
                            {{ ($medis?->riwayat_penyakit && $medis->riwayat_penyakit !== '-') ? $medis->riwayat_penyakit : 'Tidak ada' }}
                        </div>
                    </div>
                </div>

                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="warning" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Alergi Pasien</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]" title="{{ $medis?->alergi ?: 'Tidak ada' }}">
                            {{ $medis?->alergi ?: 'Tidak ada' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                    <x-icon name="clipboard" class="size-5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0A2240]">Daftar Riwayat Kunjungan Pemeriksaan</h3>
                    <p class="text-xs font-medium text-[#4B6884]">Catatan anamnesis, pemeriksaan objektif, diagnosa, odontogram, dan tindakan pasien</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#9BCBEF] bg-white px-3 py-1 text-xs font-bold text-[#0A5AA8] shadow-2xs">
                <x-icon name="clipboard" class="size-3.5 text-[#1274D8]" />
                <span>Total {{ $kunjungan->total() }} Kunjungan</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table-x">
                <thead>
                    <tr>
                        <th class="w-28">Tanggal</th>
                        <th>Detail Medis &amp; Tindakan</th>
                        <th class="hidden w-36 md:table-cell">Elemen Gigi</th>
                        <th class="hidden w-40 md:table-cell">Perawat</th>
                        <th class="w-24 text-center md:w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kunjungan as $c)
                    @php
                        $nama = $pasien->nama_pasien;
                        $gigiListStr = implode(', ', array_keys($c->permukaan_terpilih));
                    @endphp
                    <tr class="transition hover:bg-[#F2F8FD]/80">
                        <td class="whitespace-nowrap align-top">
                            <div class="font-bold text-[#0A2240] tabular-nums">{{ $c->tanggal_periksa->format('d/m/Y') }}</div>
                            <div class="mt-1 max-w-28 truncate text-[11px] font-medium text-[#4B6884] md:hidden" title="{{ $c->dokter->nama_lengkap }}">
                                {{ $c->dokter->nama_lengkap }}
                            </div>
                        </td>
                        <td class="max-w-md md:max-w-2xl">
                            <div class="space-y-1 text-xs md:space-y-1.5">
                                <div class="grid grid-cols-[5.5rem_1fr] items-baseline gap-1.5 md:grid-cols-[7.5rem_1fr] xl:grid-cols-[9.5rem_1fr] xl:gap-2">
                                    <span class="font-extrabold uppercase tracking-wider text-[#4B6884]">Anamnesa</span>
                                    <span class="line-clamp-1 font-medium text-[#0A2240]" title="{{ $c->anamnesis }}">: {{ $c->anamnesis }}</span>
                                </div>
                                <div class="grid grid-cols-[5.5rem_1fr] items-baseline gap-1.5 md:grid-cols-[7.5rem_1fr] xl:grid-cols-[9.5rem_1fr] xl:gap-2">
                                    <span class="font-extrabold uppercase tracking-wider text-[#4B6884]">Objektif</span>
                                    <span class="line-clamp-1 font-medium text-[#0A2240]" title="{{ $c->pemeriksaan_objektif }}">: {{ $c->pemeriksaan_objektif }}</span>
                                </div>
                                <div class="grid grid-cols-[5.5rem_1fr] items-baseline gap-1.5 md:grid-cols-[7.5rem_1fr] xl:grid-cols-[9.5rem_1fr] xl:gap-2">
                                    <span class="font-extrabold uppercase tracking-wider text-[#4B6884]">Diagnosa</span>
                                    <span class="line-clamp-1 font-bold text-[#0A5AA8]" title="{{ $c->diagnosa }}">: {{ $c->diagnosa }}</span>
                                </div>
                                <div class="grid grid-cols-[5.5rem_1fr] items-baseline gap-1.5 md:grid-cols-[7.5rem_1fr] xl:grid-cols-[9.5rem_1fr] xl:gap-2">
                                    <span class="font-extrabold uppercase tracking-wider text-[#4B6884]">Tindakan</span>
                                    <div class="min-w-0">
                                        <ul class="list-inside list-disc space-y-0.5 text-xs text-[#4B6884]">
                                            @foreach ($c->detailTindakan as $d)
                                                <li class="truncate" title="{{ $d->nama_tindakan }}{{ $d->deskripsi ? ' — '.$d->deskripsi : '' }}">
                                                    <span class="font-bold text-[#0A2240]">{{ $d->nama_tindakan }}</span>
                                                    @if ($d->deskripsi)
                                                        <span class="hidden md:inline">— {{ $d->deskripsi }}</span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                @if ($gigiListStr !== '')
                                    <div class="pt-0.5 text-[11px] font-semibold text-[#0A5AA8] md:hidden">
                                        Elemen Gigi: <span class="font-mono font-extrabold">{{ $gigiListStr }}</span>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="hidden md:table-cell">@include('kunjungan.gigi-mini', ['permukaan' => $c->permukaan_terpilih])</td>
                        <td class="hidden whitespace-nowrap font-semibold text-[#0A2240] md:table-cell">{{ $c->dokter->nama_lengkap }}</td>
                        <td class="text-center whitespace-nowrap">
                            <a href="{{ route('dokter.kunjungan.show', $c) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl border border-[#C4DFF5] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8] md:px-3"
                               title="Lihat detail"
                               aria-label="Lihat detail kunjungan {{ $nama }}">
                                <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                                <span>Lihat</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                                <x-icon name="clipboard" class="size-6" />
                            </div>
                            <div class="mt-3 text-sm font-bold text-[#0A2240]">Belum ada riwayat kunjungan untuk pasien ini</div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($kunjungan->total() > 0)
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-5 py-3.5">
                <div class="text-xs font-medium text-[#4B6884]">
                    Menampilkan <strong class="font-extrabold text-[#0A2240]">{{ $kunjungan->firstItem() }}&ndash;{{ $kunjungan->lastItem() }}</strong>
                    dari <strong class="font-extrabold text-[#0A2240]">{{ $kunjungan->total() }}</strong> kunjungan
                </div>

                @if ($kunjungan->hasPages())
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($kunjungan->onFirstPage())
                            <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#96B0C7]">
                                &laquo; Sebelumnya
                            </span>
                        @else
                            <a href="{{ $kunjungan->previousPageUrl() }}"
                               class="inline-flex items-center gap-1 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-xs font-bold text-[#0A5AA8] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC]">
                                &laquo; Sebelumnya
                            </a>
                        @endif

                        @foreach ($kunjungan->getUrlRange(max(1, $kunjungan->currentPage() - 2), min($kunjungan->lastPage(), $kunjungan->currentPage() + 2)) as $page => $url)
                            @if ($page === $kunjungan->currentPage())
                                <span class="inline-flex size-8 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-xs font-extrabold text-white shadow-2xs ring-1 ring-[#9BCBEF]/60">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex size-8 items-center justify-center rounded-xl border border-[#C4DFF5] bg-white text-xs font-bold text-[#0D3562] transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8]">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($kunjungan->hasMorePages())
                            <a href="{{ $kunjungan->nextPageUrl() }}"
                               class="inline-flex items-center gap-1 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-xs font-bold text-[#0A5AA8] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC]">
                                Berikutnya &raquo;
                            </a>
                        @else
                            <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#96B0C7]">
                                Berikutnya &raquo;
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
@else
    @php $hasFilter = $q !== '' || $milikSaya; @endphp

    <div class="card mb-4 p-4">
        <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <x-icon name="search" class="size-4 text-brand" />
                <span class="text-xs font-extrabold uppercase tracking-wider text-brand">Filter &amp; Pencarian Kunjungan Pasien</span>
            </div>
        </div>
        <form method="GET" action="{{ route('dokter.kunjungan.index') }}" class="grid grid-cols-1 items-center gap-2.5 sm:grid-cols-12">
            <div class="relative min-w-0 sm:col-span-7 lg:col-span-6">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-muted">
                    <x-icon name="search" class="size-4" />
                </span>
                <input id="q" name="q" value="{{ $q }}" placeholder="Cari nama pasien, ID (CD-2026-001), no. HP, diagnosa, atau tindakan..." class="input pl-10">
            </div>
            <div class="sm:col-span-5 lg:col-span-3">
                <select name="saya" class="input font-medium" aria-label="Filter perawat" onchange="this.form.submit()">
                    <option value="">Semua Perawat Klinik</option>
                    <option value="1" @selected($milikSaya)>Hanya Pasien Saya</option>
                </select>
            </div>
            <div class="flex items-center gap-2 sm:col-span-12 lg:col-span-3 lg:justify-end">
                <button class="btn btn-primary flex-1 sm:flex-none">
                    <x-icon name="search" class="size-4" />
                    <span>Cari</span>
                </button>
                @if ($hasFilter)
                    <a href="{{ route('dokter.kunjungan.index') }}" class="btn">Reset</a>
                @else
                    <button type="button" disabled class="btn cursor-not-allowed opacity-45">Reset</button>
                @endif
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                    <x-icon name="clipboard" class="size-5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0A2240]">Daftar Kunjungan Pemeriksaan Pasien</h3>
                    <p class="text-xs font-medium text-[#4B6884]">Rekapitulasi pasien yang telah memiliki catatan pemeriksaan medis dan odontogram</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#9BCBEF] bg-white px-3 py-1 text-xs font-bold text-[#0A5AA8] shadow-2xs">
                <x-icon name="users" class="size-3.5 text-[#1274D8]" />
                <span>Total {{ $kunjungan->total() }} Pasien</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="table-x">
                <thead>
                    <tr>
                        <th class="hidden md:table-cell">ID Pasien</th>
                        <th>Nama Pasien</th>
                        <th>Kunjungan Terakhir</th>
                        <th>Jumlah Kunjungan</th>
                        <th class="w-24 text-center md:w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kunjungan as $c)
                    @php
                        $p = $c->rekamMedis->pasien;
                        $jmlKunjungan = (int) ($c->rekamMedis->catatan_kunjungan_count ?? 1);
                        $inisial = collect(explode(' ', $p->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                    @endphp
                    <tr class="transition hover:bg-[#F2F8FD]/80">
                        <td class="hidden whitespace-nowrap md:table-cell">
                            <span class="inline-flex whitespace-nowrap items-center rounded-lg border border-[#9BCBEF] bg-[#E6F2FC] px-2.5 py-1 font-mono text-xs font-bold text-[#0A5AA8]">
                                {{ $p->kode_pasien }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center gap-2.5 md:gap-3">
                                <div class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E6F2FC] to-[#CEE6F9] text-xs font-extrabold text-[#0A5AA8] ring-1 ring-[#9BCBEF] md:size-9">
                                    {{ $inisial }}
                                </div>
                                <div class="min-w-0">
                                    <div class="truncate font-bold text-[#0A2240]">{{ $p->nama_pasien }}</div>
                                    <div class="mt-0.5 font-mono text-[11px] font-bold text-[#0A5AA8] md:hidden">{{ $p->kode_pasien }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap font-semibold text-[#0A2240] tabular-nums">{{ $c->tanggal_periksa->format('d/m/Y') }}</td>
                        <td class="whitespace-nowrap">
                            <span class="badge badge-info tabular-nums">{{ $jmlKunjungan }} Kunjungan</span>
                        </td>
                        <td class="text-center whitespace-nowrap">
                            <a href="{{ route('dokter.kunjungan.index', ['pasien' => $p->id_pasien]) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl border border-[#C4DFF5] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8] md:px-3.5">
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
                            <div class="mt-3 text-sm font-bold text-[#0A2240]">Data kunjungan pasien tidak ditemukan</div>
                            <p class="mt-0.5 text-xs text-[#4B6884]">Belum ada data kunjungan pasien yang sesuai dengan pencarian atau filter perawat.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($kunjungan->total() > 0)
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-5 py-3.5">
                <div class="text-xs font-medium text-[#4B6884]">
                    Menampilkan <strong class="font-extrabold text-[#0A2240]">{{ $kunjungan->firstItem() }}&ndash;{{ $kunjungan->lastItem() }}</strong>
                    dari <strong class="font-extrabold text-[#0A2240]">{{ $kunjungan->total() }}</strong> pasien
                </div>

                @if ($kunjungan->hasPages())
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($kunjungan->onFirstPage())
                            <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#96B0C7]">
                                &laquo; Sebelumnya
                            </span>
                        @else
                            <a href="{{ $kunjungan->previousPageUrl() }}"
                               class="inline-flex items-center gap-1 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-xs font-bold text-[#0A5AA8] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC]">
                                &laquo; Sebelumnya
                            </a>
                        @endif

                        @foreach ($kunjungan->getUrlRange(max(1, $kunjungan->currentPage() - 2), min($kunjungan->lastPage(), $kunjungan->currentPage() + 2)) as $page => $url)
                            @if ($page === $kunjungan->currentPage())
                                <span class="inline-flex size-8 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-xs font-extrabold text-white shadow-2xs ring-1 ring-[#9BCBEF]/60">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex size-8 items-center justify-center rounded-xl border border-[#C4DFF5] bg-white text-xs font-bold text-[#0D3562] transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8]">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($kunjungan->hasMorePages())
                            <a href="{{ $kunjungan->nextPageUrl() }}"
                               class="inline-flex items-center gap-1 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-xs font-bold text-[#0A5AA8] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC]">
                                Berikutnya &raquo;
                            </a>
                        @else
                            <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#96B0C7]">
                                Berikutnya &raquo;
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
@endif
@endsection
