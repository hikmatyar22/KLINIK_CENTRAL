@extends('layouts.app')
@section('title', 'Data Pasien')
@section('subtitle', 'Daftar identitas pribadi, nomor telepon, dan alamat tempat tinggal pasien klinik')
@if ($errors->any())
    @section('skip_error_popup', '1')
@endif
@section('content')
@php
    $pasienMap = $pasien->getCollection()->mapWithKeys(fn ($p) => [
        $p->id_pasien => [
            'id' => $p->id_pasien,
            'kode' => $p->kode_pasien,
            'nama' => $p->nama_pasien,
            'tgl_lahir' => $p->tanggal_lahir->format('d/m/Y').' ('.$p->usia.' Tahun)',
            'tgl_lahir_iso' => $p->tanggal_lahir->format('Y-m-d'),
            'usia' => $p->usia.' Tahun',
            'gender_kode' => $p->jenis_kelamin,
            'gender' => $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'pekerjaan' => $p->pekerjaan ?: '-',
            'pekerjaan_raw' => $p->pekerjaan ?? '',
            'hp' => $p->no_handphone,
            'alamat' => $p->alamat,
            'update_url' => route('admin.pasien.update', $p),
            'destroy_url' => route('admin.pasien.destroy', $p),
        ],
    ]);
    $editId = old('_edit_pasien_id');
@endphp

<div class="relative z-20 mb-5 rounded-2xl border border-[#C4DFF5] bg-white p-6 shadow-xs sm:p-7">
    <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-2xl">
        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-[#1274D8] via-[#0E71D4] to-[#0A5AA8]"></div>
        <div class="absolute -top-16 -right-16 size-48 rounded-full bg-gradient-to-br from-[#7CE7F7]/25 via-[#0BA4C5]/10 to-transparent"></div>
    </div>

    <div class="relative z-10 flex flex-col gap-4 pl-1.5 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0 flex-1 max-w-2xl">
            <h2 class="text-2xl font-extrabold tracking-tight text-[#0A2240] sm:text-3xl">
                Data <span class="text-[#1274D8]">Pasien Terdaftar</span>
            </h2>
            <p class="mt-1.5 text-xs leading-relaxed font-medium text-[#4B6884] sm:text-sm">
                Kelola informasi identitas pribadi, nomor kontak, serta alamat tempat tinggal seluruh pasien yang terdaftar di Central Dental Care.
            </p>
        </div>

        <div class="relative w-fit shrink-0" data-export-dropdown>
            <button type="button"
                    data-export-toggle
                    aria-expanded="false"
                    aria-haspopup="true"
                    class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0A8FB5] px-4 py-2.5 text-xs font-extrabold text-white shadow-sm">
                <x-icon name="download" class="size-4 text-[#EFFBFE]" />
                <span>Ekspor Data</span>
                <svg data-export-chevron class="size-3.5 text-[#EFFBFE] transition-transform duration-150" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div data-export-menu
                 class="absolute right-0 top-full z-50 mt-2 hidden w-60 overflow-hidden rounded-2xl border border-[#9BCBEF] bg-white p-1.5 text-[#0A2240] shadow-xl ring-1 ring-[#072852]/5">
                <div class="mb-1 border-b border-[#D6E8F8] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#1274D8]">
                    Pilih Format Ekspor
                </div>
                <a href="{{ route('admin.pasien.export', ['format' => 'pdf']) }}"
                   class="flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 text-left transition hover:bg-[#EDF6FD]">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 11.625h4.5m-4.5 2.25h4.5m2.25-9H5.625c-.621 0-1.125.504-1.125 1.125v12c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                        </span>
                        <div>
                            <div class="text-xs font-extrabold text-[#0A2240]">Ekspor PDF</div>
                            <div class="text-[10px] font-medium text-[#4B6884]">Dokumen siap cetak</div>
                        </div>
                    </div>
                    <span class="rounded-md border border-[#9BCBEF] bg-[#E6F2FC] px-1.5 py-0.5 font-mono text-[10px] font-extrabold uppercase text-[#1274D8]">.pdf</span>
                </a>
                <a href="{{ route('admin.pasien.export', ['format' => 'word']) }}"
                   class="flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 text-left transition hover:bg-[#EDF6FD]">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487 18.55 2.8a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                        </span>
                        <div>
                            <div class="text-xs font-extrabold text-[#0A2240]">Ekspor Word</div>
                            <div class="text-[10px] font-medium text-[#4B6884]">Dokumen dapat diedit</div>
                        </div>
                    </div>
                    <span class="rounded-md border border-[#9BCBEF] bg-[#E6F2FC] px-1.5 py-0.5 font-mono text-[10px] font-extrabold uppercase text-[#1274D8]">.doc</span>
                </a>
                <a href="{{ route('admin.pasien.export', ['format' => 'excel']) }}"
                   class="flex items-center justify-between gap-2.5 rounded-xl px-3 py-2 text-left transition hover:bg-[#EDF6FD]">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5" /></svg>
                        </span>
                        <div>
                            <div class="text-xs font-extrabold text-[#0A2240]">Ekspor Excel</div>
                            <div class="text-[10px] font-medium text-[#4B6884]">Tabel spreadsheet</div>
                        </div>
                    </div>
                    <span class="rounded-md border border-[#9BCBEF] bg-[#E6F2FC] px-1.5 py-0.5 font-mono text-[10px] font-extrabold uppercase text-[#1274D8]">.xlsx</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="mb-5 rounded-2xl border border-[#C4DFF5] bg-white p-4 shadow-xs">
    <form method="GET" action="{{ route('admin.pasien.index') }}" id="form-filter-pasien" class="grid grid-cols-1 items-center gap-2.5 sm:grid-cols-12">
        <div class="relative min-w-0 sm:col-span-7 xl:col-span-5">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#1274D8]">
                <x-icon name="search" class="size-4" />
            </span>
            <input type="text" id="q-pasien" name="q" value="{{ $q }}" placeholder="Cari nama pasien, ID (CD-2026-001), No. HP, atau alamat..." class="input rounded-xl border-[#B6D4EE] bg-[#F7FBFE] pl-10 focus:bg-white">
        </div>
        <div class="sm:col-span-5 xl:col-span-2">
            <select id="gender-pasien" name="gender" class="input rounded-xl border-[#B6D4EE] bg-[#F7FBFE] font-semibold text-[#0A2240] focus:bg-white" aria-label="Filter jenis kelamin" onchange="this.form.submit()">
                <option value="">Semua Jenis Kelamin</option>
                <option value="L" @selected(($gender ?? '') === 'L')>Laki-laki</option>
                <option value="P" @selected(($gender ?? '') === 'P')>Perempuan</option>
            </select>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 sm:col-span-12 xl:col-span-5">
            <div class="flex items-center gap-2">
                <button type="submit" class="btn btn-primary rounded-xl px-4">
                    <x-icon name="search" class="size-4" />
                    <span>Cari</span>
                </button>
                <button
                    type="button"
                    id="btn-reset-pasien"
                    data-has-active-filter="{{ ($q || ($gender ?? '') !== '') ? '1' : '0' }}"
                    data-reset-url="{{ route('admin.pasien.index') }}"
                    class="btn rounded-xl px-4"
                    @disabled(! $q && ($gender ?? '') === '')
                >
                    Reset
                </button>
            </div>
            <button type="button" onclick="bukaFormPasien(null)" class="btn btn-primary ml-auto shrink-0 rounded-xl px-4 py-2 font-bold">
                <x-icon name="plus" class="size-4" />
                <span>Tambah Data Pasien</span>
            </button>
        </div>
    </form>
</div>

<div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
        <div class="flex items-center gap-3">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                <x-icon name="users" class="size-5" />
            </span>
            <div>
                <h3 class="text-sm font-extrabold text-[#0A2240]">Daftar Pasien Terdaftar</h3>
                <p class="text-xs font-medium text-[#4B6884]">Data identitas singkat pasien beserta tombol menu pengelolaan data</p>
            </div>
        </div>
        <span class="badge badge-info !bg-white shadow-2xs tabular-nums">
            Total: {{ $pasien->total() }} Pasien
        </span>
    </div>

    <div class="overflow-x-auto">
    <table class="table-x">
        <thead>
            <tr>
                <th class="hidden md:table-cell">ID Pasien</th>
                <th>Nama Pasien</th>
                <th>No. Handphone</th>
                <th>Jenis Kelamin</th>
                <th class="w-24 text-center md:w-28">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($pasien as $p)
            @php
                $inisial = collect(explode(' ', $p->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
            @endphp
            <tr>
                <td class="hidden whitespace-nowrap md:table-cell">
                    <span class="inline-flex whitespace-nowrap items-center rounded-lg border border-[#C4DFF5] bg-[#EDF6FD] px-2.5 py-1 font-mono text-xs font-bold text-[#0A5AA8]">
                        {{ $p->kode_pasien }}
                    </span>
                </td>
                <td>
                    <div class="flex items-center gap-2.5 md:gap-3">
                        <div class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF] md:size-9">
                            {{ $inisial }}
                        </div>
                        <div class="min-w-0">
                            <div class="truncate font-extrabold text-[#0A2240]">{{ $p->nama_pasien }}</div>
                            <div class="mt-0.5 font-mono text-[11px] font-bold text-[#0A5AA8] md:hidden">{{ $p->kode_pasien }}</div>
                        </div>
                    </div>
                </td>
                <td class="whitespace-nowrap font-semibold text-[#0A2240] tabular-nums">{{ $p->no_handphone }}</td>
                <td class="whitespace-nowrap">
                    <span class="inline-flex items-center rounded-lg border border-[#CCE2F6] bg-[#F2F8FD] px-2.5 py-0.5 text-xs font-semibold text-[#315273]">
                        {{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                </td>
                <td class="text-center whitespace-nowrap">
                    <button type="button"
                            data-aksi-btn="{{ $p->id_pasien }}"
                            onclick="toggleMenuAksi(event, {{ $p->id_pasien }})"
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-[#B6D4EE] bg-white px-3 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8]"
                            aria-label="Menu aksi {{ $p->nama_pasien }}">
                        <span>Menu</span>
                        <svg class="size-3 text-[#1274D8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.25" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-12 text-center">
                    <div class="mx-auto flex max-w-xs flex-col items-center">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="users" class="size-5" />
                        </span>
                        <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Data Pasien Tidak Ditemukan</div>
                        <p class="mt-1 text-xs text-[#4B6884]">Tidak ada pasien yang cocok dengan kata kunci pencarian Anda.</p>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
    </div>

    @if ($pasien->total() > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#EDF6FD]/60 px-5 py-3.5">
            <div class="text-xs font-medium text-[#4B6884]">
                Menampilkan <span class="font-extrabold text-[#0A2240] tabular-nums">{{ $pasien->firstItem() }}–{{ $pasien->lastItem() }}</span>
                dari <span class="font-extrabold text-[#0A2240] tabular-nums">{{ $pasien->total() }}</span> pasien
            </div>

            @if ($pasien->hasPages())
                <nav class="flex flex-wrap items-center gap-1.5" aria-label="Navigasi halaman daftar pasien">
                    @if ($pasien->onFirstPage())
                        <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#7C98B3] opacity-60">
                            <x-icon name="arrow-left" class="size-3.5" />
                            <span>Sebelumnya</span>
                        </span>
                    @else
                        <a href="{{ $pasien->previousPageUrl() }}"
                           class="inline-flex items-center gap-1 rounded-xl border border-[#B6D4EE] bg-white px-3 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8]">
                            <x-icon name="arrow-left" class="size-3.5" />
                            <span>Sebelumnya</span>
                        </a>
                    @endif

                    @foreach (range(1, $pasien->lastPage()) as $page)
                        @if ($page === $pasien->currentPage())
                            <span aria-current="page"
                                  class="inline-flex size-8 items-center justify-center rounded-xl bg-gradient-to-r from-[#1274D8] via-[#0E71D4] to-[#0B87B8] text-xs font-extrabold text-white shadow-xs tabular-nums">
                                {{ $page }}
                            </span>
                        @elseif ($page === 1 || $page === $pasien->lastPage() || abs($page - $pasien->currentPage()) <= 1)
                            <a href="{{ $pasien->url($page) }}"
                               class="inline-flex size-8 items-center justify-center rounded-xl border border-[#B6D4EE] bg-white text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8] tabular-nums">
                                {{ $page }}
                            </a>
                        @elseif ($page === 2 || $page === $pasien->lastPage() - 1)
                            <span class="px-1 text-xs font-bold text-[#7C98B3]">&hellip;</span>
                        @endif
                    @endforeach

                    @if ($pasien->hasMorePages())
                        <a href="{{ $pasien->nextPageUrl() }}"
                           class="inline-flex items-center gap-1 rounded-xl border border-[#B6D4EE] bg-white px-3 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8]">
                            <span>Berikutnya</span>
                            <x-icon name="arrow-right" class="size-3.5" />
                        </a>
                    @else
                        <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#7C98B3] opacity-60">
                            <span>Berikutnya</span>
                            <x-icon name="arrow-right" class="size-3.5" />
                        </span>
                    @endif
                </nav>
            @endif
        </div>
    @endif
</div>

<div id="menu-aksi-popover"
     class="fixed z-40 hidden w-36 overflow-hidden rounded-xl border border-[#9BCBEF] bg-white/95 p-1 shadow-xl shadow-[#0B4A8B]/10 ring-1 ring-[#1274D8]/10 backdrop-blur-xs">
    <button type="button" id="aksi-lihat"
            class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-left text-xs font-bold text-[#0A2240] transition hover:bg-[#EDF6FD] hover:text-[#1274D8]">
        <svg class="size-3.5 shrink-0 text-[#1274D8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
        </svg>
        <span>Lihat Data</span>
    </button>

    <button type="button" id="aksi-edit"
            class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-left text-xs font-bold text-[#0A2240] transition hover:bg-[#EDF6FD] hover:text-[#1274D8]">
        <svg class="size-3.5 shrink-0 text-[#1274D8]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
        </svg>
        <span>Edit Data</span>
    </button>

    <div class="my-0.5 border-t border-[#D6E8F8]"></div>

    <button type="button" id="aksi-hapus"
            class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-1.5 text-left text-xs font-bold text-danger transition hover:bg-red-50/80">
        <svg class="size-3.5 shrink-0 text-danger" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
        </svg>
        <span>Hapus Data</span>
    </button>
</div>

<dialog id="dlg-detail-pasien" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-3xl overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 text-[#0A2240] shadow-2xl focus:outline-none backdrop:bg-slate-900/50 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <div class="relative bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-5 text-white sm:px-7 sm:py-6">
        <button type="button" onclick="document.getElementById('dlg-detail-pasien').close()"
                class="absolute top-5 right-5 inline-flex size-9 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/25 focus:outline-none"
                aria-label="Tutup detail">
            <x-icon name="x" class="size-4.5 stroke-[2.2]" />
        </button>

        <div class="flex items-center gap-4 pr-10">
            <div class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/30 backdrop-blur-xs">
                <svg class="size-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 id="dp-nama-top" class="text-xl font-extrabold tracking-wide text-white uppercase sm:text-2xl">-</h2>
                    <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                        Pasien Terdaftar
                    </span>
                </div>
                <div id="dp-kode-top" class="mt-1 font-mono text-sm font-semibold tracking-widest text-[#D4F0FB]">-</div>
            </div>
        </div>
    </div>

    <div class="grid max-h-[68dvh] gap-6 overflow-y-auto p-5 sm:grid-cols-2 sm:gap-8 sm:p-7">
        <div>
            <h3 class="border-b border-[#C4DFF5] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Identitas Pribadi</h3>
            <div class="mt-4 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] font-mono text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">#</span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">ID Pasien</div>
                        <div id="dp-kode" class="mt-0.5 text-sm font-extrabold text-[#0A2240] tabular-nums">-</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="users" class="size-4" />
                    </span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">Nama Lengkap</div>
                        <div id="dp-nama" class="mt-0.5 text-sm font-extrabold text-[#0A2240]">-</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="calendar" class="size-4" />
                    </span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">Tanggal Lahir</div>
                        <div id="dp-lahir" class="mt-0.5 text-sm font-extrabold text-[#0A2240] tabular-nums">-</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="user" class="size-4" />
                    </span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">Jenis Kelamin</div>
                        <div id="dp-gender" class="mt-0.5 text-sm font-extrabold text-[#0A2240]">-</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="clipboard" class="size-4" />
                    </span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">Pekerjaan</div>
                        <div id="dp-pekerjaan" class="mt-0.5 text-sm font-extrabold text-[#0A2240]">-</div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <h3 class="border-b border-[#C4DFF5] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Informasi Kontak &amp; Domisili</h3>
            <div class="mt-4 space-y-5">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">No. Handphone</div>
                        <div id="dp-hp" class="mt-0.5 text-sm font-extrabold text-[#0A2240] tabular-nums">-</div>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#4B6884]">Alamat Lengkap</div>
                        <div id="dp-alamat" class="mt-0.5 text-sm leading-relaxed font-extrabold text-[#0A2240]">-</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end border-t border-[#C4DFF5] bg-[#EDF6FD] px-7 py-4">
        <button type="button" onclick="document.getElementById('dlg-detail-pasien').close()"
                class="cursor-pointer rounded-xl border border-[#B6D4EE] bg-white px-6 py-2.5 text-xs font-extrabold uppercase tracking-wider text-[#0A2240] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8]">
            Tutup Detail
        </button>
    </div>
</dialog>

<dialog id="dlg-form-pasien" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-3xl overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 text-[#0A2240] shadow-2xl focus:outline-none backdrop:bg-slate-900/50 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <form id="form-pasien" method="POST" action="{{ route('admin.pasien.store') }}" data-inline-errors novalidate>
        @csrf
        <span id="fp-method-spoof"></span>
        <input type="hidden" name="_edit_pasien_id" id="fp-edit-id" value="{{ $editId }}">

        <div class="relative bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-5 text-white sm:px-7 sm:py-6">
            <button type="button" onclick="document.getElementById('dlg-form-pasien').close()"
                    class="absolute top-5 right-5 inline-flex size-9 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/25 focus:outline-none"
                    aria-label="Tutup form">
                <x-icon name="x" class="size-4.5 stroke-[2.2]" />
            </button>

            <div class="flex items-center gap-4 pr-10">
                <div class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/30 backdrop-blur-xs">
                    <svg class="size-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 id="fp-judul-top" class="text-xl font-extrabold tracking-wide text-white uppercase sm:text-2xl">Pendaftaran Pasien Baru</h2>
                        <span id="fp-badge-top" class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                            Formulir Pasien
                        </span>
                    </div>
                    <div id="fp-kode-top" class="mt-1 font-mono text-sm font-semibold tracking-widest text-[#D4F0FB]">{{ $nextKode }}</div>
                </div>
            </div>
        </div>

        <div class="grid max-h-[66dvh] gap-6 overflow-y-auto p-5 sm:grid-cols-2 sm:gap-8 sm:p-7">
            <div>
                <h3 class="border-b border-[#C4DFF5] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Identitas Pribadi</h3>
                <div class="mt-4 space-y-3.5">
                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] font-mono text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">#</span>
                        <div class="flex-1">
                            <label class="label !text-[11px] uppercase tracking-wider" for="fp-kode">ID Pasien</label>
                            <input id="fp-kode" class="input bg-surface-subtle font-mono font-bold text-muted" value="{{ $nextKode }}" readonly>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="users" class="size-4" />
                        </span>
                        <div class="flex-1">
                            <label class="label !text-[11px] uppercase tracking-wider" for="fp-nama">Nama Lengkap</label>
                            <input id="fp-nama" name="nama_pasien" class="input font-semibold @error('nama_pasien') !border-red-500 !bg-red-50/30 @enderror" placeholder="Masukkan nama lengkap pasien" value="{{ old('nama_pasien') }}" required>
                            <p id="err-fp-nama" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('nama_pasien') ? '' : 'hidden' }}" role="alert">
                                <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                <span id="err-fp-nama-text">{{ $errors->first('nama_pasien') }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="calendar" class="size-4" />
                        </span>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <label class="label !text-[11px] uppercase tracking-wider" for="fp-lahir">Tanggal Lahir</label>
                                <span id="fp-usia-label" class="text-[11px] font-extrabold text-[#1274D8]"></span>
                            </div>
                            <input id="fp-lahir" type="date" name="tanggal_lahir" max="{{ today()->subDay()->toDateString() }}" class="input font-semibold @error('tanggal_lahir') !border-red-500 !bg-red-50/30 @enderror" value="{{ old('tanggal_lahir') }}" required>
                            <p id="err-fp-lahir" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('tanggal_lahir') ? '' : 'hidden' }}" role="alert">
                                <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                <span id="err-fp-lahir-text">{{ $errors->first('tanggal_lahir') }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="user" class="size-4" />
                        </span>
                        <div class="flex-1">
                            <label class="label !text-[11px] uppercase tracking-wider" for="fp-gender">Jenis Kelamin</label>
                            <select id="fp-gender" name="jenis_kelamin" class="input font-semibold @error('jenis_kelamin') !border-red-500 !bg-red-50/30 @enderror" required>
                                <option value="">- Pilih jenis kelamin -</option>
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                            <p id="err-fp-gender" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('jenis_kelamin') ? '' : 'hidden' }}" role="alert">
                                <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                <span id="err-fp-gender-text">{{ $errors->first('jenis_kelamin') }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="clipboard" class="size-4" />
                        </span>
                        <div class="flex-1">
                            <label class="label !text-[11px] uppercase tracking-wider" for="fp-pekerjaan">Pekerjaan</label>
                            <input id="fp-pekerjaan" name="pekerjaan" class="input font-semibold @error('pekerjaan') !border-red-500 !bg-red-50/30 @enderror" placeholder="Opsional (mis. Karyawan Swasta)" value="{{ old('pekerjaan') }}">
                            <p id="err-fp-pekerjaan" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('pekerjaan') ? '' : 'hidden' }}" role="alert">
                                <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                <span id="err-fp-pekerjaan-text">{{ $errors->first('pekerjaan') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="border-b border-[#C4DFF5] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Informasi Kontak &amp; Domisili</h3>
                <div class="mt-4 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                        </span>
                        <div class="flex-1">
                            <label class="label !text-[11px] uppercase tracking-wider" for="fp-hp">No. Handphone</label>
                            <input id="fp-hp" name="no_handphone" inputmode="tel" class="input font-semibold tabular-nums @error('no_handphone') !border-red-500 !bg-red-50/30 @enderror" placeholder="Contoh: 081234567890" value="{{ old('no_handphone') }}" required>
                            <p id="err-fp-hp" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('no_handphone') ? '' : 'hidden' }}" role="alert">
                                <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                <span id="err-fp-hp-text">{{ $errors->first('no_handphone') }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                        </span>
                        <div class="flex-1">
                            <label class="label !text-[11px] uppercase tracking-wider" for="fp-alamat">Alamat Lengkap</label>
                            <textarea id="fp-alamat" name="alamat" rows="5" class="input font-semibold @error('alamat') !border-red-500 !bg-red-50/30 @enderror" placeholder="Tuliskan alamat tempat tinggal lengkap pasien..." required>{{ old('alamat') }}</textarea>
                            <p id="err-fp-alamat" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('alamat') ? '' : 'hidden' }}" role="alert">
                                <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                <span id="err-fp-alamat-text">{{ $errors->first('alamat') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 border-t border-[#C4DFF5] bg-[#EDF6FD] px-7 py-4">
            <button type="button" onclick="document.getElementById('dlg-form-pasien').close()"
                    class="cursor-pointer rounded-xl border border-[#B6D4EE] bg-white px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-[#0A2240] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC]">
                Batal
            </button>
            <button id="fp-submit" class="btn btn-primary rounded-xl px-6 py-2.5 text-xs font-extrabold uppercase tracking-wider">
                Simpan Data Pasien
            </button>
        </div>
    </form>
</dialog>

<dialog id="dlg-hapus-pasien" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-md overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 shadow-2xl backdrop:bg-[#0A2240]/55 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <form id="form-hapus-pasien" method="POST">
        @csrf @method('DELETE')
        <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-6 py-4 text-white">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#DC2626] shadow-xs ring-2 ring-white/40">
                    <x-icon name="warning" class="size-6 stroke-[2.2]" />
                </span>
                <div class="min-w-0">
                    <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                        Konfirmasi Penghapusan
                    </span>
                    <h2 class="mt-1 text-base font-extrabold tracking-wide text-white">Hapus Data Pasien Ini?</h2>
                </div>
            </div>
            <button type="button" onclick="this.closest('dialog').close()" class="flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-white/15 text-white transition hover:bg-white/25 focus:outline-none" aria-label="Tutup">
                <x-icon name="x" class="size-4.5 stroke-[2.2]" />
            </button>
        </div>
        <div class="px-6 py-5">
            <p class="mb-3 text-xs leading-relaxed font-medium text-[#4B6884]">Anda akan menghapus data pasien berikut dari daftar klinik:</p>
            <div class="rounded-xl border border-[#C4DFF5] bg-[#F2F8FD] px-4 py-3.5 text-center text-xs leading-relaxed">
                <div id="hapus-pasien-nama" class="text-sm font-extrabold text-[#0A2240]">-</div>
                <div class="mt-1 font-medium text-[#4B6884]">Pasien yang sudah memiliki riwayat pemeriksaan medis atau jadwal aktif otomatis dilindungi oleh sistem.</div>
            </div>
        </div>
        <div class="flex justify-end gap-2 border-t border-[#D6E8F8] bg-[#F2F8FD]/70 px-6 py-4">
            <button type="button" class="btn flex-1 rounded-xl" onclick="this.closest('dialog').close()">Batal</button>
            <button class="btn btn-danger flex-1 rounded-xl font-bold">Ya, Hapus Pasien</button>
        </div>
    </form>
</dialog>

<script>
const pasienData = @json($pasienMap);
const storePasienUrl = @json(route('admin.pasien.store'));
const nextKodePasien = @json($nextKode);
const dlgDetail = document.getElementById('dlg-detail-pasien');
const dlgFormPasien = document.getElementById('dlg-form-pasien');
const dlgHapusPasien = document.getElementById('dlg-hapus-pasien');
const formPasien = document.getElementById('form-pasien');
const popover = document.getElementById('menu-aksi-popover');
let activePasienId = null;

(() => {
    const qInput = document.getElementById('q-pasien');
    const genderSel = document.getElementById('gender-pasien');
    const btnReset = document.getElementById('btn-reset-pasien');
    if (!qInput || !btnReset) return;

    const hasActiveServerFilter = btnReset.dataset.hasActiveFilter === '1';
    const syncResetState = () => {
        const hasTyped = qInput.value.trim() !== '' || (genderSel && genderSel.value !== '');
        btnReset.disabled = !hasActiveServerFilter && !hasTyped;
    };

    qInput.addEventListener('input', syncResetState);
    if (genderSel) genderSel.addEventListener('change', syncResetState);
    btnReset.addEventListener('click', () => {
        if (hasActiveServerFilter) {
            window.location.href = btnReset.dataset.resetUrl;
        } else {
            qInput.value = '';
            if (genderSel) genderSel.value = '';
            syncResetState();
            qInput.focus();
        }
    });
    syncResetState();
})();

[dlgDetail, dlgFormPasien, dlgHapusPasien].forEach(d => {
    if (d) d.addEventListener('click', e => { if (e.target === d) d.close(); });
});

const fpFields = [
    { id: 'fp-nama', errBox: 'err-fp-nama', errText: 'err-fp-nama-text', key: 'nama_pasien' },
    { id: 'fp-lahir', errBox: 'err-fp-lahir', errText: 'err-fp-lahir-text', key: 'tanggal_lahir' },
    { id: 'fp-gender', errBox: 'err-fp-gender', errText: 'err-fp-gender-text', key: 'jenis_kelamin' },
    { id: 'fp-pekerjaan', errBox: 'err-fp-pekerjaan', errText: 'err-fp-pekerjaan-text', key: 'pekerjaan' },
    { id: 'fp-hp', errBox: 'err-fp-hp', errText: 'err-fp-hp-text', key: 'no_handphone' },
    { id: 'fp-alamat', errBox: 'err-fp-alamat', errText: 'err-fp-alamat-text', key: 'alamat' },
];

function setFpError(fieldCfg, message) {
    const el = document.getElementById(fieldCfg.id);
    const box = document.getElementById(fieldCfg.errBox);
    const txt = document.getElementById(fieldCfg.errText);
    if (!el || !box || !txt) return;
    if (message) {
        txt.textContent = message;
        box.classList.remove('hidden');
        el.classList.add('!border-red-500', '!bg-red-50/30');
    } else {
        txt.textContent = '';
        box.classList.add('hidden');
        el.classList.remove('!border-red-500', '!bg-red-50/30');
    }
}

function clearAllFpErrors() {
    fpFields.forEach(cfg => setFpError(cfg, ''));
}

function tutupMenuAksi() {
    if (popover) popover.classList.add('hidden');
    activePasienId = null;
}

function toggleMenuAksi(e, id) {
    e.stopPropagation();
    if (!popover) return;
    if (activePasienId === id && !popover.classList.contains('hidden')) {
        tutupMenuAksi();
        return;
    }
    activePasienId = id;
    const btn = e.currentTarget;
    const rect = btn.getBoundingClientRect();
    popover.classList.remove('hidden');

    const popWidth = 144;
    const popHeight = popover.offsetHeight || 110;
    let left = rect.right - popWidth;
    let top = rect.bottom + 6;
    if (top + popHeight > window.innerHeight - 12) {
        top = rect.top - popHeight - 6;
    }
    popover.style.left = Math.max(12, left) + 'px';
    popover.style.top = Math.max(12, top) + 'px';

    document.getElementById('aksi-lihat').onclick = () => { tutupMenuAksi(); bukaDetailPasien(id); };
    document.getElementById('aksi-edit').onclick = () => { tutupMenuAksi(); bukaFormPasien(id); };
    document.getElementById('aksi-hapus').onclick = () => { tutupMenuAksi(); bukaHapusPasien(id); };
}

document.addEventListener('click', e => {
    if (popover && !popover.classList.contains('hidden') && !popover.contains(e.target)) {
        tutupMenuAksi();
    }
});
window.addEventListener('scroll', tutupMenuAksi, true);

function bukaDetailPasien(id) {
    const p = pasienData[id];
    if (!p || !dlgDetail) return;

    document.getElementById('dp-nama-top').textContent = p.nama;
    document.getElementById('dp-kode-top').textContent = p.kode;
    document.getElementById('dp-kode').textContent = p.kode;
    document.getElementById('dp-nama').textContent = p.nama;
    document.getElementById('dp-lahir').textContent = p.tgl_lahir;
    document.getElementById('dp-gender').textContent = p.gender;
    document.getElementById('dp-pekerjaan').textContent = p.pekerjaan;
    document.getElementById('dp-hp').textContent = p.hp;
    document.getElementById('dp-alamat').textContent = p.alamat;

    dlgDetail.showModal();
}

const fpLahir = document.getElementById('fp-lahir');
const fpUsiaLabel = document.getElementById('fp-usia-label');
function hitungUsiaForm() {
    if (!fpLahir || !fpLahir.value) {
        if (fpUsiaLabel) fpUsiaLabel.textContent = '';
        return;
    }
    const l = new Date(fpLahir.value), n = new Date();
    let u = n.getFullYear() - l.getFullYear();
    if (n < new Date(n.getFullYear(), l.getMonth(), l.getDate())) u--;
    if (fpUsiaLabel) fpUsiaLabel.textContent = u >= 0 ? `(${u} Tahun)` : '';
}
if (fpLahir) fpLahir.addEventListener('input', hitungUsiaForm);

let currentEditInitial = null;
const fpSubmitBtn = document.getElementById('fp-submit');

function syncFpSubmitState() {
    if (!fpSubmitBtn) return;
    if (!currentEditInitial) {
        fpSubmitBtn.disabled = false;
        return;
    }
    const nowVals = {
        nama: document.getElementById('fp-nama').value.trim(),
        lahir: document.getElementById('fp-lahir').value,
        gender: document.getElementById('fp-gender').value,
        pekerjaan: document.getElementById('fp-pekerjaan').value.trim(),
        hp: document.getElementById('fp-hp').value.trim(),
        alamat: document.getElementById('fp-alamat').value.trim(),
    };
    const adaPerubahan = nowVals.nama !== currentEditInitial.nama
        || nowVals.lahir !== currentEditInitial.lahir
        || nowVals.gender !== currentEditInitial.gender
        || nowVals.pekerjaan !== currentEditInitial.pekerjaan
        || nowVals.hp !== currentEditInitial.hp
        || nowVals.alamat !== currentEditInitial.alamat;

    fpSubmitBtn.disabled = !adaPerubahan;
}

function setModeFormPasien(p) {
    const f = document.getElementById('form-pasien');
    currentEditInitial = p ? {
        nama: (p.nama ?? '').trim(),
        lahir: p.tgl_lahir_iso ?? '',
        gender: p.gender_kode ?? '',
        pekerjaan: (p.pekerjaan_raw ?? '').trim(),
        hp: (p.hp ?? '').trim(),
        alamat: (p.alamat ?? '').trim(),
    } : null;
    f.action = p ? p.update_url : storePasienUrl;
    document.getElementById('fp-method-spoof').innerHTML = p ? '<input type="hidden" name="_method" value="PUT">' : '';
    document.getElementById('fp-edit-id').value = p ? p.id : '';
    document.getElementById('fp-judul-top').textContent = p ? p.nama : 'Pendaftaran Pasien Baru';
    document.getElementById('fp-badge-top').textContent = p ? 'Edit Data Pasien' : 'Pasien Baru';
    document.getElementById('fp-kode-top').textContent = p ? p.kode : nextKodePasien;
    document.getElementById('fp-kode').value = p ? p.kode : nextKodePasien;
    document.getElementById('fp-submit').textContent = p ? 'Simpan Perubahan' : 'Simpan Data Pasien';
    if (f) delete f.dataset.submitting;
}

function bukaFormPasien(id) {
    const p = id ? pasienData[id] : null;
    clearAllFpErrors();
    setModeFormPasien(p);
    document.getElementById('fp-nama').value = p ? p.nama : '';
    document.getElementById('fp-lahir').value = p ? p.tgl_lahir_iso : '';
    document.getElementById('fp-gender').value = p ? p.gender_kode : '';
    document.getElementById('fp-pekerjaan').value = p ? p.pekerjaan_raw : '';
    document.getElementById('fp-hp').value = p ? p.hp : '';
    document.getElementById('fp-alamat').value = p ? p.alamat : '';
    hitungUsiaForm();
    syncFpSubmitState();
    dlgFormPasien.showModal();
    setTimeout(() => document.getElementById('fp-nama')?.focus(), 30);
}

function bukaHapusPasien(id) {
    const p = pasienData[id];
    if (!p || !dlgHapusPasien) return;
    document.getElementById('form-hapus-pasien').action = p.destroy_url;
    document.getElementById('hapus-pasien-nama').textContent = `${p.nama} (${p.kode})`;
    dlgHapusPasien.showModal();
}

if (formPasien) {
    const maxDateStr = document.getElementById('fp-lahir')?.getAttribute('max') || '';
    const hpRegex = /^(\+62|62|0)8[0-9]{8,12}$/;

    formPasien.addEventListener('submit', e => {
        let firstInvalidEl = null;
        const markErr = (cfg, msg) => {
            setFpError(cfg, msg);
            if (msg && !firstInvalidEl) {
                firstInvalidEl = document.getElementById(cfg.id);
            }
        };

        const namaVal = document.getElementById('fp-nama').value.trim();
        markErr(fpFields[0], !namaVal ? 'Silakan isi nama lengkap pasien terlebih dahulu.' : '');

        const lahirVal = document.getElementById('fp-lahir').value;
        if (!lahirVal) {
            markErr(fpFields[1], 'Silakan pilih tanggal lahir pasien terlebih dahulu.');
        } else if (maxDateStr && lahirVal > maxDateStr) {
            markErr(fpFields[1], 'Tanggal lahir harus sebelum hari ini.');
        } else {
            markErr(fpFields[1], '');
        }

        const genderVal = document.getElementById('fp-gender').value;
        markErr(fpFields[2], !genderVal ? 'Silakan pilih jenis kelamin pasien terlebih dahulu.' : '');

        const hpVal = document.getElementById('fp-hp').value.trim();
        if (!hpVal) {
            markErr(fpFields[4], 'Silakan isi nomor handphone pasien terlebih dahulu.');
        } else if (!hpRegex.test(hpVal)) {
            markErr(fpFields[4], 'Format nomor handphone belum sesuai (gunakan awalan 08 atau 628, 10–14 digit angka).');
        } else {
            markErr(fpFields[4], '');
        }

        const alamatVal = document.getElementById('fp-alamat').value.trim();
        markErr(fpFields[5], !alamatVal ? 'Silakan tuliskan alamat lengkap tempat tinggal pasien.' : '');

        if (firstInvalidEl) {
            e.preventDefault();
            delete formPasien.dataset.submitting;
            firstInvalidEl.focus();
        }
    });

    fpFields.forEach(cfg => {
        const el = document.getElementById(cfg.id);
        if (!el) return;
        const onFieldChange = () => {
            if (el.value.trim() !== '') setFpError(cfg, '');
            syncFpSubmitState();
        };
        el.addEventListener('input', onFieldChange);
        el.addEventListener('change', onFieldChange);
    });
}

@if ($errors->any())
    @if ($editId && isset($pasienMap[$editId]))
        setModeFormPasien(pasienData[{{ (int) $editId }}]);
    @else
        setModeFormPasien(null);
    @endif
    hitungUsiaForm();
    syncFpSubmitState();
    dlgFormPasien.showModal();
    setTimeout(() => {
        const firstErrCfg = fpFields.find(cfg => !document.getElementById(cfg.errBox)?.classList.contains('hidden'));
        const targetEl = firstErrCfg ? document.getElementById(firstErrCfg.id) : null;
        if (targetEl) {
            targetEl.focus();
            if (typeof targetEl.setSelectionRange === 'function' && targetEl.type === 'text') {
                const len = targetEl.value.length;
                targetEl.setSelectionRange(len, len);
            }
        }
    }, 40);
@endif
</script>
@endsection
