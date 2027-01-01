@extends('layouts.app')
@section('title', 'Edit Data Pasien — '.$pasien->nama_pasien)
@section('subtitle', 'Perbarui informasi identitas dan kontak pasien')
@section('content')
<form method="POST" action="{{ route('admin.pasien.update', $pasien) }}" class="overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white shadow-xs">
    @csrf @method('PUT')
    <div class="bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-7 py-6 text-white">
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
                        Edit Data Pasien
                    </span>
                </div>
                <div class="mt-1 font-mono text-sm font-semibold tracking-widest text-[#D4F0FB]">{{ $pasien->kode_pasien }}</div>
            </div>
        </div>
    </div>

    <div class="grid gap-8 p-7 sm:grid-cols-2">
        <div>
            <h3 class="border-b border-[#D6E8F8] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Identitas Pribadi</h3>
            <div class="mt-4 space-y-3.5">
                <div class="flex items-start gap-3">
                    <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] font-mono text-xs font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">#</span>
                    <div class="flex-1">
                        <label class="label !text-[11px] uppercase tracking-wider">ID Pasien</label>
                        <input class="input bg-[#F2F8FD] font-mono font-bold text-[#0A5AA8]" value="{{ $pasien->kode_pasien }}" readonly>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="users" class="size-4" /></span>
                    <div class="flex-1">
                        <label class="label !text-[11px] uppercase tracking-wider" for="nama_pasien">Nama Lengkap</label>
                        <input id="nama_pasien" name="nama_pasien" class="input font-semibold" value="{{ old('nama_pasien', $pasien->nama_pasien) }}" required>
                        @error('nama_pasien')<p class="err">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="calendar" class="size-4" /></span>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <label class="label !text-[11px] uppercase tracking-wider" for="tanggal_lahir">Tanggal Lahir</label>
                            <span id="usia" class="text-[11px] font-extrabold text-[#1274D8]"></span>
                        </div>
                        <input id="tanggal_lahir" type="date" name="tanggal_lahir" class="input font-semibold" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir->format('Y-m-d')) }}" required>
                        @error('tanggal_lahir')<p class="err">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="users" class="size-4" /></span>
                    <div class="flex-1">
                        <label class="label !text-[11px] uppercase tracking-wider" for="jenis_kelamin">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="input font-semibold" required>
                            <option value="L" @selected(old('jenis_kelamin', $pasien->jenis_kelamin) === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $pasien->jenis_kelamin) === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<p class="err">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]"><x-icon name="clipboard" class="size-4" /></span>
                    <div class="flex-1">
                        <label class="label !text-[11px] uppercase tracking-wider" for="pekerjaan">Pekerjaan</label>
                        <input id="pekerjaan" name="pekerjaan" class="input font-semibold" value="{{ old('pekerjaan', $pasien->pekerjaan) }}">
                        @error('pekerjaan')<p class="err">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div>
            <h3 class="border-b border-[#D6E8F8] pb-2.5 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">Informasi Kontak &amp; Domisili</h3>
            <div class="mt-4 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="mt-6 flex size-8 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]">
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                    </span>
                    <div class="flex-1">
                        <label class="label !text-[11px] uppercase tracking-wider" for="no_handphone">No. Handphone</label>
                        <input id="no_handphone" name="no_handphone" class="input font-semibold tabular-nums" value="{{ old('no_handphone', $pasien->no_handphone) }}" required>
                        @error('no_handphone')<p class="err">{{ $message }}</p>@enderror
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
                        <label class="label !text-[11px] uppercase tracking-wider" for="alamat">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="5" class="input font-semibold" required>{{ old('alamat', $pasien->alamat) }}</textarea>
                        @error('alamat')<p class="err">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2.5 border-t border-[#D6E8F8] bg-[#F2F8FD]/60 px-7 py-4">
        <a href="{{ route('admin.pasien.index') }}" class="btn">Batal</a>
        <button class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
<script>
    const tgl = document.getElementById('tanggal_lahir'), usia = document.getElementById('usia');
    const hitung = () => {
        if (!tgl.value) return usia.textContent = '';
        const l = new Date(tgl.value), n = new Date();
        let u = n.getFullYear() - l.getFullYear();
        if (n < new Date(n.getFullYear(), l.getMonth(), l.getDate())) u--;
        usia.textContent = u >= 0 ? `(${u} Tahun)` : '';
    };
    tgl.addEventListener('input', hitung); hitung();
</script>
@endsection
