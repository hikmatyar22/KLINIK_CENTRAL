<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Http\Request;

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

        return view('dokter.pasien.index', [
            'pasien' => $pasien,
            'q' => $q,
            'gender' => $gender,
        ]);
    }

    public function riwayat(Pasien $pasien)
    {
        return view('dokter.pasien.riwayat', [
            'pasien' => $pasien,
            'medis' => $pasien->rekamMedis,
            'catatan' => $pasien->catatanKunjungan()->with(['dokter', 'detailTindakan'])->latest('tanggal_periksa')->latest('id_catatan')->get(),
        ]);
    }
}
