@php
    $p = $c->rekamMedis->pasien;
    $t = $c->transaksi;
    $sudahAdaTransaksi = $t !== null;
    $sudahLunas = $t && $t->status_pembayaran === 'lunas';
    $st = $sudahLunas ? 'lunas' : old('status_pembayaran', $t?->status_pembayaran ?? 'lunas');
    $mt = old('metode_pembayaran', $t?->metode_pembayaran);
    $permukaan = $c->permukaan_terpilih;
    $ringkasGigi = collect($permukaan)->map(fn ($sisi, $g) => 'Gigi '.$g.' ('.implode(', ', $sisi).')')->implode(' · ');
    $autoOpen = ($autoOpenModal ?? false) || request()->boolean('pembayaran') || $errors->any();
@endphp

<dialog id="dlg-pembayaran" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-4xl overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 text-[#0A2240] shadow-2xl focus:outline-none backdrop:bg-slate-900/50 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <form
        method="POST"
        action="{{ route('admin.rekam-medis.biaya', $c) }}"
        id="form-pembayaran"
        data-sudah-lunas="{{ $sudahLunas ? '1' : '0' }}"
        data-sudah-transaksi="{{ $sudahAdaTransaksi ? '1' : '0' }}"
        data-inline-errors
        novalidate
    >
        @csrf

        <div class="relative bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-4 text-white sm:px-7 sm:py-5">
            <button type="button" onclick="tutupModalPembayaran()"
                    class="absolute top-5 right-5 inline-flex size-9 cursor-pointer items-center justify-center rounded-xl bg-white/15 text-white transition hover:bg-white/25 focus:outline-none"
                    aria-label="Tutup pop-up pembayaran">
                <x-icon name="x" class="size-4.5 stroke-[2.2]" />
            </button>

            <div class="flex items-center gap-4 pr-10">
                <div class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-white ring-1 ring-white/30 backdrop-blur-xs">
                    <x-icon name="wallet" class="size-7" />
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-lg font-extrabold tracking-wide text-white uppercase sm:text-xl">{{ $p->nama_pasien }}</h2>
                        @if ($sudahLunas)
                            <span class="rounded-full bg-[#F0FDF4] px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-[#15803D] shadow-2xs ring-1 ring-white/50">
                                Invoice {{ $t->kode }} &middot; Lunas
                            </span>
                        @elseif ($t)
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                                Invoice {{ $t->kode }} &middot; Belum Bayar
                            </span>
                        @else
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                                Belum Bayar
                            </span>
                        @endif
                    </div>
                    <div class="mt-1 flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-xs font-medium text-[#D4F0FB]">
                        <span class="font-mono font-bold text-white">{{ $p->kode_pasien }}</span>
                        <span>&middot;</span>
                        <span>{{ $c->tanggal_periksa->copy()->locale('id')->translatedFormat('d F Y') }}</span>
                        <span>&middot;</span>
                        <span>{{ $c->dokter->nama_lengkap ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-h-[70dvh] space-y-5 overflow-y-auto p-5 sm:max-h-[74dvh] sm:space-y-6 sm:p-7">
            <div>
                <h3 class="border-b border-[#C4DFF5] pb-2 text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">
                    Hasil Pemeriksaan Klinis
                </h3>

                <div class="mt-3.5 grid items-stretch gap-3.5 sm:grid-cols-2">
                    <div class="flex h-full flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-3.5">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[11px] font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">1</span>
                            <div class="min-w-0 flex-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Anamnesis / Keluhan Subjektif</div>
                                <div class="mt-1 text-xs leading-relaxed font-semibold text-[#0A2240]">{{ $c->anamnesis }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex h-full flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-3.5">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[11px] font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">2</span>
                            <div class="min-w-0 flex-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Pemeriksaan Objektif</div>
                                <div class="mt-1 text-xs leading-relaxed font-semibold text-[#0A2240]">{{ $c->pemeriksaan_objektif }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex h-full flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-3.5">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[11px] font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">3</span>
                            <div class="min-w-0 flex-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Diagnosa</div>
                                <div class="mt-1 text-xs leading-relaxed font-extrabold text-[#0A2240]">{{ $c->diagnosa }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex h-full flex-col justify-between rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/70 p-3.5">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-lg bg-[#E6F2FC] text-[11px] font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">4</span>
                            <div class="min-w-0 flex-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#4B6884]">Elemen Gigi Ditindaki</div>
                                <div class="mt-1 text-xs leading-relaxed font-extrabold text-[#1274D8]">{{ $ringkasGigi ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#C4DFF5] pb-2">
                    <h3 class="text-xs font-extrabold uppercase tracking-widest text-[#1274D8]">
                        Rincian Tindakan &amp; Biaya Kunjungan
                    </h3>
                    <span class="text-[11px] font-medium text-[#4B6884]">
                        Isi nominal harga tindakan dan pilih metode pembayaran kasir
                    </span>
                </div>

                <div class="mt-3.5 overflow-x-auto rounded-xl border border-[#C4DFF5] bg-white">
                    <table class="table-x">
                        <thead>
                            <tr>
                                <th>Tindakan</th>
                                <th>Deskripsi Detail (Catatan Perawat)</th>
                                <th class="min-w-48 sm:w-64">Harga (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($c->detailTindakan as $d)
                            @php
                                $master = $d->tindakan;
                                $tetap = $d->isHargaTetap();
                                $nilaiAwal = $tetap ? ($d->harga ?? $master->harga) : $d->harga;
                                $nilaiHarga = $tetap ? ($d->harga ?? $master->harga) : old('harga_tindakan.'.$d->id_detail, $d->harga);
                                $errHarga = $errors->first('harga_tindakan.'.$d->id_detail) ?: $errors->first('harga_custom.'.$d->id_detail);
                            @endphp
                            <tr>
                                <td class="align-top">
                                    @if ($master?->kategori)
                                        <div class="text-[11px] font-semibold text-[#4B6884]">{{ $master->kategori }}</div>
                                    @elseif ($d->isCustom())
                                        <div class="text-[11px] font-semibold text-[#4B6884]">Tindakan Lainnya</div>
                                    @endif
                                    <label for="ht-{{ $d->id_detail }}" class="font-bold text-[#0A2240]">{{ $d->nama_tindakan }}</label>
                                    @if ($d->isCustom()) <span class="badge badge-info ml-1">Custom</span>@endif
                                </td>
                                <td class="align-top">
                                    @if ($d->deskripsi)
                                        <div class="text-xs leading-relaxed text-[#0D3562]">{{ $d->deskripsi }}</div>
                                    @else
                                        <span class="text-xs text-[#4B6884]">-</span>
                                    @endif
                                </td>
                                <td class="align-top">
                                    @php
                                        $digitsOnly = ($nilaiHarga !== null && $nilaiHarga !== '')
                                            ? preg_replace('/\D/', '', (string) $nilaiHarga)
                                            : '';
                                        $formattedHarga = $digitsOnly !== ''
                                            ? number_format((int) $digitsOnly, 0, ',', '.')
                                            : '';
                                        $initialDigits = ($nilaiAwal !== null && $nilaiAwal !== '')
                                            ? (string) ((int) $nilaiAwal)
                                            : '';
                                    @endphp
                                    <div class="relative">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex w-10 items-center justify-center text-xs font-extrabold text-[#1274D8]">
                                            Rp
                                        </span>
                                        <input
                                            type="text"
                                            inputmode="numeric"
                                            autocomplete="off"
                                            name="harga_tindakan[{{ $d->id_detail }}]"
                                            id="ht-{{ $d->id_detail }}"
                                            data-harga-input
                                            data-editable="{{ $tetap ? '0' : '1' }}"
                                            data-initial="{{ $initialDigits }}"
                                            class="input rounded-xl pl-10 font-extrabold tabular-nums {{ $tetap ? 'bg-[#EDF6FD] text-[#4B6884]' : 'text-[#0A2240]' }} {{ $errHarga ? '!border-red-500 !bg-red-50/30' : '' }}"
                                            placeholder="Contoh: 250.000"
                                            @if ($tetap) disabled @else required @endif
                                            value="{{ $formattedHarga }}"
                                        >
                                    </div>
                                    @if (! $tetap)
                                        <p id="err-ht-{{ $d->id_detail }}" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errHarga ? '' : 'hidden' }}" role="alert">
                                            <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                                            <span id="err-ht-text-{{ $d->id_detail }}">{{ $errHarga }}</span>
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr class="bg-[#EDF6FD]/80">
                            <td colspan="2" class="text-right font-extrabold text-[#0A2240]">Total Tagihan Kunjungan</td>
                            <td id="total-tagihan" class="text-base font-extrabold text-[#1274D8] tabular-nums">Rp 0</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label !text-[11px] uppercase tracking-wider" for="status_pembayaran">Status Pembayaran</label>
                        @if ($sudahLunas)
                            <input type="hidden" name="status_pembayaran" id="status_pembayaran" value="lunas" data-initial="lunas">
                            <div class="input flex items-center justify-between rounded-xl bg-[#EDF6FD] font-extrabold text-[#0A2240]">
                                <span>Lunas</span>
                                <span class="rounded-md border border-[#9BCBEF] bg-white px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#1274D8]">Terkunci</span>
                            </div>
                            <p class="mt-1.5 text-[11px] font-medium text-[#4B6884]">
                                Status Lunas tidak dapat dikembalikan ke Belum Bayar. Anda tetap dapat mengoreksi harga atau metode pembayaran.
                            </p>
                        @else
                            <select
                                name="status_pembayaran"
                                id="status_pembayaran"
                                data-initial="{{ $t?->status_pembayaran ?? '' }}"
                                class="input rounded-xl font-semibold @error('status_pembayaran') !border-red-500 !bg-red-50/30 @enderror"
                                required
                            >
                                <option value="lunas" @selected($st === 'lunas')>Lunas</option>
                                <option value="belum_bayar" @selected($st === 'belum_bayar')>Belum Bayar</option>
                            </select>
                            <p id="hint-status-bayar" class="mt-1.5 text-[11px] font-medium text-[#4B6884]">
                                {{ $st === 'belum_bayar' ? 'Tagihan akan dicatat sebagai Belum Bayar dan dapat dilunasi kapan saja dari Kunjungan atau Data Keuangan.' : 'Pilih Lunas apabila pasien sudah melakukan pembayaran di kasir.' }}
                            </p>
                        @endif
                    </div>

                    <div>
                        <label class="label !text-[11px] uppercase tracking-wider" for="metode_pembayaran">Metode Pembayaran</label>
                        <select
                            name="metode_pembayaran"
                            id="metode_pembayaran"
                            data-initial="{{ $t?->metode_pembayaran ?? '' }}"
                            class="input rounded-xl font-semibold disabled:cursor-not-allowed disabled:bg-[#EDF6FD] disabled:text-[#7C98B3] disabled:opacity-70 @error('metode_pembayaran') !border-red-500 !bg-red-50/30 @enderror"
                            @disabled(! $sudahLunas && $st === 'belum_bayar')
                            @required($sudahLunas || $st === 'lunas')
                        >
                            <option value="">- Pilih metode pembayaran -</option>
                            <option value="cash" @selected($mt === 'cash')>Cash (Tunai)</option>
                            <option value="transfer" @selected($mt === 'transfer')>Transfer</option>
                        </select>
                        <p id="hint-metode" class="mt-1.5 text-[11px] font-medium text-[#4B6884] {{ (! $sudahLunas && $st === 'belum_bayar') ? '' : 'hidden' }}">
                            Metode pembayaran hanya diisi ketika status diubah menjadi <strong>Lunas</strong>.
                        </p>
                        <p id="err-metode" class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold text-red-600 {{ $errors->has('metode_pembayaran') ? '' : 'hidden' }}" role="alert">
                            <svg class="mt-0.5 size-3.5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                            <span id="err-metode-text">{{ $errors->first('metode_pembayaran') }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-[#C4DFF5] bg-[#EDF6FD] px-7 py-4">
            <button type="button" onclick="tutupModalPembayaran()"
                    class="cursor-pointer rounded-xl border border-[#B6D4EE] bg-white px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-[#0A2240] shadow-2xs transition hover:border-[#1274D8] hover:bg-[#E6F2FC]">
                Batal
            </button>
            <button
                type="submit"
                id="btn-simpan-biaya"
                class="btn btn-primary rounded-xl px-6 py-2.5 text-xs font-extrabold uppercase tracking-wider"
            >
                {{ $sudahLunas ? 'Simpan Perubahan Harga & Pembayaran' : ($st === 'belum_bayar' ? 'Simpan Tagihan (Belum Bayar)' : 'Simpan & Selesaikan Pembayaran') }}
            </button>
        </div>
    </form>
</dialog>

<script>
(() => {
    const dlg = document.getElementById('dlg-pembayaran');
    const form = document.getElementById('form-pembayaran');
    const totalEl = document.getElementById('total-tagihan');
    const statusEl = document.getElementById('status_pembayaran');
    const metodeEl = document.getElementById('metode_pembayaran');
    const hintStatusEl = document.getElementById('hint-status-bayar');
    const hintMetodeEl = document.getElementById('hint-metode');
    const submitBtn = document.getElementById('btn-simpan-biaya');
    const inputs = [...document.querySelectorAll('[data-harga-input]')];
    const editableInputs = inputs.filter(el => el.dataset.editable === '1');
    if (!dlg || !form || !totalEl || !statusEl || !metodeEl || !submitBtn) return;

    const sudahLunas = form.dataset.sudahLunas === '1';
    const sudahTransaksi = form.dataset.sudahTransaksi === '1';

    dlg.addEventListener('click', e => {
        if (e.target === dlg) dlg.close();
    });

    const setInlineErr = (el, boxId, txtId, msg) => {
        const box = document.getElementById(boxId);
        const txt = document.getElementById(txtId);
        if (!box || !txt) return;
        if (msg) {
            txt.textContent = msg;
            box.classList.remove('hidden');
            el.classList.add('!border-red-500', '!bg-red-50/30');
        } else {
            txt.textContent = '';
            box.classList.add('hidden');
            el.classList.remove('!border-red-500', '!bg-red-50/30');
        }
    };

    const rawDigits = str => String(str || '').replace(/\D/g, '');
    const formatRibuan = digits => {
        if (!digits) return '';
        const clean = digits.replace(/^0+(?=\d)/, '');
        return Number(clean).toLocaleString('id-ID');
    };

    const hitungTotal = () => {
        const sum = inputs.reduce((s, el) => s + (parseInt(rawDigits(el.value), 10) || 0), 0);
        totalEl.textContent = 'Rp ' + sum.toLocaleString('id-ID');
    };

    const syncStatusUI = () => {
        const isLunas = sudahLunas || statusEl.value === 'lunas';

        if (!sudahLunas) {
            metodeEl.disabled = !isLunas;
            metodeEl.required = isLunas;
            if (!isLunas) {
                metodeEl.value = '';
                setInlineErr(metodeEl, 'err-metode', 'err-metode-text', '');
            }
            if (hintMetodeEl) {
                hintMetodeEl.classList.toggle('hidden', isLunas);
            }
            if (hintStatusEl) {
                hintStatusEl.textContent = isLunas
                    ? 'Pilih Lunas apabila pasien sudah melakukan pembayaran di kasir.'
                    : 'Tagihan akan dicatat sebagai Belum Bayar dan dapat dilunasi kapan saja dari Kunjungan atau Data Keuangan.';
            }
            submitBtn.textContent = isLunas
                ? 'Simpan & Selesaikan Pembayaran'
                : (sudahTransaksi ? 'Simpan Perubahan Tagihan (Belum Bayar)' : 'Simpan Tagihan (Belum Bayar)');
        }
    };

    const syncSubmitState = () => {
        if (!sudahTransaksi) {
            submitBtn.disabled = false;
            return;
        }
        const statusBerubah = statusEl.value !== (statusEl.dataset.initial || '');
        const metodeBerubah = metodeEl.value !== (metodeEl.dataset.initial || '');
        const hargaBerubah = editableInputs.some(el => rawDigits(el.value) !== (el.dataset.initial || ''));
        submitBtn.disabled = !(statusBerubah || metodeBerubah || hargaBerubah);
    };

    window.bukaModalPembayaran = () => {
        hitungTotal();
        syncStatusUI();
        syncSubmitState();
        dlg.showModal();
        setTimeout(() => {
            const firstTarget = editableInputs.find(el => !rawDigits(el.value)) || editableInputs[0] || (!sudahLunas ? statusEl : metodeEl);
            firstTarget?.focus();
        }, 30);
    };

    window.tutupModalPembayaran = () => {
        if (dlg.open) dlg.close();
    };

    inputs.forEach(el => {
        el.addEventListener('input', () => {
            if (el.dataset.editable === '1') {
                const digits = rawDigits(el.value);
                el.value = formatRibuan(digits);
                const detailId = el.id.replace('ht-', '');
                if (digits !== '') {
                    setInlineErr(el, `err-ht-${detailId}`, `err-ht-text-${detailId}`, '');
                }
            }
            hitungTotal();
            syncSubmitState();
        });
    });

    statusEl.addEventListener('change', () => {
        syncStatusUI();
        syncSubmitState();
    });

    metodeEl.addEventListener('change', () => {
        if (metodeEl.value !== '') {
            setInlineErr(metodeEl, 'err-metode', 'err-metode-text', '');
        }
        syncSubmitState();
    });

    form.addEventListener('submit', e => {
        let firstInvalid = null;
        const isLunas = sudahLunas || statusEl.value === 'lunas';

        editableInputs.forEach(el => {
            const detailId = el.id.replace('ht-', '');
            const boxId = `err-ht-${detailId}`;
            const txtId = `err-ht-text-${detailId}`;
            const digits = rawDigits(el.value);
            const num = digits !== '' ? Number(digits) : NaN;

            if (digits === '') {
                setInlineErr(el, boxId, txtId, 'Silakan masukkan nominal harga untuk tindakan ini terlebih dahulu.');
                if (!firstInvalid) firstInvalid = el;
            } else if (!Number.isInteger(num) || num < 0) {
                setInlineErr(el, boxId, txtId, 'Nominal harga harus berupa angka bulat minimal Rp 0.');
                if (!firstInvalid) firstInvalid = el;
            } else if (num > 100000000) {
                setInlineErr(el, boxId, txtId, 'Nominal harga melebihi batas maksimum (Rp 100.000.000).');
                if (!firstInvalid) firstInvalid = el;
            } else {
                setInlineErr(el, boxId, txtId, '');
            }
        });

        if (isLunas && !metodeEl.value) {
            setInlineErr(metodeEl, 'err-metode', 'err-metode-text', 'Silakan pilih metode pembayaran (Cash atau Transfer) untuk melunasi tagihan.');
            if (!firstInvalid) firstInvalid = metodeEl;
        } else {
            setInlineErr(metodeEl, 'err-metode', 'err-metode-text', '');
        }

        if (firstInvalid) {
            e.preventDefault();
            delete form.dataset.submitting;
            firstInvalid.focus();
        }
    });

    hitungTotal();
    syncStatusUI();
    syncSubmitState();

    @if ($autoOpen)
        dlg.showModal();
        setTimeout(() => {
            const firstErrEl = editableInputs.find(el => {
                const detailId = el.id.replace('ht-', '');
                return !document.getElementById(`err-ht-${detailId}`)?.classList.contains('hidden');
            }) || (!document.getElementById('err-metode')?.classList.contains('hidden') ? metodeEl : null);
            const target = firstErrEl || editableInputs.find(el => !el.value.trim()) || editableInputs[0] || (!sudahLunas ? statusEl : metodeEl);
            target?.focus();
        }, 40);
    @endif
})();
</script>
