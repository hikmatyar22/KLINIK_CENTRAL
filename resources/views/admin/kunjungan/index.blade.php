@extends('layouts.app')
@section('title', 'Kunjungan')
@section('subtitle', 'Daftar pasien yang telah melakukan kunjungan pemeriksaan gigi')
@section('content')
@if ($pasien)
    @php $medis = $pasien->rekamMedis; @endphp

    <div class="mb-3 flex justify-end">
        <a href="{{ route('admin.kunjungan.index') }}"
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
                    <p class="text-xs font-medium text-[#4B6884]">Catatan hasil pemeriksaan perawat, pemetaan gigi, dan status tagihan per kunjungan</p>
                </div>
            </div>
            <span class="badge badge-info !bg-white shadow-2xs tabular-nums">
                Total: {{ $kunjungan->total() }} Kunjungan
            </span>
        </div>

        <div class="overflow-x-auto">
        <table class="table-x">
            <thead>
                <tr>
                    <th class="w-28">Tanggal</th>
                    <th>Detail Medis &amp; Tindakan</th>
                    <th class="hidden w-36 md:table-cell">Elemen Gigi</th>
                    <th class="hidden w-36 md:table-cell">Perawat</th>
                    <th class="w-32">Tagihan</th>
                    <th class="hidden w-28 md:table-cell">Status</th>
                    <th class="w-24 text-center md:w-28">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjungan as $c)
                @php
                    $t = $c->transaksi;
                    $adaHargaKosong = $c->detailTindakan->contains(fn ($item) => $item->harga === null);
                    $gigiListStr = implode(', ', array_keys($c->permukaan_terpilih));
                @endphp
                <tr>
                    <td class="whitespace-nowrap align-top">
                        <div class="font-extrabold text-[#0A2240] tabular-nums">{{ $c->tanggal_periksa->format('d/m/Y') }}</div>
                        <div class="mt-1 max-w-28 truncate text-[11px] font-medium text-[#4B6884] md:hidden" title="{{ $c->dokter->nama_lengkap }}">
                            {{ $c->dokter->nama_lengkap }}
                        </div>
                    </td>
                    <td class="max-w-xs sm:max-w-md md:max-w-xl">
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
                                <span class="line-clamp-1 font-bold text-[#1274D8]" title="{{ $c->diagnosa }}">: {{ $c->diagnosa }}</span>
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
                    <td class="whitespace-nowrap font-extrabold text-[#0A2240] tabular-nums">
                        @if ($t)
                            <div>{{ $t->total_rupiah }}</div>
                            @if ($t->status_pembayaran !== 'lunas' && $adaHargaKosong)
                                <div class="mt-0.5 text-[10px] font-semibold text-red-700">Harga baru kosong</div>
                            @endif
                        @elseif ($c->totalHarga() > 0)
                            <div>Rp {{ number_format($c->totalHarga(), 0, ',', '.') }}</div>
                            @if ($adaHargaKosong)
                                <div class="mt-0.5 text-[10px] font-medium text-[#1274D8]">Harga sementara</div>
                            @endif
                        @else
                            <span class="text-xs font-semibold text-[#1274D8]">Belum diisi</span>
                        @endif
                        <div class="mt-1 md:hidden">
                            @if ($t && $t->status_pembayaran === 'lunas')
                                <span class="badge badge-solid text-[10px]">Lunas</span>
                            @elseif ($t)
                                <span class="badge badge-info text-[10px]">Belum Bayar</span>
                            @else
                                <span class="badge badge-info text-[10px]">Belum Dinilai</span>
                            @endif
                        </div>
                    </td>
                    <td class="hidden whitespace-nowrap md:table-cell">
                        @if ($t && $t->status_pembayaran === 'lunas')
                            <span class="badge badge-solid">Lunas</span>
                        @elseif ($t)
                            <span class="badge badge-info">Belum Bayar</span>
                            <div class="mt-0.5 font-mono text-[10px] font-semibold text-[#4B6884]">{{ $t->kode }}</div>
                        @else
                            <span class="badge badge-info">Belum Bayar</span>
                            <div class="mt-0.5 text-[10px] font-medium text-[#1274D8]">Perlu isi harga</div>
                        @endif
                    </td>
                    <td class="text-center whitespace-nowrap">
                        <a href="{{ route('admin.kunjungan.show', $c) }}"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-[#B6D4EE] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8] md:px-3"
                           title="Lihat detail" aria-label="Lihat detail kunjungan {{ $pasien->nama_pasien }}">
                            <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                            <span>Lihat</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-12 text-center">
                        <div class="mx-auto flex max-w-xs flex-col items-center">
                            <span class="flex size-11 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                                <x-icon name="clipboard" class="size-5" />
                            </span>
                            <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Belum Ada Riwayat Kunjungan</div>
                            <p class="mt-1 text-xs text-[#4B6884]">Pasien ini belum memiliki catatan pemeriksaan medis.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @if ($kunjungan->total() > 0)
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#EDF6FD]/60 px-5 py-3.5">
                <div class="text-xs font-medium text-[#4B6884]">
                    Menampilkan <span class="font-extrabold text-[#0A2240] tabular-nums">{{ $kunjungan->firstItem() }}–{{ $kunjungan->lastItem() }}</span>
                    dari <span class="font-extrabold text-[#0A2240] tabular-nums">{{ $kunjungan->total() }}</span> kunjungan
                </div>

                @if ($kunjungan->hasPages())
                    <nav class="flex flex-wrap items-center gap-1.5" aria-label="Navigasi halaman riwayat kunjungan">
                        @if ($kunjungan->onFirstPage())
                            <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#7C98B3] opacity-60">
                                <x-icon name="arrow-left" class="size-3.5" />
                                <span>Sebelumnya</span>
                            </span>
                        @else
                            <a href="{{ $kunjungan->previousPageUrl() }}"
                               class="inline-flex items-center gap-1 rounded-xl border border-[#B6D4EE] bg-white px-3 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8]">
                                <x-icon name="arrow-left" class="size-3.5" />
                                <span>Sebelumnya</span>
                            </a>
                        @endif

                        @foreach (range(1, $kunjungan->lastPage()) as $page)
                            @if ($page === $kunjungan->currentPage())
                                <span aria-current="page"
                                      class="inline-flex size-8 items-center justify-center rounded-xl bg-gradient-to-r from-[#1274D8] via-[#0E71D4] to-[#0B87B8] text-xs font-extrabold text-white shadow-xs tabular-nums">
                                    {{ $page }}
                                </span>
                            @elseif ($page === 1 || $page === $kunjungan->lastPage() || abs($page - $kunjungan->currentPage()) <= 1)
                                <a href="{{ $kunjungan->url($page) }}"
                                   class="inline-flex size-8 items-center justify-center rounded-xl border border-[#B6D4EE] bg-white text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8] tabular-nums">
                                    {{ $page }}
                                </a>
                            @elseif ($page === 2 || $page === $kunjungan->lastPage() - 1)
                                <span class="px-1 text-xs font-bold text-[#7C98B3]">&hellip;</span>
                            @endif
                        @endforeach

                        @if ($kunjungan->hasMorePages())
                            <a href="{{ $kunjungan->nextPageUrl() }}"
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
@else
    <div class="mb-5 rounded-2xl border border-[#C4DFF5] bg-white p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.kunjungan.index') }}" id="form-filter-kunjungan" class="grid grid-cols-1 items-center gap-2.5 sm:grid-cols-12">
            <div class="relative min-w-0 sm:col-span-7 lg:col-span-6">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#1274D8]">
                    <x-icon name="search" class="size-4" />
                </span>
                <input id="q" name="q" value="{{ $q }}" placeholder="Cari nama pasien, ID (CD-2026-001), No. HP, perawat, diagnosa, atau tindakan..." class="input rounded-xl border-[#B6D4EE] bg-[#F7FBFE] pl-10 focus:bg-white">
            </div>
            <div class="sm:col-span-5 lg:col-span-3">
                <select id="status" name="status" class="input rounded-xl border-[#B6D4EE] bg-[#F7FBFE] font-semibold focus:bg-white" aria-label="Filter status pembayaran">
                    <option value="">Semua Status Bayar</option>
                    <option value="belum_bayar" @selected($status === 'belum_bayar')>Belum Bayar</option>
                    <option value="lunas" @selected($status === 'lunas')>Semua Lunas</option>
                </select>
            </div>
            <div class="flex items-center gap-2 sm:col-span-12 lg:col-span-3 lg:justify-end">
                <button type="submit" class="btn btn-primary flex-1 rounded-xl px-4 sm:flex-none">
                    <x-icon name="search" class="size-4" />
                    <span>Cari</span>
                </button>
                <button
                    type="button"
                    id="btn-reset-kunjungan"
                    data-has-active-filter="{{ ($q !== '' || in_array($status, ['belum_bayar', 'lunas'], true)) ? '1' : '0' }}"
                    data-reset-url="{{ route('admin.kunjungan.index') }}"
                    class="btn rounded-xl px-4"
                    @disabled($q === '' && ! in_array($status, ['belum_bayar', 'lunas'], true))
                >
                    Reset
                </button>
            </div>
        </form>
    </div>

    <script>
    (() => {
        const qInput = document.getElementById('q');
        const statusSel = document.getElementById('status');
        const btnReset = document.getElementById('btn-reset-kunjungan');
        if (!qInput || !btnReset) return;

        const hasActiveServerFilter = btnReset.dataset.hasActiveFilter === '1';
        const syncResetState = () => {
            const hasLocalInput = qInput.value.trim() !== '' || (statusSel && statusSel.value !== '');
            btnReset.disabled = !hasActiveServerFilter && !hasLocalInput;
        };

        qInput.addEventListener('input', syncResetState);
        if (statusSel) statusSel.addEventListener('change', syncResetState);
        btnReset.addEventListener('click', () => {
            if (hasActiveServerFilter) {
                window.location.href = btnReset.dataset.resetUrl;
            } else {
                qInput.value = '';
                if (statusSel) statusSel.value = '';
                syncResetState();
                qInput.focus();
            }
        });
        syncResetState();
    })();
    </script>

    <div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                    <x-icon name="clipboard" class="size-5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-[#0A2240]">Daftar Riwayat Kunjungan Pasien</h3>
                    <p class="text-xs font-medium text-[#4B6884]">Pilih pasien untuk melihat riwayat pemeriksaan gigi, odontogram, dan pembayaran</p>
                </div>
            </div>
            <span class="badge badge-info !bg-white shadow-2xs tabular-nums">
                Total: {{ $kunjungan->total() }} Pasien
            </span>
        </div>

        <div class="overflow-x-auto">
        <table class="table-x">
            <thead>
                <tr>
                    <th class="hidden md:table-cell">ID Pasien</th>
                    <th>Nama Pasien</th>
                    <th>Kunjungan Terakhir</th>
                    <th class="hidden md:table-cell">Jumlah Kunjungan</th>
                    <th>Status Pembayaran</th>
                    <th class="w-24 text-center md:w-32">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjungan as $c)
                @php
                    $p = $c->rekamMedis->pasien;
                    $jmlKunjungan = (int) ($c->rekamMedis->catatan_kunjungan_count ?? 1);
                    $jmlBelumBayar = (int) ($c->rekamMedis->belum_bayar_count ?? 0);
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
                    <td class="whitespace-nowrap">
                        <div class="font-semibold text-[#0A2240] tabular-nums">{{ $c->tanggal_periksa->format('d/m/Y') }}</div>
                        <div class="mt-0.5 text-[11px] font-semibold text-[#1274D8] tabular-nums md:hidden">{{ $jmlKunjungan }} Kunjungan</div>
                    </td>
                    <td class="hidden whitespace-nowrap md:table-cell">
                        <span class="badge badge-info tabular-nums">{{ $jmlKunjungan }} Kunjungan</span>
                    </td>
                    <td class="whitespace-nowrap">
                        @if ($jmlBelumBayar > 0)
                            <span class="badge badge-info tabular-nums">{{ $jmlBelumBayar }} Belum Bayar</span>
                        @else
                            <span class="badge badge-solid">Semua Lunas</span>
                        @endif
                    </td>
                    <td class="text-center whitespace-nowrap">
                        <a href="{{ route('admin.kunjungan.index', ['pasien' => $p->id_pasien]) }}"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-[#B6D4EE] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8] md:px-3">
                            <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                            <span>Detail</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-12 text-center">
                        <div class="mx-auto flex max-w-xs flex-col items-center">
                            <span class="flex size-11 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                                <x-icon name="clipboard" class="size-5" />
                            </span>
                            <div class="mt-3 text-xs font-extrabold text-[#0A2240]">Data Kunjungan Tidak Ditemukan</div>
                            <p class="mt-1 text-xs text-[#4B6884]">Belum ada data kunjungan pasien yang sesuai dengan pencarian Anda.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @if ($kunjungan->total() > 0)
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#EDF6FD]/60 px-5 py-3.5">
                <div class="text-xs font-medium text-[#4B6884]">
                    Menampilkan <span class="font-extrabold text-[#0A2240] tabular-nums">{{ $kunjungan->firstItem() }}–{{ $kunjungan->lastItem() }}</span>
                    dari <span class="font-extrabold text-[#0A2240] tabular-nums">{{ $kunjungan->total() }}</span> pasien
                </div>

                @if ($kunjungan->hasPages())
                    <nav class="flex flex-wrap items-center gap-1.5" aria-label="Navigasi halaman kunjungan pasien">
                        @if ($kunjungan->onFirstPage())
                            <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#7C98B3] opacity-60">
                                <x-icon name="arrow-left" class="size-3.5" />
                                <span>Sebelumnya</span>
                            </span>
                        @else
                            <a href="{{ $kunjungan->previousPageUrl() }}"
                               class="inline-flex items-center gap-1 rounded-xl border border-[#B6D4EE] bg-white px-3 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8]">
                                <x-icon name="arrow-left" class="size-3.5" />
                                <span>Sebelumnya</span>
                            </a>
                        @endif

                        @foreach (range(1, $kunjungan->lastPage()) as $page)
                            @if ($page === $kunjungan->currentPage())
                                <span aria-current="page"
                                      class="inline-flex size-8 items-center justify-center rounded-xl bg-gradient-to-r from-[#1274D8] via-[#0E71D4] to-[#0B87B8] text-xs font-extrabold text-white shadow-xs tabular-nums">
                                    {{ $page }}
                                </span>
                            @elseif ($page === 1 || $page === $kunjungan->lastPage() || abs($page - $kunjungan->currentPage()) <= 1)
                                <a href="{{ $kunjungan->url($page) }}"
                                   class="inline-flex size-8 items-center justify-center rounded-xl border border-[#B6D4EE] bg-white text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC] hover:text-[#1274D8] tabular-nums">
                                    {{ $page }}
                                </a>
                            @elseif ($page === 2 || $page === $kunjungan->lastPage() - 1)
                                <span class="px-1 text-xs font-bold text-[#7C98B3]">&hellip;</span>
                            @endif
                        @endforeach

                        @if ($kunjungan->hasMorePages())
                            <a href="{{ $kunjungan->nextPageUrl() }}"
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
@endif
@endsection
