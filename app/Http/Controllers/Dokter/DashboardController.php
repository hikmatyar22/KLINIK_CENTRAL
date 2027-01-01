<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Penjadwalan;

class DashboardController extends Controller
{
    public function index()
    {
        $dokterId = auth('dokter')->id();
        $today = today();

        $jadwalHariIni = Penjadwalan::with(['pasien', 'catatan.transaksi'])
            ->where('id_dokter', $dokterId)
            ->whereDate('tanggal_kunjungan', $today)
            ->orderBy('jam_kunjungan')
            ->get();

        $jadwalMendatang = Penjadwalan::with(['pasien', 'catatan.transaksi'])
            ->where('id_dokter', $dokterId)
            ->whereDate('tanggal_kunjungan', '>', $today)
            ->where('status_antrian', '!=', 'selesai')
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->limit(5)
            ->get();

        $riwayatTerbaru = CatatanKunjungan::with(['rekamMedis.pasien', 'detailTindakan', 'transaksi'])
            ->where('id_dokter', $dokterId)
            ->latest('tanggal_periksa')
            ->latest('id_catatan')
            ->limit(5)
            ->get();

        $menunggu = $jadwalHariIni->filter(fn (Penjadwalan $j) => $j->status_antrian === 'menunggu' && ! $j->catatan)->count();
        $dalamPerawatan = $jadwalHariIni->filter(fn (Penjadwalan $j) => ($j->status_antrian === 'dalam_perawatan' || $j->catatan) && $j->status_antrian !== 'selesai' && $j->catatan?->transaksi?->status_pembayaran !== 'lunas')->count();
        $selesai = $jadwalHariIni->filter(fn (Penjadwalan $j) => $j->status_antrian === 'selesai' || $j->catatan?->transaksi?->status_pembayaran === 'lunas')->count();

        return view('dokter.dashboard', [
            'totalRekam' => CatatanKunjungan::where('id_dokter', $dokterId)->count(),
            'jadwalHariIni' => $jadwalHariIni,
            'jadwalMendatang' => $jadwalMendatang,
            'riwayatTerbaru' => $riwayatTerbaru,
            'menunggu' => $menunggu,
            'dalamPerawatan' => $dalamPerawatan,
            'selesai' => $selesai,
        ]);
    }
}
