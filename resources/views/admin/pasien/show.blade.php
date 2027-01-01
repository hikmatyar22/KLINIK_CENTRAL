@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('subtitle', 'Informasi identitas dan kontak pasien terdaftar')
@section('content')
<div class="overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white shadow-xs">
    <div class="bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-5 text-white xl:px-7 xl:py-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="flex size-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/30">
                    <svg class="size-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-extrabold tracking-wide text-white uppercase sm:text-2xl">{{ $pasien->nama_pasien }}</h2>
                        <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                            Terdaftar
                        </span>
                    </div>
                    <div class="mt-1 font-mono text-sm font-semibold tracking-widest text-[#D4F0FB]">{{ $pasien->kode_pasien }}</div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.pasien.edit', $pasien) }}"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-[#EDF6FD] px-3.5 py-2 text-xs font-extrabold text-[#0B4A8B] shadow-xs ring-1 ring-[#7CE7F7]/50 transition hover:bg-white">
                    <x-icon name="pencil" class="size-3.5 text-[#1274D8]" />
                    <span>Edit Data Pasien</span>
                </a>
                <button type="button" onclick="document.getElementById('dlg-hapus-pasien').showModal()"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-red-600 px-3.5 py-2 text-xs font-extrabold text-white shadow-xs ring-1 ring-white/20 transition hover:bg-red-700">
                    <x-icon name="trash" class="size-3.5" />
                    <span>Hapus Pasien</span>
                </button>
            </div>
        </div>
    </div>

    <div class="grid gap-6 p-5 sm:grid-cols-2 xl:gap-8 xl:p-7">
        <div>
            <h3 class="border-b border-[#D6E8F8] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Identitas Pribadi</h3>
            <div class="mt-4 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] font-mono text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">#</span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">ID Pasien</div>
                        <div class="mt-0.5 text-sm font-extrabold text-ink tabular-nums">{{ $pasien->kode_pasien }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="users" class="size-4" /></span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Nama Lengkap</div>
                        <div class="mt-0.5 text-sm font-extrabold text-ink">{{ $pasien->nama_pasien }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="calendar" class="size-4" /></span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Tanggal Lahir</div>
                        <div class="mt-0.5 text-sm font-extrabold text-ink tabular-nums">{{ $pasien->tanggal_lahir->format('d/m/Y') }} ({{ $pasien->usia }} Tahun)</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="users" class="size-4" /></span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Jenis Kelamin</div>
                        <div class="mt-0.5 text-sm font-extrabold text-ink">{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="clipboard" class="size-4" /></span>
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Pekerjaan</div>
                        <div class="mt-0.5 text-sm font-extrabold text-ink">{{ $pasien->pekerjaan ?: '-' }}</div>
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
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">No. Handphone</div>
                        <div class="mt-0.5 text-sm font-extrabold text-ink tabular-nums">{{ $pasien->no_handphone }}</div>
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
                        <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Alamat Lengkap</div>
                        <div class="mt-0.5 text-sm leading-relaxed font-extrabold text-ink italic">{{ $pasien->alamat }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-7 py-4">
        <a href="{{ route('admin.pasien.index') }}" class="btn">
            Tutup Detail
        </a>
    </div>
</div>

<dialog id="dlg-hapus-pasien" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-md overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 shadow-2xl backdrop:bg-[#0A2240]/55 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <form method="POST" action="{{ route('admin.pasien.destroy', $pasien) }}">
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
                <div class="text-sm font-extrabold text-[#0A2240]">{{ $pasien->nama_pasien }} ({{ $pasien->kode_pasien }})</div>
                <div class="mt-1 font-medium text-[#4B6884]">Pasien yang sudah memiliki riwayat kunjungan medis atau jadwal aktif otomatis dilindungi oleh sistem.</div>
            </div>
        </div>
        <div class="flex justify-end gap-2 border-t border-[#D6E8F8] bg-[#F2F8FD]/70 px-6 py-4">
            <button type="button" class="btn flex-1" onclick="this.closest('dialog').close()">Batal</button>
            <button class="btn btn-danger flex-1 font-bold">Ya, Hapus Pasien</button>
        </div>
    </form>
</dialog>
@endsection
