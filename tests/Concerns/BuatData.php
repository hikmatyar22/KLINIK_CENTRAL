<?php

namespace Tests\Concerns;

use App\Models\Admin;
use App\Models\CatatanKunjungan;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Penjadwalan;
use App\Models\RekamMedis;
use App\Models\Tindakan;

trait BuatData
{
    private int $seq = 0;

    private function pasien(array $o = []): Pasien
    {
        $n = ++$this->seq;

        return Pasien::create($o + [
            'nama_pasien' => 'Budi '.$n, 'no_handphone' => '08120000'.str_pad($n, 4, '0', STR_PAD_LEFT),
            'tanggal_lahir' => '1990-01-01', 'jenis_kelamin' => 'L', 'pekerjaan' => 'PNS', 'alamat' => 'Jl. A',
        ]);
    }

    private function tindakan(string $nama = 'Tambal', ?int $harga = 150000): Tindakan
    {
        return Tindakan::create(['nama_tindakan' => $nama, 'harga' => $harga]);
    }

    private function jadwal(Pasien $p, Dokter $d, Admin $a, array $o = []): Penjadwalan
    {
        return Penjadwalan::create($o + [
            'id_pasien' => $p->id_pasien, 'id_admin' => $a->id_admin, 'id_dokter' => $d->id_dokter,
            'tanggal_kunjungan' => today()->toDateString(), 'jam_kunjungan' => '10:00:00', 'keluhan_awal' => 'Ngilu',
        ]);
    }

    private function catatan(Pasien $p, Dokter $d, Tindakan|array|null $tindakan = null, array $o = []): CatatanKunjungan
    {
        $rm = RekamMedis::firstOrCreate(['id_pasien' => $p->id_pasien]);
        $c = $rm->catatanKunjungan()->create($o + [
            'id_dokter' => $d->id_dokter, 'tanggal_periksa' => today()->toDateString(), 'anamnesis' => 'Sakit gigi',
            'pemeriksaan_objektif' => 'Karies', 'elemen_gigi' => ['16', '46'], 'diagnosa' => 'Pulpitis',
        ]);
        foreach (is_array($tindakan) ? $tindakan : [$tindakan] as $t) {
            $c->detailTindakan()->create([
                'id_tindakan' => $t?->id_tindakan, 'nama_tindakan' => $t?->nama_tindakan ?? 'Custom X', 'harga' => $t?->harga,
            ]);
        }

        return $c->unsetRelation('detailTindakan');
    }
}
