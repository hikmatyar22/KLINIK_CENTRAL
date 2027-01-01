@extends('layouts.app')
@section('title', 'Detail Kunjungan')
@section('subtitle', 'Rincian pemeriksaan medis, odontogram, dan tindakan perawatan pasien')
@if ($errors->any())
    @section('skip_error_popup', '1')
@endif
@section('content')
@php
    $t = $c->transaksi;
    $isDokter = auth('dokter')->check();
@endphp

@include('kunjungan.info', ['kembali' => $kembali])

<div class="overflow-hidden rounded-2xl border border-[#C4DFF5] border-t-[3px] border-t-[#1274D8] bg-white shadow-xs">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#C4DFF5] bg-gradient-to-r from-[#E6F2FC] via-[#F2F8FD] to-[#E6F2FC]/80 px-5 py-4">
        <div class="flex items-center gap-3">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#0E71D4] to-[#0BA4C5] text-white shadow-2xs">
                <x-icon name="wallet" class="size-5" />
            </span>
            <div>
                <h2 class="text-sm font-extrabold text-[#0A2240]">{{ $isDokter ? 'Daftar Tindakan & Deskripsi Detail' : 'Rincian Tindakan & Biaya Kunjungan' }}</h2>
                <p class="text-xs font-medium text-[#4B6884]">Rincian tindakan perawatan gigi yang dilakukan pada kunjungan ini</p>
            </div>
        </div>
        @unless ($isDokter)
            @if ($t && $t->status_pembayaran === 'lunas')
                <span class="badge badge-solid shadow-2xs">Lunas{{ $t->metode_pembayaran ? ' · '.ucfirst($t->metode_pembayaran) : '' }}</span>
            @elseif ($t)
                <span class="badge badge-info !bg-white shadow-2xs">Belum Bayar &middot; {{ $t->kode }}</span>
            @else
                <span class="badge badge-info !bg-white shadow-2xs">Belum Bayar</span>
            @endif
        @endunless
    </div>

    <div class="overflow-x-auto">
    <table class="table-x">
        <thead>
            <tr>
                <th>Tindakan</th>
                <th>Deskripsi Detail (Catatan Perawat)</th>
                @unless ($isDokter)
                    <th>Harga</th>
                @endunless
            </tr>
        </thead>
        <tbody>
        @foreach ($c->detailTindakan as $d)
            <tr>
                <td>
                    @if ($d->tindakan?->kategori)
                        <div class="text-[11px] font-semibold text-[#4B6884]">{{ $d->tindakan->kategori }}</div>
                    @endif
                    <div class="font-bold text-[#0A2240]">{{ $d->nama_tindakan }}@if ($d->isCustom()) <span class="badge badge-info ml-1">Custom</span>@endif</div>
                </td>
                <td class="text-[#0D3562]">{{ $d->deskripsi ?: '-' }}</td>
                @unless ($isDokter)
                    <td class="font-extrabold {{ $d->harga === null ? 'text-[#1274D8] italic' : 'text-[#0A2240]' }} tabular-nums">{{ $d->harga_rupiah }}</td>
                @endunless
            </tr>
        @endforeach
        @unless ($isDokter)
            @php
                $totalHitung = $t ? (int) $t->total_harga : $c->totalHarga();
                $adaHargaKosong = $c->detailTindakan->contains(fn ($item) => $item->harga === null);
            @endphp
            <tr class="bg-[#EDF6FD]/80">
                <td colspan="2" class="text-right font-extrabold text-[#0A2240]">
                    Total Tagihan{{ ($adaHargaKosong && $totalHitung > 0 && (! $t || $t->status_pembayaran !== 'lunas')) ? ' Sementara' : '' }}
                </td>
                <td class="text-base font-extrabold text-[#1274D8] tabular-nums">
                    @if ($t)
                        <div>{{ $t->total_rupiah }}</div>
                        @if ($t->status_pembayaran !== 'lunas' && $adaHargaKosong)
                            <div class="mt-0.5 text-[11px] font-semibold text-red-700">Ada tindakan baru belum diberi harga</div>
                        @endif
                    @elseif ($totalHitung > 0)
                        Rp {{ number_format($totalHitung, 0, ',', '.') }}
                    @else
                        Belum diisi admin
                    @endif
                </td>
            </tr>
        @endunless
        </tbody>
    </table>
    </div>

    @if ($isDokter && (int) $c->id_dokter === (int) auth('dokter')->id())
        <div class="flex justify-end border-t border-[#D6E8F8] bg-[#EDF6FD]/60 px-5 py-3.5">
            <a href="{{ route('dokter.rekam-medis.edit', $c) }}" class="btn btn-primary rounded-xl">Edit Rekam Medis</a>
        </div>
    @elseif (! $isDokter)
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#D6E8F8] bg-[#EDF6FD]/60 px-5 py-3.5 text-sm">
            <p class="text-xs font-medium text-[#4B6884]">
                <span class="font-extrabold text-[#0A2240]">Status Pembayaran:</span>
                @if ($t && $t->status_pembayaran === 'lunas')
                    <span class="badge badge-solid ml-1">Lunas{{ $t->metode_pembayaran ? ' ('.ucfirst($t->metode_pembayaran).')' : '' }}</span>
                    <span class="ml-1 text-xs font-semibold text-[#4B6884] tabular-nums">— Inv. {{ $t->kode }}</span>
                @elseif ($t)
                    <span class="badge badge-info ml-1">Belum Bayar</span>
                    @if ($adaHargaKosong)
                        <span class="ml-1 text-xs font-semibold text-red-700 tabular-nums">— Inv. {{ $t->kode }} (Ada tindakan baru belum diberi harga)</span>
                    @else
                        <span class="ml-1 text-xs font-semibold text-[#4B6884] tabular-nums">— Inv. {{ $t->kode }} (Tagihan Tercatat)</span>
                    @endif
                @else
                    <span class="badge badge-info ml-1">Belum Bayar</span>
                    <span class="ml-1 text-xs font-medium text-[#4B6884]">— Harga &amp; tagihan belum dicatat admin</span>
                @endif
            </p>
            <button type="button" onclick="bukaModalPembayaran()" class="btn btn-primary rounded-xl px-4 font-bold">
                <x-icon name="wallet" class="size-4" />
                <span>{{ ($t && $t->status_pembayaran !== 'lunas') ? ($adaHargaKosong ? 'Isi Harga & Lunasi' : 'Lunasi / Ubah Tagihan') : (! $t ? 'Isi Harga & Pembayaran' : 'Kelola Harga & Pembayaran') }}</span>
            </button>
        </div>
    @endif
</div>

@unless ($isDokter)
    @include('kunjungan.modal-pembayaran', ['c' => $c, 'autoOpenModal' => $autoOpenModal ?? false])
@endunless
@endsection
