@php
    $berkategori = $tindakanList->whereNotNull('kategori')->groupBy('kategori');
    $tanpaKategori = $tindakanList->whereNull('kategori');
    $isLocked = !empty($sudahLunas);
@endphp
<div data-row class="grid gap-2 sm:grid-cols-[1fr_1fr_auto] sm:items-start">
    @if (!empty($row['id_detail']))<input type="hidden" name="tindakan[{{ $i }}][id_detail]" value="{{ $row['id_detail'] }}">@endif
    <div class="space-y-1.5">
        @if ($isLocked)
            <input type="hidden" name="tindakan[{{ $i }}][id]" value="{{ $row['id'] ?? '' }}">
            @if (($row['id'] ?? '') === 'custom')
                <input type="hidden" name="tindakan[{{ $i }}][nama]" value="{{ $row['nama'] ?? '' }}">
            @endif
        @endif
        <select @unless($isLocked) name="tindakan[{{ $i }}][id]" @endunless
                class="input w-full {{ $isLocked ? 'cursor-not-allowed bg-[#F2F8FD] opacity-65' : '' }}"
                aria-label="Tindakan"
                @disabled($isLocked)
                data-req>
            <option value="">-- Pilih tindakan --</option>
            @foreach ($berkategori as $kategori => $items)
                <optgroup label="{{ $kategori }}">
                    @foreach ($items as $t)
                        <option value="{{ $t->id_tindakan }}" @selected((string) ($row['id'] ?? '') === (string) $t->id_tindakan)>{{ $t->nama_tindakan }}</option>
                    @endforeach
                </optgroup>
            @endforeach
            @foreach ($tanpaKategori as $t)
                <option value="{{ $t->id_tindakan }}" @selected((string) ($row['id'] ?? '') === (string) $t->id_tindakan)>{{ $t->nama_tindakan }}</option>
            @endforeach
            <option value="custom" @selected(($row['id'] ?? '') === 'custom')>Tindakan Lainnya (Custom)</option>
        </select>
        <input data-nama
               @unless($isLocked) name="tindakan[{{ $i }}][nama]" @endunless
               value="{{ $row['nama'] ?? '' }}"
               class="input w-full {{ $isLocked ? 'cursor-not-allowed bg-[#F2F8FD] opacity-65' : '' }}"
               placeholder="Ketik nama tindakan lainnya"
               aria-label="Nama tindakan custom"
               @disabled($isLocked)
               hidden>
    </div>
    <div>
        <input type="text" name="tindakan[{{ $i }}][deskripsi]" value="{{ $row['deskripsi'] ?? '' }}" class="input w-full" placeholder="Opsional: catatan detail tindakan (mis. obat, kondisi, bahan)..." aria-label="Deskripsi detail tindakan (opsional)">
    </div>
    <button type="button"
            data-hapus
            @disabled($isLocked)
            class="btn btn-danger {{ $isLocked ? 'cursor-not-allowed opacity-45' : '' }}"
            title="{{ $isLocked ? 'Tindakan tidak dapat dihapus karena tagihan sudah lunas' : 'Hapus baris tindakan' }}"
            aria-label="Hapus tindakan"><x-icon name="x" class="size-4 stroke-[2.2]" /></button>
</div>
