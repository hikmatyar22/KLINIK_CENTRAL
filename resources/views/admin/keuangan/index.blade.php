@extends('layouts.app')
@section('title', 'Data Keuangan')
@section('subtitle', 'Rekap transaksi kasir dan laporan pendapatan klinik')
@section('content')
@php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $hasFilter = $periode !== 'semua' || $dari || $sampai || $status || $metode || $q !== '';
@endphp

<div class="relative z-20 mb-4 flex flex-col gap-4 rounded-2xl border border-[#0E71D4]/25 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-4 text-white shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-6">
    <div class="flex min-w-0 flex-1 items-center gap-3.5">
        <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/30 backdrop-blur-xs">
            <x-icon name="wallet" class="size-5" />
        </span>
        <div class="min-w-0">
            <h2 class="text-base font-extrabold tracking-tight text-white sm:text-lg">
                Data <span class="text-[#E6F2FC]">Keuangan Klinik</span>
            </h2>
            <p class="mt-0.5 text-xs font-medium text-[#E6F2FC]">
                Pemantauan arus pemasukan kasir (tunai &amp; transfer) serta unduh laporan keuangan sesuai filter aktif.
            </p>
        </div>
    </div>

    <div class="relative w-fit shrink-0" data-export-dropdown>
        <button type="button"
                data-export-toggle
                aria-expanded="false"
                aria-haspopup="true"
                class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-xl bg-white px-3.5 py-2 text-xs font-extrabold text-[#0E71D4] shadow-xs ring-1 ring-white/50">
            <x-icon name="download" class="size-4 text-[#1274D8]" />
            <span>Ekspor Data</span>
            <svg data-export-chevron class="size-3.5 text-[#1274D8] transition-transform duration-150" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </button>

        <div data-export-menu
             class="absolute right-0 top-full z-50 mt-2 hidden w-60 overflow-hidden rounded-2xl border border-[#9BCBEF] bg-white p-1.5 text-[#0A2240] shadow-xl ring-1 ring-[#072852]/5">
            <div class="mb-1 border-b border-[#D6E8F8] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#1274D8]">
                Pilih Format Ekspor
            </div>
            <a href="{{ route('admin.keuangan.export', array_merge(request()->query(), ['format' => 'pdf'])) }}"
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
            <a href="{{ route('admin.keuangan.export', array_merge(request()->query(), ['format' => 'word'])) }}"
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
            <a href="{{ route('admin.keuangan.export', array_merge(request()->query(), ['format' => 'excel'])) }}"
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

<div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 xl:gap-3.5">
    <div class="card !p-3.5 xl:!p-4 border-l-4 border-l-[#1274D8] flex items-start justify-between gap-2.5 sm:col-span-2 lg:col-span-1">
        <div class="min-w-0 flex-1">
            <div class="truncate text-[10.5px] font-extrabold uppercase tracking-wider text-muted xl:text-[11px]">Total Pendapatan</div>
            <div class="mt-1 truncate text-base font-extrabold text-ink tabular-nums xl:text-lg" title="{{ $rp($pendapatan) }}">{{ $rp($pendapatan) }}</div>
            <div class="mt-0.5 truncate text-[11px] font-medium text-muted">{{ $lunasCount }} transaksi lunas</div>
        </div>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
            <x-icon name="wallet" class="size-4" />
        </span>
    </div>

    <div class="card !p-3.5 xl:!p-4 border-l-4 border-l-[#1274D8] flex items-start justify-between gap-2.5">
        <div class="min-w-0 flex-1">
            <div class="truncate text-[10.5px] font-extrabold uppercase tracking-wider text-muted xl:text-[11px]">Pendapatan Cash</div>
            <div class="mt-1 truncate text-base font-extrabold text-ink tabular-nums xl:text-lg" title="{{ $rp($pendapatanCash) }}">{{ $rp($pendapatanCash) }}</div>
            <div class="mt-0.5 truncate text-[11px] font-medium text-muted">Pembayaran tunai</div>
        </div>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
            <x-icon name="banknotes" class="size-4" />
        </span>
    </div>

    <div class="card !p-3.5 xl:!p-4 border-l-4 border-l-[#1274D8] flex items-start justify-between gap-2.5">
        <div class="min-w-0 flex-1">
            <div class="truncate text-[10.5px] font-extrabold uppercase tracking-wider text-muted xl:text-[11px]">Pendapatan Transfer</div>
            <div class="mt-1 truncate text-base font-extrabold text-ink tabular-nums xl:text-lg" title="{{ $rp($pendapatanTransfer) }}">{{ $rp($pendapatanTransfer) }}</div>
            <div class="mt-0.5 truncate text-[11px] font-medium text-muted">Non-tunai / bank</div>
        </div>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
            <x-icon name="wallet" class="size-4" />
        </span>
    </div>

    <div class="card !p-3.5 xl:!p-4 border-l-4 border-l-[#1274D8] flex items-start justify-between gap-2.5">
        <div class="min-w-0 flex-1">
            <div class="truncate text-[10.5px] font-extrabold uppercase tracking-wider text-muted xl:text-[11px]">Jumlah Transaksi</div>
            <div class="mt-1 text-base font-extrabold text-ink tabular-nums xl:text-lg">{{ $jumlah }}</div>
            <div class="mt-0.5 truncate text-[11px] font-medium text-muted">{{ $lunasCount }} lunas &middot; {{ $belumBayarCount }} belum bayar</div>
        </div>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
            <x-icon name="clipboard" class="size-4" />
        </span>
    </div>

    <div class="card !p-3.5 xl:!p-4 border-l-4 border-l-[#1274D8] flex items-start justify-between gap-2.5">
        <div class="min-w-0 flex-1">
            <div class="truncate text-[10.5px] font-extrabold uppercase tracking-wider text-muted xl:text-[11px]">Tagihan Belum Bayar</div>
            <div class="mt-1 truncate text-base font-extrabold text-[#1274D8] tabular-nums xl:text-lg" title="{{ $rp($belumBayarTotal) }}">{{ $rp($belumBayarTotal) }}</div>
            <div class="mt-0.5 truncate text-[11px] font-medium text-muted">{{ $belumBayarCount }} transaksi belum lunas</div>
        </div>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
            <x-icon name="clock" class="size-4" />
        </span>
    </div>
</div>

<form method="GET" id="form-filter" class="card mb-4 space-y-3.5 p-4">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
        <div class="flex items-center gap-2">
            <x-icon name="search" class="size-4 text-brand" />
            <span class="text-xs font-extrabold uppercase tracking-widest text-brand">Filter Periode &amp; Pencarian Transaksi</span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-6 xl:gap-3.5 sm:items-end">
        <fieldset class="sm:col-span-2 xl:col-span-2">
            <legend class="label !text-[11px] uppercase tracking-wider">Periode Laporan</legend>
            <div class="flex flex-wrap gap-x-4 gap-y-1 rounded-lg border border-line bg-surface-subtle px-3.5 py-2.5">
                @foreach (['hari_ini' => 'Hari Ini', 'bulan_ini' => 'Bulan Ini', 'semua' => 'Semua / Rentang'] as $k => $l)
                    <label class="flex cursor-pointer items-center gap-1.5 text-xs font-bold text-ink">
                        <input type="radio" name="periode" value="{{ $k }}" @checked($periode === $k)>
                        <span>{{ $l }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <div data-rentang class="transition-opacity">
            <label class="label !text-[11px] uppercase tracking-wider" for="dari">Dari Tanggal</label>
            <input type="date" name="dari" id="dari" value="{{ $dari }}" class="input font-medium disabled:cursor-not-allowed disabled:bg-surface-subtle disabled:opacity-50">
        </div>
        <div data-rentang class="transition-opacity">
            <label class="label !text-[11px] uppercase tracking-wider" for="sampai">Sampai Tanggal</label>
            <input type="date" name="sampai" id="sampai" value="{{ $sampai }}" class="input font-medium disabled:cursor-not-allowed disabled:bg-surface-subtle disabled:opacity-50">
        </div>
        <div>
            <label class="label !text-[11px] uppercase tracking-wider" for="status">Status Pembayaran</label>
            <select name="status" id="status" class="input font-medium">
                <option value="">Semua Status</option>
                <option value="lunas" @selected($status === 'lunas')>Lunas</option>
                <option value="belum_bayar" @selected($status === 'belum_bayar')>Belum Bayar</option>
            </select>
        </div>
        <div>
            <label class="label !text-[11px] uppercase tracking-wider" for="metode">Metode Pembayaran</label>
            <select name="metode" id="metode" class="input font-medium disabled:cursor-not-allowed disabled:bg-surface-subtle disabled:opacity-50" @disabled($status === 'belum_bayar')>
                <option value="">Semua Metode</option>
                <option value="cash" @selected($metode === 'cash')>Cash</option>
                <option value="transfer" @selected($metode === 'transfer')>Transfer</option>
            </select>
        </div>
    </div>

    <div class="flex flex-col gap-2.5 border-t border-line/60 pt-3.5 sm:flex-row sm:items-center">
        <div class="relative min-w-0 flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-muted">
                <x-icon name="search" class="size-4" />
            </span>
            <input name="q" id="q" value="{{ $q }}" placeholder="Cari nama pasien, ID pasien (CD-2026-001), no. HP, ID transaksi (TX-0001), atau tindakan..." class="input pl-10">
        </div>
        <div class="flex shrink-0 items-center gap-2">
            <button class="btn btn-primary flex-1 px-5 sm:flex-none">
                <x-icon name="search" class="size-4" />
                <span>Terapkan Filter</span>
            </button>
            <button
                type="button"
                id="btn-reset-keuangan"
                data-has-active-filter="{{ $hasFilter ? '1' : '0' }}"
                data-reset-url="{{ route('admin.keuangan.index') }}"
                class="btn"
                @disabled(! $hasFilter)
            >
                Reset
            </button>
        </div>
    </div>
</form>

<div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
        <div class="flex items-center gap-3">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                <x-icon name="clipboard" class="size-5" />
            </span>
            <div>
                <h3 class="text-sm font-extrabold text-[#0A2240]">Daftar Transaksi &amp; Pembayaran</h3>
                <p class="text-xs font-medium text-[#4B6884]">Rincian tagihan pemeriksaan pasien, metode pembayaran, dan status pelunasan kasir</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#9BCBEF] bg-white px-3 py-1 text-xs font-bold text-[#0A5AA8] shadow-2xs">
            <x-icon name="wallet" class="size-3.5 text-[#1274D8]" />
            <span>Total {{ $transaksi->total() }} Transaksi</span>
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="table-x">
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th class="hidden md:table-cell">Tanggal</th>
                    <th class="hidden md:table-cell">ID Pasien</th>
                    <th>Nama Pasien</th>
                    <th class="hidden md:table-cell">Tindakan</th>
                    <th>Total Tagihan</th>
                    <th class="hidden md:table-cell">Metode</th>
                    <th>Status</th>
                    <th class="w-24 text-center md:w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($transaksi as $t)
                @php
                    $p = $t->catatan->rekamMedis->pasien;
                    $adaHargaKosong = $t->status_pembayaran !== 'lunas' && $t->catatan->detailTindakan->contains(fn ($d) => $d->harga === null);
                    $inisial = collect(explode(' ', $p->nama_pasien))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'P';
                @endphp
                <tr class="transition hover:bg-[#F2F8FD]/80">
                    <td class="whitespace-nowrap">
                        <span class="inline-flex items-center rounded-lg border border-[#9BCBEF] bg-[#E6F2FC] px-2 py-0.5 font-mono text-xs font-bold text-[#0A5AA8] md:px-2.5 md:py-1">
                            {{ $t->kode }}
                        </span>
                        <div class="mt-1 text-[11px] font-semibold text-[#4B6884] tabular-nums md:hidden">
                            {{ ($t->tanggal_pembayaran ?? $t->created_at)->format('d/m/Y') }}
                        </div>
                    </td>
                    <td class="hidden whitespace-nowrap font-semibold text-[#0A2240] tabular-nums md:table-cell">{{ ($t->tanggal_pembayaran ?? $t->created_at)->format('d/m/Y') }}</td>
                    <td class="hidden whitespace-nowrap md:table-cell">
                        <span class="inline-flex whitespace-nowrap items-center rounded-lg border border-[#9BCBEF] bg-[#E6F2FC] px-2.5 py-1 font-mono text-xs font-bold text-[#0A5AA8]">
                            {{ $p->kode_pasien }}
                        </span>
                    </td>
                    <td class="min-w-0">
                        <div class="flex items-center gap-2.5 md:gap-3">
                            <div class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#E6F2FC] to-[#CEE6F9] text-xs font-extrabold text-[#0A5AA8] ring-1 ring-[#9BCBEF] md:size-9">
                                {{ $inisial }}
                            </div>
                            <div class="min-w-0">
                                <div class="truncate font-bold text-[#0A2240]">{{ $p->nama_pasien }}</div>
                                <div class="mt-0.5 truncate text-[11px] text-[#4B6884] md:hidden">
                                    <span class="font-mono font-bold text-[#0A5AA8]">{{ $p->kode_pasien }}</span>
                                    <span>&middot; {{ \Illuminate\Support\Str::limit($t->catatan->tindakan_gigi, 32) }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="hidden text-[#0D3562] md:table-cell">{{ \Illuminate\Support\Str::limit($t->catatan->tindakan_gigi, 55) }}</td>
                    <td class="whitespace-nowrap font-extrabold text-[#0A2240] tabular-nums">
                        <div>{{ $t->total_rupiah }}</div>
                        @if ($t->metode_pembayaran)
                            <div class="mt-0.5 text-[11px] font-semibold text-[#1274D8] md:hidden">{{ ucfirst($t->metode_pembayaran) }}</div>
                        @endif
                        @if ($adaHargaKosong)
                            <div class="mt-0.5 text-[10px] font-semibold text-red-700">Harga baru kosong</div>
                        @endif
                    </td>
                    <td class="hidden md:table-cell">
                        @if ($t->metode_pembayaran)
                            <span class="badge badge-info">{{ ucfirst($t->metode_pembayaran) }}</span>
                        @else
                            <span class="text-[#7C98B3]">-</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap">
                        <span class="badge {{ $t->status_pembayaran === 'lunas' ? 'badge-solid' : 'badge-info' }}">
                            {{ $t->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Bayar' }}
                        </span>
                    </td>
                    <td class="text-center whitespace-nowrap">
                        @if ($t->status_pembayaran === 'lunas')
                            <a href="{{ route('admin.kunjungan.show', $t->catatan) }}"
                               class="inline-flex items-center gap-1.5 rounded-xl border border-[#B6D4EE] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8] md:px-3">
                                <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                                <span>Detail</span>
                            </a>
                        @else
                            <a href="{{ route('admin.kunjungan.show', ['catatan' => $t->catatan, 'pembayaran' => 1]) }}"
                               class="btn btn-primary !min-h-8 rounded-xl !px-2.5 !py-1.5 text-xs font-bold md:!px-3">
                                <x-icon name="wallet" class="size-3.5" />
                                <span>{{ $adaHargaKosong ? 'Isi Harga' : 'Lunasi' }}</span>
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="py-12 text-center">
                        <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="wallet" class="size-6" />
                        </div>
                        <div class="mt-3 text-sm font-bold text-[#0A2240]">Data transaksi tidak ditemukan</div>
                        <p class="mt-0.5 text-xs text-[#4B6884]">Belum ada data transaksi yang sesuai dengan periode atau kata kunci pencarian.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($transaksi->total() > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-5 py-3.5">
            <div class="text-xs font-medium text-[#4B6884]">
                Menampilkan <strong class="font-extrabold text-[#0A2240]">{{ $transaksi->firstItem() }}&ndash;{{ $transaksi->lastItem() }}</strong>
                dari <strong class="font-extrabold text-[#0A2240]">{{ $transaksi->total() }}</strong> transaksi
            </div>

            @if ($transaksi->hasPages())
                <div class="flex flex-wrap items-center gap-1.5">
                    @if ($transaksi->onFirstPage())
                        <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#96B0C7]">
                            &laquo; Sebelumnya
                        </span>
                    @else
                        <a href="{{ $transaksi->previousPageUrl() }}"
                           class="inline-flex items-center gap-1 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-xs font-bold text-[#0A5AA8] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC]">
                            &laquo; Sebelumnya
                        </a>
                    @endif

                    @foreach ($transaksi->getUrlRange(max(1, $transaksi->currentPage() - 2), min($transaksi->lastPage(), $transaksi->currentPage() + 2)) as $page => $url)
                        @if ($page === $transaksi->currentPage())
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

                    @if ($transaksi->hasMorePages())
                        <a href="{{ $transaksi->nextPageUrl() }}"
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

<script>
(() => {
    const form = document.getElementById('form-filter');
    const dariInput = document.getElementById('dari');
    const sampaiInput = document.getElementById('sampai');
    const statusSelect = document.getElementById('status');
    const metodeSelect = document.getElementById('metode');
    const qInput = document.getElementById('q');
    const btnReset = document.getElementById('btn-reset-keuangan');
    const radioSemua = form.querySelector('input[name="periode"][value="semua"]');
    const hasActiveServerFilter = btnReset?.dataset.hasActiveFilter === '1';

    const syncResetState = () => {
        if (!btnReset) return;
        const hasLocalInput = form.periode.value !== 'semua'
            || (dariInput && dariInput.value !== '')
            || (sampaiInput && sampaiInput.value !== '')
            || (statusSelect && statusSelect.value !== '')
            || (metodeSelect && metodeSelect.value !== '')
            || (qInput && qInput.value.trim() !== '');
        btnReset.disabled = !hasActiveServerFilter && !hasLocalInput;
    };

    const sync = () => {
        const aktif = form.periode.value === 'semua';
        form.querySelectorAll('[data-rentang]').forEach(el => {
            const inp = el.querySelector('input');
            const lbl = el.querySelector('label');
            inp.disabled = !aktif;
            if (lbl) {
                lbl.classList.toggle('opacity-50', !aktif);
                lbl.classList.toggle('cursor-not-allowed', !aktif);
            }
        });

        if (statusSelect && metodeSelect) {
            const isBelumBayar = statusSelect.value === 'belum_bayar';
            metodeSelect.disabled = isBelumBayar;
            if (isBelumBayar) {
                metodeSelect.value = '';
            }
        }
        syncResetState();
    };

    form.querySelectorAll('[name=periode]').forEach(r => r.addEventListener('change', () => {
        if (form.periode.value !== 'semua') {
            dariInput.value = '';
            sampaiInput.value = '';
        }
        sync();
    }));

    if (statusSelect) statusSelect.addEventListener('change', sync);
    if (metodeSelect) metodeSelect.addEventListener('change', syncResetState);
    if (qInput) qInput.addEventListener('input', syncResetState);

    [dariInput, sampaiInput].forEach(inp => inp.addEventListener('change', () => {
        if ((dariInput.value || sampaiInput.value) && radioSemua) {
            radioSemua.checked = true;
        }
        sync();
    }));

    if (btnReset) {
        btnReset.addEventListener('click', () => {
            if (hasActiveServerFilter) {
                window.location.href = btnReset.dataset.resetUrl;
            } else {
                if (radioSemua) radioSemua.checked = true;
                if (dariInput) dariInput.value = '';
                if (sampaiInput) sampaiInput.value = '';
                if (statusSelect) statusSelect.value = '';
                if (metodeSelect) metodeSelect.value = '';
                if (qInput) qInput.value = '';
                sync();
            }
        });
    }

    sync();
})();
</script>
@endsection
