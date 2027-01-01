@php
    $p = $c->rekamMedis->pasien;
    $m = $c->rekamMedis;
    $permukaan = $c->permukaan_terpilih;
    $ringkasGigi = collect($permukaan)->map(fn ($sisi, $g) => 'Gigi '.$g.' ('.implode(', ', $sisi).')')->implode(' · ');
    $barisOdontogram = [
        ['kiri' => range(18, 11), 'kanan' => range(21, 28), 'posisi_nomor' => 'atas'],
        ['kiri' => range(55, 51), 'kanan' => range(61, 65), 'posisi_nomor' => 'atas'],
        ['kiri' => range(85, 81), 'kanan' => range(71, 75), 'posisi_nomor' => 'bawah'],
        ['kiri' => range(48, 41), 'kanan' => range(31, 38), 'posisi_nomor' => 'bawah'],
    ];
@endphp

@if (!empty($kembali))
    <div class="mb-3 flex justify-end">
        <a href="{{ $kembali }}"
           class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-[#9BCBEF] bg-white px-4 py-2 text-xs font-extrabold text-[#0B4A8B] shadow-xs transition hover:border-[#0BA4C5] hover:bg-[#EDF6FD] hover:text-[#072852]">
            <x-icon name="arrow-left" class="size-3.5 text-[#1274D8]" />
            <span>Kembali</span>
        </a>
    </div>
@endif

<div class="mb-5 rounded-2xl border border-[#C4DFF5] bg-white shadow-xs">
    <div class="rounded-t-2xl bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-4 text-white sm:px-7 sm:py-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 flex-1 items-center gap-3.5 sm:gap-4">
                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/30">
                    <x-icon name="clipboard" class="size-6" />
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-lg font-extrabold tracking-wide text-white uppercase sm:text-xl">
                            Detail Pemeriksaan Kunjungan
                        </h2>
                        <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold tracking-wide text-white ring-1 ring-white/30">
                            {{ $p->nama_pasien }} &middot; {{ $p->kode_pasien }}
                        </span>
                    </div>
                    <div class="mt-0.5 text-xs font-medium text-[#E6F2FC]">
                        Catatan klinis dan pemetaan odontogram pasien pada kunjungan ini
                    </div>
                </div>
            </div>

            @if (auth('admin')->check())
                <div class="relative w-fit shrink-0" data-export-dropdown>
                    <button type="button"
                            data-export-toggle
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="inline-flex shrink-0 cursor-pointer items-center gap-2 rounded-xl bg-white px-3.5 py-2 text-xs font-extrabold text-[#0E71D4] shadow-xs ring-1 ring-white/50">
                        <x-icon name="download" class="size-3.5 text-[#1274D8]" />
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
                        <a href="{{ route('admin.kunjungan.export-detail', ['catatan' => $c, 'format' => 'pdf']) }}"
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
                        <a href="{{ route('admin.kunjungan.export-detail', ['catatan' => $c, 'format' => 'word']) }}"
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
                        <a href="{{ route('admin.kunjungan.export-detail', ['catatan' => $c, 'format' => 'excel']) }}"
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
            @endif
        </div>
    </div>

    <div class="space-y-5 p-5 sm:space-y-6 sm:p-7">
        <div class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="calendar" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Tanggal Periksa</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]">{{ $c->tanggal_periksa->copy()->locale('id')->translatedFormat('d F Y') }}</div>
                    </div>
                </div>

                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="tooth" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Perawat Pemeriksa</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]">{{ $c->dokter->nama_lengkap ?? '-' }}</div>
                    </div>
                </div>

                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="heart" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Tekanan Darah</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240] tabular-nums">{{ $c->tekanan_darah ?: ($m?->tekanan_darah ?: '-') }}</div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="heart" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Riwayat Penyakit</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]" title="{{ ($m?->riwayat_penyakit && $m->riwayat_penyakit !== '-') ? $m->riwayat_penyakit : 'Tidak ada' }}">
                            {{ ($m?->riwayat_penyakit && $m->riwayat_penyakit !== '-') ? $m->riwayat_penyakit : 'Tidak ada' }}
                        </div>
                    </div>
                </div>

                <div class="flex h-full min-h-20 items-center gap-3.5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 px-4 py-3.5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="warning" class="size-5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Alergi Pasien</div>
                        <div class="mt-0.5 truncate text-sm font-extrabold text-[#0A2240]" title="{{ $m?->alergi ?: 'Tidak ada' }}">
                            {{ $m?->alergi ?: 'Tidak ada' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <h3 class="border-b border-[#C4DFF5] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">
                Hasil Pemeriksaan Klinis
            </h3>

            <div class="mt-4 grid items-stretch gap-4 sm:grid-cols-2">
                <div class="flex h-full min-h-28 flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-4">
                    <div class="flex items-start gap-3.5">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">1</span>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4B6884]">Anamnesis / Keluhan Subjektif</div>
                            <div class="mt-1.5 text-sm leading-relaxed font-semibold text-[#0A2240]">{{ $c->anamnesis }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex h-full min-h-28 flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-4">
                    <div class="flex items-start gap-3.5">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">2</span>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4B6884]">Pemeriksaan Objektif</div>
                            <div class="mt-1.5 text-sm leading-relaxed font-semibold text-[#0A2240]">{{ $c->pemeriksaan_objektif }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex h-full min-h-28 flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-4">
                    <div class="flex items-start gap-3.5">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">3</span>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4B6884]">Diagnosa</div>
                            <div class="mt-1.5 text-sm leading-relaxed font-extrabold text-[#0A2240]">{{ $c->diagnosa }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex h-full min-h-28 flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-4">
                    <div class="flex items-start gap-3.5">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">4</span>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] font-extrabold uppercase tracking-wider text-[#4B6884]">Elemen Gigi Ditindaki</div>
                            <div class="mt-1.5 text-sm leading-relaxed font-extrabold text-[#1274D8]">{{ $ringkasGigi ?: '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2 border-b border-[#C4DFF5] pb-2.5">
                <h3 class="text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Visualisasi Odontogram Elemen Gigi</h3>
                <span class="flex items-center gap-4 text-xs font-medium text-[#4B6884]">
                    <span class="inline-flex items-center gap-1.5"><span class="inline-block size-3 rounded-xs border border-black bg-black"></span> Sisi gigi yang ditindaki</span>
                    <span class="inline-flex items-center gap-1.5"><span class="inline-block size-3 rounded-xs border border-black bg-white"></span> Normal / tidak ditindaki</span>
                </span>
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/60 py-4">
                <div class="mx-auto flex min-w-max flex-col items-center space-y-1 px-4">
                    @foreach ($barisOdontogram as $idx => $baris)
                        @if ($idx === 2)
                            <div class="my-0.5 flex h-2.5 items-center justify-center">
                                <div class="h-full border-l-2 border-dashed border-[#7C98B3]"></div>
                            </div>
                        @endif
                        <div class="flex items-center justify-center">
                            @foreach (['kiri' => 'justify-end border-r-2 border-[#7C98B3] pr-2', 'kanan' => 'justify-start pl-2'] as $kuadran => $kelasKuadran)
                                <div class="flex items-center {{ $kelasKuadran }}">
                                    @foreach ($baris[$kuadran] as $n)
                                        @php $sisi = $permukaan[$n] ?? []; $aktif = count($sisi) > 0; @endphp
                                        <div class="flex flex-col items-center" title="Gigi {{ $n }}{{ $aktif ? ' (Ditindaki: '.implode(', ', $sisi).')' : '' }}">
                                            @if ($baris['posisi_nomor'] === 'atas')
                                                <span class="mb-0.5 text-[10px] leading-none {{ $aktif ? 'font-extrabold text-black underline' : 'font-medium text-[#4B6884]' }}">{{ $n }}</span>
                                            @endif
                                            @include('kunjungan.gigi-svg', ['n' => $n, 'sisi' => $sisi, 'kelas' => 'h-8 w-8 shrink-0', 'interaktif' => false])
                                            @if ($baris['posisi_nomor'] === 'bawah')
                                                <span class="mt-0.5 text-[10px] leading-none {{ $aktif ? 'font-extrabold text-black underline' : 'font-medium text-[#4B6884]' }}">{{ $n }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
