<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $gender = (string) $request->query('gender', '');
        if (! in_array($gender, ['', 'L', 'P'], true)) {
            $gender = '';
        }

        $pasien = Pasien::query()
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x
                ->where('nama_pasien', 'like', "%$q%")
                ->orWhere('no_handphone', 'like', "%$q%")
                ->orWhere('alamat', 'like', "%$q%")
                ->when(preg_match('/(\d+)$/', $q, $m), fn ($y) => $y->orWhere('id_pasien', (int) $m[1]))))
            ->when($gender !== '', fn ($w) => $w->where('jenis_kelamin', $gender))
            ->orderByRaw('LOWER(nama_pasien) ASC')
            ->orderBy('id_pasien')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pasien.index', [
            'pasien' => $pasien,
            'q' => $q,
            'gender' => $gender,
            'nextKode' => 'CD-'.date('Y').'-'.str_pad((string) (((int) Pasien::max('id_pasien')) + 1), 3, '0', STR_PAD_LEFT),
        ]);
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        Pasien::create($this->validated($request));

        return redirect()->route('admin.pasien.index')->with('success', 'Data pasien berhasil disimpan');
    }

    public function show(Pasien $pasien)
    {
        return view('admin.pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $pasien->update($this->validated($request, $pasien));

        return redirect()->route('admin.pasien.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Pasien $pasien)
    {
        if ($pasien->catatanKunjungan()->exists() || $pasien->penjadwalan()->where('status_antrian', '!=', 'selesai')->exists()) {
            return back()->with('error', 'Pasien yang sudah memiliki riwayat kunjungan/transaksi atau jadwal aktif tidak dapat dihapus demi menjaga integritas rekam medis & keuangan.');
        }

        $pasien->delete();

        return redirect()->route('admin.pasien.index')->with('success', 'Data pasien berhasil dihapus');
    }

    private function validated(Request $request, ?Pasien $pasien = null): array
    {
        $data = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_handphone' => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/', Rule::unique('pasien', 'no_handphone')->ignore($pasien?->id_pasien, 'id_pasien')],
            'tanggal_lahir' => 'required|date|after:1900-01-01|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'pekerjaan' => 'nullable|string|max:255',
            'alamat' => 'required|string|max:1000',
            'status' => 'sometimes|in:aktif,nonaktif',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang (maksimal :max karakter).',
            'no_handphone.regex' => 'Format nomor handphone tidak valid (gunakan awalan 08 atau 628, 10–14 digit angka).',
            'no_handphone.unique' => 'Nomor handphone ini sudah terdaftar pada pasien lain.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after' => 'Tahun tanggal lahir tidak valid.',
            'in' => 'Pilihan :attribute tidak sesuai.',
        ], [
            'nama_pasien' => 'Nama lengkap pasien', 'no_handphone' => 'Nomor handphone', 'tanggal_lahir' => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin', 'pekerjaan' => 'Pekerjaan', 'alamat' => 'Alamat lengkap',
        ]);

        foreach (['nama_pasien', 'no_handphone', 'pekerjaan', 'alamat'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = trim($data[$field]);
            }
        }

        return $data;
    }
}
