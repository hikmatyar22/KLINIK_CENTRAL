@extends('layouts.app')
@section('title', 'Data Pasien')
@section('subtitle', 'Database identitas dan informasi medis dasar pasien klinik')
@section('content')
@php
    $hasFilter = $q !== '' || ($gender ?? '') !== '';
    $pasienMap = $pasien->getCollection()->mapWithKeys(fn ($p) => [
        $p->id_pasien => [
            'id' => $p->id_pasien,
            'kode' => $p->kode_pasien,
            'nama' => $p->nama_pasien,
            'tgl_lahir' => $p->tanggal_lahir->format('d/m/Y').' ('.$p->usia.' Tahun)',
            'gender' => $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'pekerjaan' => $p->pekerjaan ?: '-',
            'hp' => $p->no_handphone,
            'alamat' => $p->alamat,
        ],
    ]);
@endphp

<div class="card mb-4 p-4">
    <div class="mb-2.5 flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <x-icon name="search" class="size-4 text-brand" />
            <span class="text-xs font-extrabold uppercase tracking-wider text-brand">Filter &amp; Pencarian Pasien</span>
        </div>
    </div>
    <form method="GET" action="{{ route('dokter.pasien.index') }}" class="grid grid-cols-1 items-center gap-2.5 sm:grid-cols-12">
        <div class="relative min-w-0 sm:col-span-7 lg:col-span-6">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-muted">
                <x-icon name="search" class="size-4" />
            </span>
            <input type="text" name="q" value="{{ $q }}" placeholder="Ketik nama pasien, ID (CD-2026-001), No. HP, atau alamat..." class="input pl-10">
        </div>
        <div class="sm:col-span-5 lg:col-span-3">
            <select name="gender" class="input font-medium" aria-label="Filter jenis kelamin" onchange="this.form.submit()">
                <option value="">Semua Jenis Kelamin</option>
                <option value="L" @selected(($gender ?? '') === 'L')>Laki-laki</option>
                <option value="P" @selected(($gender ?? '') === 'P')>Perempuan</option>
            </select>
        </div>
        <div class="flex items-center gap-2 sm:col-span-12 lg:col-span-3 lg:justify-end">
            <button class="btn btn-primary flex-1 sm:flex-none">
                <x-icon name="search" class="size-4" />
                <span>Cari</span>
            </button>
            @if ($hasFilter)
                <a href="{{ route('dokter.pasien.index') }}" class="btn">Reset</a>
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
                <x-icon name="users" class="size-5" />
            </span>
            <div>
                <h3 class="text-sm font-extrabold text-[#0A2240]">Daftar Pasien Terdaftar</h3>
                <p class="text-xs font-medium text-[#4B6884]">Data identitas dan informasi kontak pasien terdaftar di Central Dental Care</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#9BCBEF] bg-white px-3 py-1 text-xs font-bold text-[#0A5AA8] shadow-2xs">
            <x-icon name="users" class="size-3.5 text-[#1274D8]" />
            <span>Total {{ $pasien->total() }} Pasien</span>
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
                    <th class="w-28 text-center md:w-36">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pasien as $p)
                @php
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
                    <td class="whitespace-nowrap font-semibold text-[#0A2240] tabular-nums">{{ $p->no_handphone }}</td>
                    <td class="whitespace-nowrap text-[#0D3562]">{{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td class="whitespace-nowrap text-center">
                        <button type="button"
                                onclick="bukaDetailPasien({{ $p->id_pasien }})"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-[#C4DFF5] bg-white px-2.5 py-1.5 text-xs font-bold text-[#0D3562] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC] hover:text-[#0A5AA8] md:px-3.5"
                                aria-label="Lihat detail {{ $p->nama_pasien }}">
                            <x-icon name="eye" class="size-3.5 text-[#1274D8]" />
                            <span>Detail</span>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-12 text-center">
                        <div class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                            <x-icon name="users" class="size-6" />
                        </div>
                        <div class="mt-3 text-sm font-bold text-[#0A2240]">Data pasien tidak ditemukan</div>
                        <p class="mt-0.5 text-xs text-[#4B6884]">Tidak ada data pasien yang sesuai dengan pencarian atau filter jenis kelamin.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($pasien->total() > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-5 py-3.5">
            <div class="text-xs font-medium text-[#4B6884]">
                Menampilkan <strong class="font-extrabold text-[#0A2240]">{{ $pasien->firstItem() }}&ndash;{{ $pasien->lastItem() }}</strong>
                dari <strong class="font-extrabold text-[#0A2240]">{{ $pasien->total() }}</strong> pasien
            </div>

            @if ($pasien->hasPages())
                <div class="flex flex-wrap items-center gap-1.5">
                    @if ($pasien->onFirstPage())
                        <span class="inline-flex cursor-not-allowed items-center gap-1 rounded-xl border border-[#C4DFF5] bg-white/60 px-3 py-1.5 text-xs font-bold text-[#96B0C7]">
                            &laquo; Sebelumnya
                        </span>
                    @else
                        <a href="{{ $pasien->previousPageUrl() }}"
                           class="inline-flex items-center gap-1 rounded-xl border border-[#9BCBEF] bg-white px-3 py-1.5 text-xs font-bold text-[#0A5AA8] shadow-2xs transition hover:border-[#0BA4C5] hover:bg-[#E6F2FC]">
                            &laquo; Sebelumnya
                        </a>
                    @endif

                    @foreach ($pasien->getUrlRange(max(1, $pasien->currentPage() - 2), min($pasien->lastPage(), $pasien->currentPage() + 2)) as $page => $url)
                        @if ($page === $pasien->currentPage())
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

                    @if ($pasien->hasMorePages())
                        <a href="{{ $pasien->nextPageUrl() }}"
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

<dialog id="dlg-detail-pasien" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-3xl overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 text-[#0A2240] shadow-2xl focus:outline-none backdrop:bg-[#0A2240]/55 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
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
                        Terdaftar
                    </span>
                </div>
                <div id="dp-kode-top" class="mt-1 font-mono text-sm font-semibold tracking-widest text-[#D4F0FB]">-</div>
            </div>
        </div>
    </div>

    <div class="grid max-h-[68dvh] gap-6 overflow-y-auto p-5 sm:grid-cols-2 sm:gap-8 sm:p-7">
        <div>
            <h3 class="border-b border-[#D6E8F8] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Identitas Pribadi</h3>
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
                        <x-icon name="users" class="size-4" />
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
            <h3 class="border-b border-[#D6E8F8] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Informasi Kontak &amp; Domisili</h3>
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
                        <div id="dp-alamat" class="mt-0.5 text-sm leading-relaxed font-extrabold text-[#0A2240] italic">-</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-7 py-4">
        <button type="button" onclick="document.getElementById('dlg-detail-pasien').close()"
                class="btn">
            Tutup Detail
        </button>
    </div>
</dialog>

<script>
const pasienData = @json($pasienMap);
const dlgDetail = document.getElementById('dlg-detail-pasien');

if (dlgDetail) {
    dlgDetail.addEventListener('click', e => {
        if (e.target === dlgDetail) dlgDetail.close();
    });
}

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
</script>
@endsection
