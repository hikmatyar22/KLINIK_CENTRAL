@extends('layouts.app')
@section('title', 'Jadwal Kontrol')
@section('subtitle', 'Kalender antrian dan jadwal kunjungan pasien aktif')
@if ($errors->any())
    @section('skip_error_popup', '1')
@endif
@section('content')
@php
    $labels = ['menunggu' => 'Menunggu', 'dalam_perawatan' => 'Dalam Perawatan', 'selesai' => 'Selesai'];
    $rows = $jadwalBulan->map(fn ($j) => [
        'id' => $j->id_jadwal, 'kode' => $j->kode_jadwal, 'pasien_id' => $j->id_pasien,
        'tanggal' => $j->tanggal_kunjungan->toDateString(), 'jam' => substr($j->jam_kunjungan, 0, 5),
        'status' => $j->status_antrian, 'keluhan' => $j->keluhan_awal,
        'dokter_id' => $j->id_dokter, 'prioritas' => $j->prioritas, 'jenis' => $j->jenis_tindakan,
        'nama' => $j->pasien->nama_pasien, 'url' => route('admin.jadwal.update', $j->id_jadwal),
    ])->keyBy('id');
    $editId = old('_edit_id');

    $bulanLalu = (clone $awalBulan)->subMonth();
    $bulanDepan = (clone $awalBulan)->addMonth();
    $mulaiGrid = (clone $awalBulan)->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
    $akhirGrid = (clone $akhirBulan)->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
    $tanggalTerpilih = \Illuminate\Support\Carbon::parse($tanggal);

    $pasienOptions = $pasienList->map(function ($p) use ($jadwalAktifMap, $pasienBelumBayarIds) {
        $ja = $jadwalAktifMap[$p->id_pasien] ?? null;
        $baseLabel = $p->kode_pasien.' — '.$p->nama_pasien;
        $activeBadge = $ja
            ? 'Sudah Terjadwal ('.$ja->tanggal_kunjungan->format('d/m/Y').' '.substr((string) $ja->jam_kunjungan, 0, 5).')'
            : '';

        return [
            'id' => (string) $p->id_pasien,
            'kode' => $p->kode_pasien,
            'nama' => $p->nama_pasien,
            'base_label' => $baseLabel,
            'active_badge' => $activeBadge,
            'active_jadwal_id' => $ja ? (string) $ja->id_jadwal : '',
            'has_unpaid' => isset($pasienBelumBayarIds[$p->id_pasien]),
            'search' => mb_strtolower($p->kode_pasien.' '.$p->nama_pasien.' '.($p->no_handphone ?? '')),
        ];
    })->values();
@endphp

<div class="mb-4 grid grid-cols-1 gap-3.5 sm:grid-cols-3">
    @foreach ([
        ['Total Jadwal Bulan Ini', 'bulan_ini', 'calendar', 'Terjadwal pada bulan terpilih'],
        ['Jadwal Aktif', 'menunggu', 'clock', 'Menunggu & sedang diperiksa'],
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
            <a href="{{ route('admin.jadwal.index', ['mode' => $m, 'bulan' => $awalBulan->format('Y-m'), 'tanggal' => $tanggal]) }}"
               role="tab"
               aria-selected="{{ $mode === $m ? 'true' : 'false' }}"
               class="btn {{ $mode === $m ? 'btn-primary' : '' }}">
                {{ $mLabel }}
            </a>
        @endforeach
    </div>

    <div class="order-3 flex w-full flex-wrap items-center justify-between gap-2 border-t border-line/60 pt-3 lg:order-none lg:w-auto lg:justify-start lg:border-t-0 lg:pt-0">
        <div class="flex flex-wrap items-center gap-2">
            @if ($mode === 'jadwal' && $awalBulan->lte(today()->startOfMonth()))
                <span class="btn cursor-not-allowed opacity-40" aria-disabled="true"><x-icon name="arrow-left" class="size-4" /></span>
            @else
                <a href="{{ route('admin.jadwal.index', ['mode' => $mode, 'bulan' => $bulanLalu->format('Y-m'), 'tanggal' => $bulanLalu->toDateString()]) }}" class="btn" aria-label="Bulan sebelumnya"><x-icon name="arrow-left" class="size-4" /></a>
            @endif
            <div class="flex items-center gap-1.5" data-url="{{ route('admin.jadwal.index') }}"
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
            <a href="{{ route('admin.jadwal.index', ['mode' => $mode, 'bulan' => $bulanDepan->format('Y-m'), 'tanggal' => $bulanDepan->toDateString()]) }}" class="btn" aria-label="Bulan berikutnya"><x-icon name="arrow-right" class="size-4" /></a>
        </div>
        <a href="{{ route('admin.jadwal.index', ['mode' => $mode, 'bulan' => today()->format('Y-m'), 'tanggal' => today()->toDateString()]) }}" class="btn lg:ml-1">Hari Ini</a>
    </div>

    @if ($mode === 'jadwal')
        <button type="button" class="btn btn-primary" onclick="bukaForm(null, '{{ $tanggal }}')">+ Tambah Jadwal</button>
    @else
        <button type="button" disabled class="btn btn-primary cursor-not-allowed opacity-45">+ Tambah Jadwal</button>
    @endif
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
                    <p class="text-[11px] font-medium text-[#E6F2FC]">Klik tanggal untuk melihat atau menambah jadwal</p>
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
                <a @unless ($nonaktif) href="{{ route('admin.jadwal.index', ['mode' => $mode, 'bulan' => $d->format('Y-m'), 'tanggal' => $dStr]) }}" @endunless aria-disabled="{{ $nonaktif ? 'true' : 'false' }}"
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
                    <p class="text-xs font-medium text-[#4B6884]">{{ $jadwal->count() }} jadwal terdaftar pada tanggal ini</p>
                </div>
            </div>
        </div>

        <div class="divide-y divide-[#D6E8F8]">
            @forelse ($jadwal as $j)
                @php
                    $r = $rows[$j->id_jadwal];
                    $sudahSelesai = $j->status_antrian === 'selesai' || $j->catatan?->transaksi?->status_pembayaran === 'lunas';
                @endphp
                <div class="space-y-2.5 bg-white p-4 text-sm transition hover:bg-[#F2F8FD]/60 {{ $sudahSelesai ? '!bg-[#F2F8FD]/40' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-lg bg-[#0E71D4] px-2 py-0.5 text-xs font-extrabold text-white tabular-nums">
                                    {{ $r['jam'] }}
                                </span>
                                <span class="inline-flex items-center rounded-lg border border-[#9BCBEF] bg-[#E6F2FC] px-2 py-0.5 font-mono text-[11px] font-bold text-[#0A5AA8] tabular-nums">
                                    {{ $j->kode_jadwal }}
                                </span>
                            </div>
                            <div class="mt-1.5 font-extrabold text-[#0A2240]">{{ $j->pasien->nama_pasien }}</div>
                            <div class="mt-0.5 text-xs font-medium text-[#4B6884]">Perawat: {{ $j->dokter->nama_lengkap }}</div>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            @if ($sudahSelesai)
                                <span class="badge badge-solid text-[10px]">Selesai</span>
                            @elseif ($j->status_antrian === 'dalam_perawatan' || $j->catatan)
                                <span class="badge badge-info text-[10px]">Dalam Perawatan</span>
                            @else
                                <span class="badge text-[10px]">Menunggu</span>
                            @endif

                            @if (! $sudahSelesai && ! $j->catatan)
                                <div class="flex gap-1.5">
                                    <button type="button"
                                            class="inline-flex items-center gap-1 rounded-lg border border-[#C4DFF5] bg-white px-2.5 py-1 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8]"
                                            title="Edit jadwal"
                                            aria-label="Edit jadwal"
                                            onclick="bukaForm({{ $j->id_jadwal }})">
                                        <x-icon name="pencil" class="size-3.5 text-[#1274D8]" />
                                        <span>Edit</span>
                                    </button>
                                    <button type="button"
                                            class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50/70 px-2 py-1 text-xs font-bold text-red-700 transition hover:border-red-300 hover:bg-red-100"
                                            title="Hapus jadwal"
                                            aria-label="Hapus jadwal"
                                            onclick="bukaHapus({{ $j->id_jadwal }})">
                                        <x-icon name="trash" class="size-3.5" />
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    @php
                        $jadwalAdaHargaKosong = $j->catatan && $j->catatan->detailTindakan->contains(fn ($d) => $d->harga === null);
                    @endphp
                    @if (! $sudahSelesai && $j->catatan && $j->catatan->transaksi?->status_pembayaran !== 'belum_bayar')
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#9BCBEF] bg-[#E6F2FC] px-3 py-2 text-xs">
                            <span class="font-semibold text-[#0A5AA8]">Sudah diperiksa perawat (Menunggu kasir)</span>
                            <a href="{{ route('admin.kunjungan.show', ['catatan' => $j->catatan, 'pembayaran' => 1]) }}" class="font-extrabold text-[#1274D8] hover:underline">Isi Harga &rarr;</a>
                        </div>
                    @elseif ($j->catatan?->transaksi?->status_pembayaran === 'belum_bayar')
                        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#9BCBEF] bg-[#F2F8FD] px-3 py-2 text-xs">
                            <span class="font-semibold {{ $jadwalAdaHargaKosong ? 'text-red-700' : 'text-[#0A5AA8]' }}">
                                {{ $jadwalAdaHargaKosong ? 'Ada tindakan baru belum diberi harga ('.$j->catatan->transaksi->kode.')' : 'Tagihan tercatat ('.$j->catatan->transaksi->kode.') · Belum Bayar' }}
                            </span>
                            <a href="{{ route('admin.kunjungan.show', ['catatan' => $j->catatan, 'pembayaran' => 1]) }}" class="font-extrabold text-[#1274D8] hover:underline">
                                {{ $jadwalAdaHargaKosong ? 'Isi Harga' : 'Lunasi' }} &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white px-5 py-12 text-center">
                    <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <x-icon name="calendar" class="size-6" />
                    </div>
                    <div class="mt-3 text-sm font-bold text-[#0A2240]">Tidak ada jadwal pada tanggal ini</div>
                    <p class="mt-0.5 text-xs text-[#4B6884]">Pilih tanggal lain pada kalender atau tambahkan jadwal kunjungan baru.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<dialog id="dlg-form" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-xl overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 shadow-2xl backdrop:bg-[#0A2240]/55 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-4 text-white sm:px-6">
        <div class="flex items-center gap-3">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/30">
                <x-icon name="calendar" class="size-5" />
            </span>
            <div>
                <h2 id="form-judul" class="text-base font-extrabold tracking-wide text-white">Tambah Jadwal Antrian Baru</h2>
                <p class="text-xs text-[#D4F0FB]">Lengkapi pemilihan pasien, perawat pemeriksa, serta waktu kunjungan</p>
            </div>
        </div>
        <button type="button"
                onclick="this.closest('dialog').close()"
                class="flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-white/15 text-white transition hover:bg-white/25 focus:outline-none"
                aria-label="Tutup">
            <x-icon name="x" class="size-4.5 stroke-[2.2]" />
        </button>
    </div>

    <form id="form-jadwal" method="POST" action="{{ route('admin.jadwal.store') }}" novalidate class="max-h-[76dvh] space-y-4 overflow-y-auto p-5 sm:p-6">
        @csrf
        <span id="spoof"></span>
        <input type="hidden" name="_edit_id" id="f-edit-id" value="{{ $editId }}">

        <div>
            <label class="label">ID Antrian</label>
            <input id="f-kode" class="input bg-[#F2F8FD] font-mono font-bold text-[#0A5AA8]" readonly value="{{ $nextKode }}">
        </div>

        <div>
            <label class="label" for="f-pasien-combo">Pasien <span class="text-danger">*</span></label>
            <div id="f-pasien-wrap" class="relative">
                <input type="hidden" id="f-pasien" name="id_pasien" value="{{ old('id_pasien') }}">
                <input type="text"
                       id="f-pasien-combo"
                       autocomplete="off"
                       placeholder="-- Pilih atau ketik nama / ID pasien --"
                       class="input pr-9 font-medium @error('id_pasien') !border-red-500 !ring-2 !ring-red-500/20 @enderror">
                <button type="button"
                        id="f-pasien-toggle"
                        tabindex="-1"
                        aria-label="Buka daftar pasien"
                        class=" (absolute) absolute inset-y-0 right-0 flex items-center pr-3 text-[#4B6884] hover:text-[#0B4A8B]">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div id="f-pasien-menu"
                     class="absolute left-0 right-0 z-30 mt-1 hidden max-h-52 overflow-y-auto rounded-xl border border-[#9BCBEF] bg-white py-1 shadow-xl">
                </div>
            </div>
            <p id="err-f-pasien" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('id_pasien') ? '' : 'hidden' }}">
                {{ $errors->first('id_pasien') }}
            </p>
        </div>

        <div>
            <label class="label" for="f-dokter">Perawat Pemeriksa <span class="text-danger">*</span></label>
            <select id="f-dokter" name="id_dokter" class="input @error('id_dokter') !border-red-500 !ring-2 !ring-red-500/20 @enderror" required>
                <option value="">-- Pilih perawat --</option>
                @foreach ($dokterList as $d)
                    <option value="{{ $d->id_dokter }}" @selected(old('id_dokter') == $d->id_dokter)>{{ $d->nama_lengkap }}</option>
                @endforeach
            </select>
            <p id="err-f-dokter" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('id_dokter') ? '' : 'hidden' }}">
                {{ $errors->first('id_dokter') }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
            <div>
                <label class="label" for="f-tgl">Tanggal Kunjungan <span class="text-danger">*</span></label>
                <input id="f-tgl" type="date" name="tanggal_kunjungan" min="{{ today()->toDateString() }}" class="input @error('tanggal_kunjungan') !border-red-500 !ring-2 !ring-red-500/20 @enderror" required value="{{ old('tanggal_kunjungan', $tanggal) }}">
                <p id="err-f-tgl" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('tanggal_kunjungan') ? '' : 'hidden' }}">
                    {{ $errors->first('tanggal_kunjungan') }}
                </p>
            </div>
            <div>
                <label class="label" for="f-jam">Waktu Kunjungan <span class="text-danger">*</span></label>
                <input id="f-jam" type="time" name="jam_kunjungan" class="input @error('jam_kunjungan') !border-red-500 !ring-2 !ring-red-500/20 @enderror" required value="{{ old('jam_kunjungan') }}">
                <p id="err-f-jam" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('jam_kunjungan') ? '' : 'hidden' }}">
                    {{ $errors->first('jam_kunjungan') }}
                </p>
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-[#D6E8F8] pt-4">
            <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
            <button id="form-submit" class="btn btn-primary disabled:cursor-not-allowed disabled:opacity-50">Simpan Antrian Sekarang</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-hapus" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-md overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 shadow-2xl backdrop:bg-[#0A2240]/55 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <form id="form-hapus" method="POST">
        @csrf @method('DELETE')
        <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-6 py-4 text-white">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#DC2626] shadow-xs ring-2 ring-white/40">
                    <x-icon name="warning" class="size-6 stroke-[2.2]" />
                </span>
                <div class="min-w-0">
                    <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                        Konfirmasi Pembatalan
                    </span>
                    <h2 class="mt-1 text-base font-extrabold tracking-wide text-white">Batalkan Jadwal Pasien?</h2>
                </div>
            </div>
            <button type="button" onclick="this.closest('dialog').close()" class="flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-white/15 text-white transition hover:bg-white/25 focus:outline-none" aria-label="Tutup">
                <x-icon name="x" class="size-4.5 stroke-[2.2]" />
            </button>
        </div>
        <div class="px-6 py-5">
            <div id="hapus-teks" class="rounded-xl border border-[#C4DFF5] bg-[#F2F8FD] px-4 py-3.5 text-center text-sm leading-relaxed font-semibold text-[#0D3562]"></div>
        </div>
        <div class="flex justify-center gap-2 border-t border-[#D6E8F8] bg-[#F2F8FD]/70 px-6 py-4">
            <button type="button" class="btn flex-1" onclick="this.closest('dialog').close()">Tidak, Kembali</button>
            <button class="btn btn-danger flex-1 font-bold">Ya, Hapus Jadwal</button>
        </div>
    </form>
</dialog>

<script>
const rows = @json($rows);
const pasienOptions = @json($pasienOptions);
const storeUrl = @json(route('admin.jadwal.store'));
const nextKode = @json($nextKode);
let initialEditState = null;

function getPasienById(id) {
    const sId = String(id || '');
    return pasienOptions.find(po => po.id === sId) || null;
}

function selectPasienOption(po) {
    const hiddenInp = document.getElementById('f-pasien');
    const comboInp = document.getElementById('f-pasien-combo');
    const menuEl = document.getElementById('f-pasien-menu');
    if (!hiddenInp || !comboInp) return;

    if (po) {
        hiddenInp.value = po.id;
        comboInp.value = po.base_label;
        setFieldError('f-pasien', 'err-f-pasien', '');
    } else {
        hiddenInp.value = '';
        comboInp.value = '';
    }
    if (menuEl) {
        menuEl.classList.add('hidden');
    }
    syncEditSubmitButton();
}

function renderPasienMenu(filterQuery = '') {
    const menuEl = document.getElementById('f-pasien-menu');
    const hiddenInp = document.getElementById('f-pasien');
    const editIdVal = String(document.getElementById('f-edit-id').value || '');
    if (!menuEl || !hiddenInp) return;

    const selectedId = String(hiddenInp.value || '');
    const q = String(filterQuery || '').trim().toLowerCase();
    const filtered = pasienOptions.filter(po => !q || po.search.includes(q));

    menuEl.innerHTML = '';

    if (filtered.length === 0) {
        const emptyEl = document.createElement('div');
        emptyEl.className = 'px-3.5 py-3 text-center text-xs font-medium text-[#4B6884]';
        emptyEl.textContent = 'Tidak ada pasien yang cocok dengan pencarian.';
        menuEl.appendChild(emptyEl);
        return;
    }

    filtered.forEach(po => {
        const isBusy = po.active_jadwal_id !== '' && po.active_jadwal_id !== editIdVal;
        const isSelected = po.id === selectedId && !isBusy;
        const item = document.createElement('div');

        if (isBusy) {
            item.className = 'flex cursor-not-allowed items-center justify-between gap-2 border-b border-[#D6E8F8]/50 bg-[#F2F8FD]/80 px-3.5 py-2 text-xs text-[#7C98B3] last:border-b-0';

            const labelSpan = document.createElement('span');
            labelSpan.className = 'truncate font-medium';
            labelSpan.textContent = po.base_label;

            const badgeSpan = document.createElement('span');
            badgeSpan.className = 'shrink-0 rounded-md border border-[#C4DFF5] bg-white px-2 py-0.5 text-[10px] font-bold text-[#1274D8]';
            badgeSpan.textContent = po.active_badge;

            item.append(labelSpan, badgeSpan);
        } else {
            item.className = `flex cursor-pointer items-center justify-between gap-2 border-b border-[#D6E8F8]/50 px-3.5 py-2 text-xs transition last:border-b-0 ${isSelected ? 'bg-[#E6F2FC] font-extrabold text-[#0B4A8B]' : 'text-[#0A2240] hover:bg-[#F2F8FD]'}`;

            const labelSpan = document.createElement('span');
            labelSpan.className = 'truncate font-semibold';
            labelSpan.textContent = po.base_label;

            const metaSpan = document.createElement('span');
            metaSpan.className = 'flex shrink-0 items-center gap-1.5';

            if (po.has_unpaid) {
                const unpaidSpan = document.createElement('span');
                unpaidSpan.className = 'shrink-0 rounded-md border border-[#9BCBEF] bg-[#E6F2FC] px-2 py-0.5 text-[10px] font-bold text-[#1274D8]';
                unpaidSpan.textContent = 'Ada Tagihan Belum Bayar';
                metaSpan.appendChild(unpaidSpan);
            }

            if (isSelected) {
                const checkSpan = document.createElement('span');
                checkSpan.className = 'text-xs font-extrabold text-[#1274D8]';
                checkSpan.textContent = '✓';
                metaSpan.appendChild(checkSpan);
            }

            item.append(labelSpan, metaSpan);
            item.addEventListener('mousedown', (e) => {
                e.preventDefault();
                selectPasienOption(po);
            });
        }

        menuEl.appendChild(item);
    });
}

function setFieldError(inputId, errId, message) {
    const targetId = inputId === 'f-pasien' ? 'f-pasien-combo' : inputId;
    const inp = document.getElementById(targetId);
    const err = document.getElementById(errId);
    if (!inp || !err) return;
    if (message) {
        inp.classList.add('!border-red-500', '!ring-2', '!ring-red-500/20');
        err.textContent = message;
        err.classList.remove('hidden');
    } else {
        inp.classList.remove('!border-red-500', '!ring-2', '!ring-red-500/20');
        err.textContent = '';
        err.classList.add('hidden');
    }
}

function clearFormErrors() {
    setFieldError('f-pasien', 'err-f-pasien', '');
    setFieldError('f-dokter', 'err-f-dokter', '');
    setFieldError('f-tgl', 'err-f-tgl', '');
    setFieldError('f-jam', 'err-f-jam', '');
}

function getFormSnapshot() {
    const f = document.getElementById('form-jadwal');
    return JSON.stringify({
        id_pasien: String(f.id_pasien.value || ''),
        id_dokter: String(f.id_dokter.value || ''),
        tanggal_kunjungan: String(f.tanggal_kunjungan.value || ''),
        jam_kunjungan: String(f.jam_kunjungan.value || ''),
    });
}

function syncEditSubmitButton() {
    const submitBtn = document.getElementById('form-submit');
    const editIdVal = document.getElementById('f-edit-id').value;
    if (!editIdVal || !initialEditState) {
        submitBtn.disabled = false;
        return;
    }
    submitBtn.disabled = (getFormSnapshot() === initialEditState);
}

function modeForm(r) {
    const f = document.getElementById('form-jadwal');
    f.action = r ? r.url : storeUrl;
    document.getElementById('spoof').innerHTML = r ? '<input type="hidden" name="_method" value="PUT">' : '';
    document.getElementById('f-edit-id').value = r ? r.id : '';
    document.getElementById('form-judul').textContent = r ? 'Edit Jadwal Pasien' : 'Tambah Jadwal Antrian Baru';
    document.getElementById('form-submit').textContent = r ? 'Simpan Perubahan Jadwal' : 'Simpan Antrian Sekarang';
    document.getElementById('f-kode').value = r ? r.kode : nextKode;
}

function bukaForm(id, defaultTanggal = null) {
    const f = document.getElementById('form-jadwal'), r = id ? rows[id] : null;
    const menuEl = document.getElementById('f-pasien-menu');
    if (menuEl) menuEl.classList.add('hidden');
    clearFormErrors();
    modeForm(r);
    if (r) {
        selectPasienOption(getPasienById(r.pasien_id));
        f.tanggal_kunjungan.value = r.tanggal;
        f.jam_kunjungan.value = r.jam;
        f.id_dokter.value = r.dokter_id;
        initialEditState = JSON.stringify({
            id_pasien: String(r.pasien_id || ''),
            id_dokter: String(r.dokter_id || ''),
            tanggal_kunjungan: String(r.tanggal || ''),
            jam_kunjungan: String(r.jam || ''),
        });
    } else {
        selectPasienOption(null);
        f.id_dokter.value = '';
        f.jam_kunjungan.value = '';
        if (defaultTanggal) {
            f.tanggal_kunjungan.value = defaultTanggal;
        }
        initialEditState = null;
    }
    syncEditSubmitButton();
    document.getElementById('dlg-form').showModal();
}

function bukaHapus(id) {
    const r = rows[id];
    document.getElementById('form-hapus').action = r.url;
    document.getElementById('hapus-teks').textContent = `Apakah Anda yakin ingin menghapus jadwal ${r.nama} pada ${r.tanggal}, ${r.jam}? Tindakan ini tidak dapat dibatalkan.`;
    document.getElementById('dlg-hapus').showModal();
}

(() => {
    const f = document.getElementById('form-jadwal');
    const comboInp = document.getElementById('f-pasien-combo');
    const toggleBtn = document.getElementById('f-pasien-toggle');
    const menuEl = document.getElementById('f-pasien-menu');
    const wrapEl = document.getElementById('f-pasien-wrap');
    const hiddenInp = document.getElementById('f-pasien');

    if (comboInp && menuEl) {
        if (hiddenInp && hiddenInp.value) {
            const initPo = getPasienById(hiddenInp.value);
            if (initPo) comboInp.value = initPo.base_label;
        }

        const openMenu = () => {
            const curPo = getPasienById(hiddenInp.value);
            const q = (curPo && comboInp.value.trim() === curPo.base_label) ? '' : comboInp.value;
            renderPasienMenu(q);
            menuEl.classList.remove('hidden');
        };

        comboInp.addEventListener('focus', openMenu);
        comboInp.addEventListener('click', openMenu);

        comboInp.addEventListener('input', () => {
            const val = comboInp.value.trim();
            if (!val) {
                hiddenInp.value = '';
                syncEditSubmitButton();
            } else {
                const curPo = getPasienById(hiddenInp.value);
                if (curPo && val !== curPo.base_label) {
                    hiddenInp.value = '';
                    syncEditSubmitButton();
                }
            }
            renderPasienMenu(val);
            menuEl.classList.remove('hidden');
        });

        comboInp.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                menuEl.classList.add('hidden');
            } else if (e.key === 'Enter' && !menuEl.classList.contains('hidden')) {
                const editIdVal = String(document.getElementById('f-edit-id').value || '');
                const q = comboInp.value.trim().toLowerCase();
                const matches = pasienOptions.filter(po => {
                    const isBusy = po.active_jadwal_id !== '' && po.active_jadwal_id !== editIdVal;
                    return !isBusy && (!q || po.search.includes(q));
                });
                if (matches.length === 1) {
                    e.preventDefault();
                    selectPasienOption(matches[0]);
                }
            }
        });

        if (toggleBtn) {
            toggleBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                if (menuEl.classList.contains('hidden')) {
                    comboInp.focus();
                    openMenu();
                } else {
                    menuEl.classList.add('hidden');
                }
            });
        }

        document.getElementById('dlg-form').addEventListener('mousedown', (e) => {
            if (wrapEl && !wrapEl.contains(e.target)) {
                menuEl.classList.add('hidden');
                const curPo = getPasienById(hiddenInp.value);
                comboInp.value = curPo ? curPo.base_label : '';
            }
        });
    }

    const fields = [
        { id: 'f-pasien', focusId: 'f-pasien-combo', err: 'err-f-pasien', msg: 'Silakan pilih pasien terlebih dahulu.' },
        { id: 'f-dokter', focusId: 'f-dokter', err: 'err-f-dokter', msg: 'Silakan pilih perawat pemeriksa terlebih dahulu.' },
        { id: 'f-tgl', focusId: 'f-tgl', err: 'err-f-tgl', msg: 'Tanggal kunjungan wajib diisi.' },
        { id: 'f-jam', focusId: 'f-jam', err: 'err-f-jam', msg: 'Waktu kunjungan wajib diisi.' },
    ];

    fields.forEach(({ id, err }) => {
        const el = document.getElementById(id);
        if (!el) return;
        ['input', 'change'].forEach(evt => el.addEventListener(evt, () => {
            if (el.value) {
                setFieldError(id, err, '');
            }
            syncEditSubmitButton();
        }));
    });

    f.addEventListener('submit', (e) => {
        let firstInvalid = null;
        fields.forEach(({ id, focusId, err, msg }) => {
            const el = document.getElementById(id);
            if (!el.value || !String(el.value).trim()) {
                setFieldError(id, err, msg);
                if (!firstInvalid) firstInvalid = document.getElementById(focusId);
            }
        });
        if (firstInvalid) {
            e.preventDefault();
            firstInvalid.focus();
        }
    });
})();

@if ($errors->any())
    @if ($editId && isset($rows[$editId]))
    (() => {
        const r = rows[{{ (int) $editId }}];
        modeForm(r);
        selectPasienOption(getPasienById(r.pasien_id));
        initialEditState = JSON.stringify({
            id_pasien: String(r.pasien_id || ''),
            id_dokter: String(r.dokter_id || ''),
            tanggal_kunjungan: String(r.tanggal || ''),
            jam_kunjungan: String(r.jam || ''),
        });
        syncEditSubmitButton();
    })();
    @endif
    document.getElementById('dlg-form').showModal();
    setTimeout(() => {
        const firstErrInput = document.querySelector('#form-jadwal .\\!border-red-500');
        if (firstErrInput) firstErrInput.focus();
    }, 60);
@endif
</script>
@endsection
