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
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $qEscaped = addcslashes($q, '%_\\');
        $gender = (string) $request->query('gender', '');
        if (! in_array($gender, ['', 'L', 'P'], true)) {
            $gender = '';
        }

        $pasien = Pasien::query()
            ->when($q !== '', fn ($w) => $w->where(function ($x) use ($q, $qEscaped) {
                $x->where('nama_pasien', 'like', "%{$qEscaped}%")
                    ->orWhere('no_handphone', 'like', "%{$qEscaped}%")
                    ->orWhere('alamat', 'like', "%{$qEscaped}%");
                if (preg_match('/^cd-\d{4}-(\d+)$/i', $q, $m)) {
                    $x->orWhere('id_pasien', (int) $m[1]);
                } elseif (preg_match('/^\d+$/', $q)) {
                    $x->orWhere('id_pasien', (int) $q);
                }
            }))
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
