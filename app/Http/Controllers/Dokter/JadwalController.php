<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Penjadwalan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $mode = $request->query('mode') === 'riwayat' ? 'riwayat' : 'jadwal';
        $rawTanggal = (string) $request->query('tanggal');
        $tanggal = (preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawTanggal) && strtotime($rawTanggal))
            ? $rawTanggal
            : today()->toDateString();

        $rawBulan = (string) $request->query('bulan');
        $bulanParam = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $rawBulan)
            ? $rawBulan
            : Carbon::parse($tanggal)->format('Y-m');

        $awalBulan = Carbon::createFromFormat('Y-m-d', $bulanParam.'-01')->startOfMonth();
        if ($mode === 'jadwal') {
            $tanggal = max($tanggal, today()->toDateString());
            $awalBulan = $awalBulan->max(today()->startOfMonth());
        }
        $akhirBulan = (clone $awalBulan)->endOfMonth();

        $jadwalBulan = Penjadwalan::with(['pasien', 'catatan.transaksi'])
            ->where('id_dokter', auth('dokter')->id())
            ->whereDate('tanggal_kunjungan', '>=', $awalBulan->toDateString())
            ->whereDate('tanggal_kunjungan', '<=', $akhirBulan->toDateString())
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->get();

        $perTanggal = $jadwalBulan->groupBy(fn (Penjadwalan $j) => $j->tanggal_kunjungan->toDateString());
        $agenda = $perTanggal->get($tanggal, collect());

        $selesaiCount = $jadwalBulan->filter(
            fn (Penjadwalan $j) => $j->status_antrian === 'selesai' || $j->catatan?->transaksi?->status_pembayaran === 'lunas'
        )->count();

        $stat = [
            'bulan_ini' => $jadwalBulan->count(),
            'aktif' => $jadwalBulan->count() - $selesaiCount,
            'selesai' => $selesaiCount,
        ];

        return view('dokter.jadwal.index', [
            'tanggal' => $tanggal,
            'mode' => $mode,
            'awalBulan' => $awalBulan,
            'akhirBulan' => $akhirBulan,
            'perTanggal' => $perTanggal,
            'agenda' => $agenda,
            'stat' => $stat,
        ]);
    }
}
