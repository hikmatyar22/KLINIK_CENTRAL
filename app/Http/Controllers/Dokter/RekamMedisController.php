<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Pasien;
use App\Models\Penjadwalan;
use App\Models\Tindakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RekamMedisController extends Controller
{
    public static function gigiFdi(): array
    {
        return array_map('strval', [
            ...range(18, 11), ...range(21, 28),
            ...range(55, 51), ...range(61, 65),
            ...range(85, 81), ...range(71, 75),
            ...range(48, 41), ...range(31, 38),
        ]);
    }

    public function create(Request $request, Pasien $pasien)
    {
        $dokterId = (int) auth('dokter')->id();
        $idJadwal = $request->query('jadwal');
        $jadwal = $idJadwal
            ? Penjadwalan::where('id_pasien', $pasien->id_pasien)
                ->where('id_dokter', $dokterId)
                ->whereKey((int) $idJadwal)
                ->whereDate('tanggal_kunjungan', today())
                ->where('status_antrian', '!=', 'selesai')
                ->whereDoesntHave('catatan')
                ->first()
            : $this->jadwalTanpaCatatan($pasien, $dokterId);

        if (! $jadwal) {
            return redirect()->route('dokter.jadwal.index')
                ->with('error', 'Pemeriksaan rekam medis hanya dapat dilakukan untuk jadwal aktif pada hari ini.');
        }

        return view('dokter.rekam-medis.create', [
            'pasien' => $pasien,
            'medis' => $pasien->rekamMedis,
            'tindakanList' => Tindakan::orderBy('id_tindakan')->get(),
            'idJadwal' => $jadwal->id_jadwal,
        ]);
    }

    public function store(Request $request, Pasien $pasien)
    {
        [$catatan, $medis, $tindakan] = $this->validated($request);
        $dokterId = (int) auth('dokter')->id();
        $idJadwal = $request->filled('id_jadwal') ? $request->integer('id_jadwal') : null;

        $saved = DB::transaction(function () use ($pasien, $medis, $catatan, $tindakan, $dokterId, $idJadwal): bool {
            $jadwal = $idJadwal
                ? Penjadwalan::where('id_pasien', $pasien->id_pasien)
                    ->where('id_dokter', $dokterId)
                    ->whereKey($idJadwal)
                    ->whereDate('tanggal_kunjungan', today())
                    ->where('status_antrian', '!=', 'selesai')
                    ->whereDoesntHave('catatan')
                    ->lockForUpdate()
                    ->first()
                : $this->jadwalTanpaCatatan($pasien, $dokterId, true);

            if (! $jadwal) {
                return false;
            }

            $catatan['tanggal_periksa'] = today()->toDateString();
            $rekam = $pasien->rekamMedis()->updateOrCreate([], $medis);
            $baru = $rekam->catatanKunjungan()->create($catatan + [
                'id_dokter' => $dokterId,
                'id_jadwal' => $jadwal->id_jadwal,
            ]);
            $this->simpanTindakan($baru, $tindakan);
            $jadwal->update(['status_antrian' => 'dalam_perawatan']);

            return true;
        });

        if (! $saved) {
            return redirect()->route('dokter.jadwal.index')
                ->with('error', 'Jadwal kunjungan tidak valid, bukan untuk hari ini, atau sudah pernah diperiksa.');
        }

        return redirect()->route('dokter.kunjungan.index', ['pasien' => $pasien->id_pasien])->with('success', 'Rekam medis berhasil disimpan');
    }

    private function jadwalTanpaCatatan(Pasien $pasien, int $dokterId, bool $lock = false): ?Penjadwalan
    {
        return Penjadwalan::where('id_pasien', $pasien->id_pasien)
            ->where('id_dokter', $dokterId)
            ->whereDate('tanggal_kunjungan', today())
            ->where('status_antrian', '!=', 'selesai')
            ->whereDoesntHave('catatan')
            ->latest('tanggal_kunjungan')
            ->when($lock, fn ($q) => $q->lockForUpdate())
            ->first();
    }

    public function edit(CatatanKunjungan $catatan)
    {
        if ((int) $catatan->id_dokter !== (int) auth('dokter')->id()) {
            return redirect()->route('dokter.kunjungan.show', $catatan)
                ->with('error', 'Anda hanya dapat mengubah catatan rekam medis yang Anda periksa.');
        }

        $pasien = $catatan->rekamMedis->pasien;

        return view('dokter.rekam-medis.edit', [
            'catatan' => $catatan->load(['detailTindakan', 'transaksi']),
            'pasien' => $pasien,
            'medis' => $catatan->rekamMedis,
            'tindakanList' => Tindakan::orderBy('id_tindakan')->get(),
        ]);
    }

    public function update(Request $request, CatatanKunjungan $catatan)
    {
        if ((int) $catatan->id_dokter !== (int) auth('dokter')->id()) {
            return redirect()->route('dokter.kunjungan.show', $catatan)
                ->with('error', 'Anda hanya dapat mengubah catatan rekam medis yang Anda periksa.');
        }

        [$data, $medis, $tindakan] = $this->validated($request);

        DB::transaction(function () use ($catatan, $data, $medis, $tindakan) {
            $data['tanggal_periksa'] = $catatan->tanggal_periksa->toDateString();
            $catatan->update($data);
            $catatan->rekamMedis->update($medis);

            $sudahLunas = $catatan->transaksi?->status_pembayaran === 'lunas';
            if (! $sudahLunas) {
                $this->simpanTindakan($catatan, $tindakan);
                if ($catatan->transaksi?->status_pembayaran === 'belum_bayar') {
                    $catatan->transaksi->update(['total_harga' => $catatan->totalHarga()]);
                }
            } else {
                $lama = $catatan->detailTindakan()->get()->keyBy('id_detail');
                foreach ($tindakan as $row) {
                    $d = $lama->get((int) ($row['id_detail'] ?? 0));
                    if ($d) {
                        $deskripsi = isset($row['deskripsi']) && trim((string) $row['deskripsi']) !== '' ? trim((string) $row['deskripsi']) : null;
                        $d->update(['deskripsi' => $deskripsi]);
                    }
                }
            }
        });

        return redirect()->route('dokter.kunjungan.show', $catatan)->with('success', 'Catatan rekam medis berhasil diperbarui');
    }

    private function validated(Request $request): array
    {
        $v = $request->validate([
            'anamnesis' => 'required|string|max:2000',
            'pemeriksaan_objektif' => 'required|string|max:2000',
            'diagnosa' => 'required|string|max:2000',
            'tindakan' => 'required|array|min:1|max:50',
            'tindakan.*.id' => ['required', function ($attr, $val, $fail) {
                if (! is_string($val) && ! is_int($val)) {
                    $fail('Tindakan tidak valid');

                    return;
                }
                if ($val !== 'custom' && (! ctype_digit((string) $val) || ! Tindakan::whereKey((int) $val)->exists())) {
                    $fail('Tindakan tidak valid');
                }
            }],
            'tindakan.*.nama' => 'required_if:tindakan.*.id,custom|nullable|string|max:255',
            'tindakan.*.deskripsi' => 'nullable|string|max:500',
            'tindakan.*.id_detail' => 'nullable|integer',
            'tanggal_periksa' => 'required|date|after:2000-01-01|before_or_equal:today',
            'permukaan_gigi' => ['nullable', 'array', function ($attr, $val, $fail) {
                foreach ($val as $nomor => $sisi) {
                    $boleh = in_array((string) $nomor, self::gigiFdi(), true) ? CatatanKunjungan::sisiGigi((int) $nomor) : [];
                    if (! is_array($sisi) || ! $sisi) {
                        $fail("Sisi gigi {$nomor} tidak valid");

                        return;
                    }
                    foreach ($sisi as $item) {
                        if (! is_string($item) || ! in_array($item, $boleh, true)) {
                            $fail("Sisi gigi {$nomor} tidak valid");

                            return;
                        }
                    }
                }
            }],
            'elemen_gigi' => 'required_without:permukaan_gigi|nullable|array|min:1',
            'elemen_gigi.*' => ['string', Rule::in(self::gigiFdi())],
            'tekanan_darah' => ['nullable', 'string', 'max:20', 'regex:/^\d{2,3}\/\d{2,3}(\s*mmHg)?$/i', function ($attr, $val, $fail) {
                if (is_string($val) && preg_match('/^(\d{2,3})\/(\d{2,3})/', trim($val), $m)) {
                    $sistolik = (int) $m[1];
                    $diastolik = (int) $m[2];
                    if ($sistolik < 50 || $sistolik > 300 || $diastolik < 30 || $diastolik > 200) {
                        $fail('Nilai tekanan darah di luar rentang medis yang wajar (contoh: 120/80).');
                    }
                }
            }],
            'penyakit_jantung' => 'boolean',
            'diabetes' => 'boolean',
            'hepatitis' => 'boolean',
            'penyakit_lainnya' => 'nullable|string|max:255',
            'alergi' => 'nullable|string|max:255',
        ], [
            'anamnesis.required' => 'Keluhan subjektif (Anamnesis) pasien wajib diisi.',
            'anamnesis.max' => 'Keluhan subjektif maksimal 2.000 karakter.',
            'pemeriksaan_objektif.required' => 'Hasil pemeriksaan objektif wajib diisi.',
            'pemeriksaan_objektif.max' => 'Pemeriksaan objektif maksimal 2.000 karakter.',
            'diagnosa.required' => 'Diagnosa medis wajib diisi.',
            'diagnosa.max' => 'Diagnosa maksimal 2.000 karakter.',
            'tindakan.required' => 'Pilih minimal satu jenis tindakan medis.',
            'tindakan.min' => 'Pilih minimal satu jenis tindakan medis.',
            'tindakan.*.id.required' => 'Jenis tindakan pada setiap baris wajib dipilih.',
            'tindakan.*.nama.required_if' => 'Nama tindakan lainnya (custom) wajib diisi.',
            'tindakan.*.deskripsi.max' => 'Deskripsi detail tindakan maksimal 500 karakter.',
            'elemen_gigi.required_without' => 'Pilih minimal satu sisi elemen gigi pada diagram Odontogram.',
            'elemen_gigi.min' => 'Pilih minimal satu elemen gigi pada diagram Odontogram.',
            'elemen_gigi.*.in' => 'Nomor elemen gigi yang dipilih tidak valid.',
            'tekanan_darah.regex' => 'Format tekanan darah tidak valid (gunakan format Sistolik/Diastolik, contoh: 120/80).',
            'tanggal_periksa.required' => 'Tanggal periksa wajib diisi.',
            'tanggal_periksa.date' => 'Format tanggal periksa tidak valid.',
            'tanggal_periksa.after' => 'Tanggal periksa tidak valid.',
            'tanggal_periksa.before_or_equal' => 'Tanggal periksa tidak boleh melebihi tanggal hari ini.',
            'penyakit_lainnya.max' => 'Keterangan penyakit lainnya maksimal 255 karakter.',
            'alergi.max' => 'Keterangan alergi maksimal 255 karakter.',
        ]);

        foreach (['anamnesis', 'pemeriksaan_objektif', 'diagnosa', 'tekanan_darah', 'penyakit_lainnya', 'alergi'] as $field) {
            if (isset($v[$field]) && is_string($v[$field])) {
                $v[$field] = trim($v[$field]);
            }
        }

        $catatan = collect($v)->only(['anamnesis', 'pemeriksaan_objektif', 'diagnosa', 'tanggal_periksa', 'tekanan_darah', 'elemen_gigi'])->all();
        if (! empty($v['permukaan_gigi'])) {
            $catatan['elemen_gigi'] = array_values(array_filter(self::gigiFdi(), fn ($g) => isset($v['permukaan_gigi'][$g])));
            $catatan['permukaan_gigi'] = $v['permukaan_gigi'];
        } else {
            $catatan['permukaan_gigi'] = null;
        }
        $medis = collect($v)->only(['tekanan_darah', 'penyakit_lainnya', 'alergi'])->all() + [
            'penyakit_jantung' => $request->boolean('penyakit_jantung'),
            'diabetes' => $request->boolean('diabetes'),
            'hepatitis' => $request->boolean('hepatitis'),
        ];

        return [$catatan, $medis, array_values($v['tindakan'])];
    }

    private function simpanTindakan(CatatanKunjungan $catatan, array $rows): void
    {
        $lama = $catatan->detailTindakan()->get()->keyBy('id_detail');
        $tarif = Tindakan::whereKey(collect($rows)->pluck('id')->reject(fn ($id) => $id === 'custom'))->get()->keyBy('id_tindakan');
        $dipakai = [];

        foreach ($rows as $row) {
            $t = $row['id'] === 'custom' ? null : $tarif[(int) $row['id']];
            $nama = $t ? $t->nama_tindakan : trim((string) $row['nama']);
            $deskripsi = isset($row['deskripsi']) && trim((string) $row['deskripsi']) !== '' ? trim((string) $row['deskripsi']) : null;
            $d = $lama->get((int) ($row['id_detail'] ?? 0));

            if ($d && ! in_array($d->id_detail, $dipakai) && $d->id_tindakan === $t?->id_tindakan) {
                $d->update(['nama_tindakan' => $nama, 'deskripsi' => $deskripsi]);
            } else {
                $d = $catatan->detailTindakan()->create([
                    'id_tindakan' => $t?->id_tindakan,
                    'nama_tindakan' => $nama,
                    'deskripsi' => $deskripsi,
                    'harga' => $t?->harga,
                ]);
            }
            $dipakai[] = $d->id_detail;
        }

        $catatan->detailTindakan()->whereNotIn('id_detail', $dipakai)->delete();
        $catatan->unsetRelation('detailTindakan');
    }
}
