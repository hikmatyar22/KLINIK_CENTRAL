@php
    $c = $catatan ?? null;
    $v = fn ($k) => old($k, $c?->{$k});
    $m = fn ($k) => old($k, $medis?->{$k});
    $barisTindakan = old('tindakan', $c?->detailTindakan->map(fn ($d) => [
        'id_detail' => $d->id_detail,
        'id' => $d->id_tindakan ?? 'custom',
        'nama' => $d->isCustom() ? $d->nama_tindakan : '',
        'deskripsi' => $d->deskripsi ?? '',
    ])->all()) ?: [['id' => '', 'nama' => '', 'deskripsi' => '']];
    $awalGigi = old('permukaan_gigi', $c?->permukaan_terpilih ?? []);
    $kembaliUrl = $c ? route('dokter.kunjungan.show', $c) : route('dokter.jadwal.index');
    $sudahLunas = $c?->transaksi?->status_pembayaran === 'lunas';

    $barisOdontogram = [
        ['kiri' => range(18, 11), 'kanan' => range(21, 28), 'posisi_nomor' => 'atas'],
        ['kiri' => range(55, 51), 'kanan' => range(61, 65), 'posisi_nomor' => 'atas'],
        ['kiri' => range(85, 81), 'kanan' => range(71, 75), 'posisi_nomor' => 'bawah'],
        ['kiri' => range(48, 41), 'kanan' => range(31, 38), 'posisi_nomor' => 'bawah'],
    ];
@endphp

<div class="mb-3 flex justify-end">
    <a href="{{ $kembaliUrl }}"
       class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-[#9BCBEF] bg-white px-4 py-2 text-xs font-extrabold text-[#0B4A8B] shadow-xs transition hover:border-[#0BA4C5] hover:bg-[#EDF6FD] hover:text-[#072852]">
        <x-icon name="arrow-left" class="size-3.5 text-[#1274D8]" />
        <span>Kembali</span>
    </a>
</div>

<form method="POST" action="{{ $action }}" id="form-rm" data-inline-errors="1" novalidate class="space-y-4">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    @if (!empty($idJadwal))<input type="hidden" name="id_jadwal" value="{{ $idJadwal }}">@endif

    <div class="overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white shadow-xs">
        <div class="bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-5 py-4 text-white sm:px-7 sm:py-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/30">
                        <x-icon name="clipboard" class="size-6" />
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-lg font-extrabold tracking-wide text-white uppercase sm:text-xl">
                                {{ $c ? 'Edit Catatan Pemeriksaan' : 'Input Pemeriksaan & Rekam Medis' }}
                            </h2>
                            <span class="rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-extrabold tracking-wide text-white ring-1 ring-white/30">
                                {{ $pasien->nama_pasien }} &middot; {{ $pasien->kode_pasien }}
                            </span>
                        </div>
                        <div class="mt-0.5 text-xs font-medium text-[#D4F0FB]">
                            {{ $pasien->usia }} Tahun &middot; {{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            @if ($c)
                                &middot; Terakhir diperbarui: {{ $c->updated_at->format('d/m/Y H:i') }} WIB
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            <h3 class="text-sm font-extrabold text-[#0A2240]">Data Medik Dasar Pasien</h3>
            <p class="mb-4 text-xs font-medium text-[#4B6884]">Informasi kondisi medis umum dan riwayat alergi pasien</p>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="tekanan_darah">Tekanan Darah (Saat Kunjungan Ini)</label>
                    <input name="tekanan_darah" id="tekanan_darah" class="input @error('tekanan_darah') !border-red-500 !ring-2 !ring-red-500/20 @enderror" placeholder="mis. 120/80" value="{{ $v('tekanan_darah') }}">
                    <p id="err-tekanan_darah" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('tekanan_darah') ? '' : 'hidden' }}">{{ $errors->first('tekanan_darah') }}</p>
                </div>
                <div>
                    <label class="label" for="alergi">Alergi Pasien</label>
                    <input name="alergi" id="alergi" class="input @error('alergi') !border-red-500 !ring-2 !ring-red-500/20 @enderror" placeholder="Kosongkan bila tidak ada" value="{{ $m('alergi') }}">
                    <p id="err-alergi" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('alergi') ? '' : 'hidden' }}">{{ $errors->first('alergi') }}</p>
                </div>
            </div>

            <fieldset class="mt-4">
                <legend class="label">Riwayat Penyakit</legend>
                <div class="flex flex-wrap gap-5 rounded-xl border border-[#C4DFF5] bg-[#F2F8FD] px-4 py-3">
                    @foreach (['penyakit_jantung' => 'Penyakit jantung', 'diabetes' => 'Diabetes', 'hepatitis' => 'Hepatitis'] as $k => $l)
                        <label class="flex cursor-pointer items-center gap-2 text-sm font-semibold text-[#0A2240]">
                            <input type="hidden" name="{{ $k }}" value="0">
                            <input type="checkbox" name="{{ $k }}" value="1" @checked($m($k))>
                            <span>{{ $l }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="mt-4">
                <label class="label" for="penyakit_lainnya">Penyakit Lainnya</label>
                <input name="penyakit_lainnya" id="penyakit_lainnya" class="input @error('penyakit_lainnya') !border-red-500 !ring-2 !ring-red-500/20 @enderror" placeholder="Kosongkan bila tidak ada" value="{{ $m('penyakit_lainnya') }}">
                <p id="err-penyakit_lainnya" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('penyakit_lainnya') ? '' : 'hidden' }}">{{ $errors->first('penyakit_lainnya') }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <section class="card">
            <label class="label" for="anamnesis">1. Anamnesis / Keluhan Subjektif <span class="text-danger">*</span></label>
            <textarea name="anamnesis" id="anamnesis" rows="3" class="input @error('anamnesis') !border-red-500 !ring-2 !ring-red-500/20 @enderror" placeholder="Tuliskan keluhan utama dan riwayat keluhan pasien..." data-req>{{ $v('anamnesis') }}</textarea>
            <p id="err-anamnesis" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('anamnesis') ? '' : 'hidden' }}">{{ $errors->first('anamnesis') }}</p>
        </section>

        <section class="card">
            <label class="label" for="pemeriksaan_objektif">2. Pemeriksaan Objektif <span class="text-danger">*</span></label>
            <textarea name="pemeriksaan_objektif" id="pemeriksaan_objektif" rows="3" class="input @error('pemeriksaan_objektif') !border-red-500 !ring-2 !ring-red-500/20 @enderror" placeholder="Tuliskan hasil pemeriksaan klinis intraoral/ekstraoral..." data-req>{{ $v('pemeriksaan_objektif') }}</textarea>
            <p id="err-pemeriksaan_objektif" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('pemeriksaan_objektif') ? '' : 'hidden' }}">{{ $errors->first('pemeriksaan_objektif') }}</p>
        </section>
    </div>

    <section id="sec-odontogram" class="card">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-extrabold text-[#0A2240]">3. Elemen Gigi (Odontogram) <span class="text-danger">*</span></h2>
                <p class="mb-3 text-xs font-medium text-[#4B6884]">Klik sisi elemen gigi yang diperiksa (sisi terpilih akan berwarna hitam). Klik kembali untuk membatalkan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-xs text-[#4B6884]">
                <span class="flex items-center gap-1.5"><span class="inline-block size-3.5 rounded-xs border border-black bg-black"></span> Sisi gigi yang ditindaki</span>
                <span class="flex items-center gap-1.5"><span class="inline-block size-3.5 rounded-xs border border-black bg-white"></span> Normal / tidak ditindaki</span>
            </div>
        </div>

        <div id="odontogram-box" class="overflow-x-auto rounded-xl border border-[#C4DFF5] bg-[#F2F8FD]/60 py-4 @if($errors->has('elemen_gigi') || $errors->has('elemen_gigi.*') || $errors->has('permukaan_gigi')) !border-red-500 !ring-2 !ring-red-500/20 @endif">
            <div class="mx-auto flex min-w-max flex-col items-center space-y-1 px-4">
                @foreach ($barisOdontogram as $idx => $baris)
                    @if ($idx === 2)
                        <div class="my-1 flex h-3 items-center justify-center">
                            <div class="h-full border-l-2 border-dashed border-muted"></div>
                        </div>
                    @endif
                    <div class="flex items-center justify-center">
                        @foreach (['kiri' => 'justify-end border-r-2 border-muted pr-2', 'kanan' => 'justify-start pl-2'] as $kuadran => $kelasKuadran)
                            <div class="flex items-center {{ $kelasKuadran }}">
                                @foreach ($baris[$kuadran] as $n)
                                    <div class="gigi flex flex-col items-center" data-gigi="{{ $n }}" title="Gigi {{ $n }}">
                                        @if ($baris['posisi_nomor'] === 'atas')
                                            <span class="gigi-num mb-0.5 text-[11px] font-semibold leading-none text-ink">{{ $n }}</span>
                                        @endif
                                        @include('kunjungan.gigi-svg', ['n' => $n, 'sisi' => [], 'kelas' => 'h-9 w-9 lg:h-10 lg:w-10 shrink-0', 'interaktif' => true])
                                        @if ($baris['posisi_nomor'] === 'bawah')
                                            <span class="gigi-num mt-0.5 text-[11px] font-semibold leading-none text-ink">{{ $n }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <div id="gigi-input" data-awal="{{ json_encode($awalGigi, JSON_FORCE_OBJECT) }}"></div>
        <p class="mt-3 text-sm text-muted">Terpilih: <span id="gigi-count" class="font-bold text-ink">0</span> elemen (<span id="gigi-list" class="font-semibold text-brand">-</span>)</p>
        @php
            $errGigiMsg = $errors->first('elemen_gigi') ?: ($errors->first('elemen_gigi.*') ?: $errors->first('permukaan_gigi'));
        @endphp
        <p id="err-odontogram" class="mt-1 text-xs font-bold text-red-600 {{ $errGigiMsg ? '' : 'hidden' }}">{{ $errGigiMsg }}</p>
    </section>

    <section class="card">
        <label class="label" for="diagnosa">4. Diagnosa Pemeriksaan <span class="text-danger">*</span></label>
        <textarea name="diagnosa" id="diagnosa" rows="2" class="input @error('diagnosa') !border-red-500 !ring-2 !ring-red-500/20 @enderror" placeholder="Tuliskan kesimpulan diagnosa klinis..." data-req>{{ $v('diagnosa') }}</textarea>
        <p id="err-diagnosa" class="mt-1 text-xs font-bold text-red-600 {{ $errors->has('diagnosa') ? '' : 'hidden' }}">{{ $errors->first('diagnosa') }}</p>
    </section>

    <section class="card">
        <h2 class="text-sm font-extrabold text-[#0A2240]">5. Tindakan / Perawatan <span class="text-danger">*</span></h2>
        <p class="mb-3 text-xs font-medium text-[#4B6884]">Pilih jenis tindakan yang dilakukan. Kolom deskripsi detail bersifat opsional untuk membantu Admin dalam menentukan harga tindakan.</p>
        @if ($sudahLunas)
            <div class="mb-3.5 rounded-xl border border-[#9BCBEF] bg-[#E6F2FC] px-4 py-2.5 text-xs font-semibold text-[#0A5AA8]">
                Tagihan kunjungan ini sudah <strong>Lunas</strong> di kasir &mdash; jenis tindakan dikunci agar nominal invoice tetap sinkron, namun kolom <strong>Deskripsi Detail Tindakan</strong> tetap dapat diperbarui.
            </div>
        @endif
        <div class="mb-1.5 hidden text-xs font-extrabold uppercase tracking-wider text-[#4B6884] sm:grid sm:grid-cols-[1fr_1fr_2.25rem] sm:gap-2">
            <span>Jenis Tindakan <span class="text-danger">*</span></span>
            <span>Deskripsi Detail Tindakan <span class="font-normal normal-case text-[#7C98B3]">(Opsional)</span></span>
            <span></span>
        </div>
        <div id="tindakan-rows" class="space-y-2.5">
            @foreach ($barisTindakan as $i => $row)
                @include('dokter.rekam-medis.tindakan-row', ['i' => $i, 'row' => $row, 'sudahLunas' => $sudahLunas])
            @endforeach
        </div>
        <template id="tindakan-template">@include('dokter.rekam-medis.tindakan-row', ['i' => '__i__', 'row' => [], 'sudahLunas' => false])</template>
        @php
            $errTindakanMsg = $errors->first('tindakan');
            if (! $errTindakanMsg) {
                foreach ($errors->get('tindakan.*') as $msgs) {
                    if (! empty($msgs[0])) {
                        $errTindakanMsg = $msgs[0];
                        break;
                    }
                }
            }
        @endphp
        <p id="err-tindakan" class="mt-2 text-xs font-bold text-red-600 {{ $errTindakanMsg ? '' : 'hidden' }}">{{ $errTindakanMsg }}</p>
        <button type="button"
                id="tambah-tindakan"
                @disabled($sudahLunas)
                class="btn mt-3 {{ $sudahLunas ? 'cursor-not-allowed opacity-45' : '' }}">+ Tambah Tindakan</button>

        <div class="mt-5 border-t border-[#D6E8F8] pt-4">
            @php
                $tglPeriksaObj = $c?->tanggal_periksa ?? now();
            @endphp
            <label class="label" for="tanggal_periksa_tampil">Tanggal Periksa</label>
            <input type="hidden" name="tanggal_periksa" id="tanggal_periksa" value="{{ $tglPeriksaObj->format('Y-m-d') }}">
            <input type="text"
                   id="tanggal_periksa_tampil"
                   readonly
                   value="{{ $tglPeriksaObj->copy()->locale('id')->translatedFormat('d F Y') }}"
                   class="input w-full cursor-not-allowed bg-[#F2F8FD] font-bold text-[#0A5AA8] sm:w-64">
        </div>
    </section>

    <div class="sticky bottom-3 z-20 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#9BCBEF] bg-white/95 px-4 py-3.5 shadow-lg backdrop-blur-xs sm:px-5 sm:py-4">
        <p id="warn" class="text-xs font-bold text-red-600 {{ $errors->any() ? '' : 'hidden' }}">Mohon lengkapi kolom yang ditandai merah di atas.</p>
        <div class="ml-auto flex gap-2">
            <a href="{{ $kembaliUrl }}" class="btn">Batal</a>
            <button id="btn-submit-rm" class="btn btn-primary disabled:cursor-not-allowed disabled:opacity-50">{{ $c ? 'Simpan Perubahan' : 'Simpan Rekam Medis' }}</button>
        </div>
    </div>
</form>

<script>
(() => {
    const form = document.getElementById('form-rm');
    const isEditMode = @json((bool) $c);
    const sudahLunas = @json($sudahLunas);
    const submitBtn = document.getElementById('btn-submit-rm');
    const box = document.getElementById('gigi-input');
    const odoBox = document.getElementById('odontogram-box');
    const count = document.getElementById('gigi-count');
    const listEl = document.getElementById('gigi-list');
    const warn = document.getElementById('warn');
    const rows = document.getElementById('tindakan-rows'), tpl = document.getElementById('tindakan-template');
    let next = Date.now();
    let initialSnapshot = null;

    function setErr(inputEl, errId, msg) {
        const errEl = document.getElementById(errId);
        if (inputEl) {
            if (msg) {
                inputEl.classList.add('!border-red-500', '!ring-2', '!ring-red-500/20');
            } else {
                inputEl.classList.remove('!border-red-500', '!ring-2', '!ring-red-500/20');
            }
        }
        if (errEl) {
            errEl.textContent = msg || '';
            errEl.classList.toggle('hidden', !msg);
        }
    }

    function getSnapshot() {
        const fd = new FormData(form);
        const entries = [];
        for (const [k, val] of fd.entries()) {
            if (k === '_token' || k === '_method') continue;
            entries.push([k, String(val).trim()]);
        }
        entries.sort((a, b) => a[0].localeCompare(b[0]) || a[1].localeCompare(b[1]));
        return JSON.stringify(entries);
    }

    function syncEditSubmitState() {
        if (!isEditMode || !submitBtn || initialSnapshot === null) return;
        submitBtn.disabled = (getSnapshot() === initialSnapshot);
    }

    const syncRow = r => {
        const custom = r.querySelector('select').value === 'custom', nama = r.querySelector('[data-nama]');
        nama.hidden = !custom; nama.toggleAttribute('data-req', custom);
    };
    const syncHapus = () => rows.querySelectorAll('[data-hapus]').forEach(b => b.disabled = sudahLunas || rows.children.length === 1);
    rows.querySelectorAll('[data-row]').forEach(syncRow);
    document.getElementById('tambah-tindakan').addEventListener('click', () => {
        if (sudahLunas) return;
        rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__i__', next++));
        syncRow(rows.lastElementChild); syncHapus(); paint();
    });
    rows.addEventListener('change', e => {
        const r = e.target.closest('[data-row]');
        if (r) syncRow(r);
        e.target.classList.remove('!border-red-500', '!ring-2', '!ring-red-500/20');
        setErr(null, 'err-tindakan', '');
        syncEditSubmitState();
    });
    rows.addEventListener('click', e => {
        if (sudahLunas || !e.target.matches('[data-hapus]') || rows.children.length === 1) return;
        e.target.closest('[data-row]').remove(); syncHapus(); paint();
    });
    syncHapus();
    const sel = {};
    Object.entries(JSON.parse(box.dataset.awal || '{}')).forEach(([g, s]) => sel[g] = new Set(Object.values(s)));
    const paint = () => {
        form.querySelectorAll('.gigi').forEach(w => {
            const s = sel[w.dataset.gigi] || new Set();
            w.querySelectorAll('polygon').forEach(p => {
                const on = s.has(p.dataset.sisi);
                p.setAttribute('fill', on ? '#000000' : '#ffffff');
                p.setAttribute('stroke', on ? '#6b7280' : '#000000');
                p.setAttribute('aria-pressed', on);
            });
            w.querySelectorAll('.gigi-num').forEach(num => {
                num.classList.toggle('font-extrabold', s.size > 0);
                num.classList.toggle('underline', s.size > 0);
            });
        });
        const gigi = Object.keys(sel).filter(g => sel[g].size);
        const hiddenInputs = [];
        gigi.forEach(g => {
            [...sel[g]].forEach(s => {
                if (typeof g !== 'string' || typeof s !== 'string') return;
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = `permukaan_gigi[${g}][]`;
                inp.value = s;
                hiddenInputs.push(inp);
            });
        });
        box.replaceChildren(...hiddenInputs);
        count.textContent = gigi.length;
        if (listEl) listEl.textContent = gigi.length ? gigi.join(', ') : '-';
        if (gigi.length > 0) {
            setErr(odoBox, 'err-odontogram', '');
        }
        syncEditSubmitState();
    };
    const toggle = p => {
        const g = p.closest('.gigi').dataset.gigi, s = (sel[g] ??= new Set());
        s.has(p.dataset.sisi) ? s.delete(p.dataset.sisi) : s.add(p.dataset.sisi);
        form.dataset.touched = 1; paint();
    };
    form.querySelectorAll('.gigi polygon').forEach(p => {
        p.addEventListener('click', () => toggle(p));
        p.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(p); } });
    });

    ['anamnesis', 'pemeriksaan_objektif', 'diagnosa', 'tanggal_periksa', 'tekanan_darah', 'alergi', 'penyakit_lainnya'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', () => {
            if (el.value.trim()) {
                setErr(el, 'err-' + id, '');
            }
        });
    });

    form.addEventListener('input', (e) => {
        form.dataset.touched = 1;
        if (e.target && e.target.closest('#tindakan-rows')) {
            e.target.classList.remove('!border-red-500', '!ring-2', '!ring-red-500/20');
            setErr(null, 'err-tindakan', '');
        }
        paint();
    });
    form.addEventListener('change', () => {
        syncEditSubmitState();
    });

    form.addEventListener('submit', e => {
        form.dataset.touched = 1;
        paint();
        let hasError = false;
        let firstEl = null;

        const tdEl = document.getElementById('tekanan_darah');
        if (tdEl && tdEl.value.trim() && !/^\d{2,3}\/\d{2,3}(\s*mmHg)?$/i.test(tdEl.value.trim())) {
            setErr(tdEl, 'err-tekanan_darah', 'Format tekanan darah tidak valid (gunakan format Sistolik/Diastolik, contoh: 120/80).');
            hasError = true;
            firstEl ??= tdEl;
        }

        const anamnesis = document.getElementById('anamnesis');
        if (!anamnesis.value.trim()) {
            setErr(anamnesis, 'err-anamnesis', 'Keluhan subjektif (Anamnesis) pasien wajib diisi.');
            hasError = true;
            firstEl ??= anamnesis;
        }
        const objektif = document.getElementById('pemeriksaan_objektif');
        if (!objektif.value.trim()) {
            setErr(objektif, 'err-pemeriksaan_objektif', 'Hasil pemeriksaan objektif wajib diisi.');
            hasError = true;
            firstEl ??= objektif;
        }
        const gigiTerpilih = Object.keys(sel).filter(g => sel[g].size);
        if (gigiTerpilih.length === 0) {
            setErr(odoBox, 'err-odontogram', 'Pilih minimal satu sisi elemen gigi pada diagram Odontogram di atas.');
            hasError = true;
            firstEl ??= document.getElementById('sec-odontogram');
        }
        const diagnosa = document.getElementById('diagnosa');
        if (!diagnosa.value.trim()) {
            setErr(diagnosa, 'err-diagnosa', 'Diagnosa pemeriksaan klinis wajib diisi.');
            hasError = true;
            firstEl ??= diagnosa;
        }

        let tindakanErr = '';
        rows.querySelectorAll('[data-row]').forEach((r, idx) => {
            const selTindakan = r.querySelector('select');
            const namaCustom = r.querySelector('[data-nama]');
            if (!selTindakan.value) {
                tindakanErr = tindakanErr || `Tindakan baris ke-${idx + 1}: silakan pilih jenis tindakan.`;
                selTindakan.classList.add('!border-red-500', '!ring-2', '!ring-red-500/20');
                hasError = true;
                firstEl ??= selTindakan;
            } else if (selTindakan.value === 'custom' && namaCustom && !namaCustom.value.trim()) {
                tindakanErr = tindakanErr || `Tindakan baris ke-${idx + 1}: nama tindakan lainnya (custom) wajib diisi.`;
                namaCustom.classList.add('!border-red-500', '!ring-2', '!ring-red-500/20');
                hasError = true;
                firstEl ??= namaCustom;
            }
        });
        if (tindakanErr) {
            setErr(null, 'err-tindakan', tindakanErr);
        }

        const tglPeriksa = document.getElementById('tanggal_periksa');
        if (!tglPeriksa.value.trim()) {
            setErr(tglPeriksa, 'err-tanggal_periksa', 'Tanggal periksa wajib diisi.');
            hasError = true;
            firstEl ??= tglPeriksa;
        }

        if (hasError) {
            e.preventDefault();
            delete form.dataset.submitting;
            warn.classList.remove('hidden');
            if (firstEl) {
                firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (typeof firstEl.focus === 'function') {
                    firstEl.focus({ preventScroll: true });
                }
            }
        } else {
            warn.classList.add('hidden');
        }
    });

    paint();
    initialSnapshot = getSnapshot();
    syncEditSubmitState();
})();
</script>
