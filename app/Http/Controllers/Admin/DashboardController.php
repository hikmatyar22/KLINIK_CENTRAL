<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Pasien;
use App\Models\Penjadwalan;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $hari = collect(range(6, 0))->map(fn ($i) => $today->copy()->subDays($i));
        $awal = $hari->first()->toDateString();

        $kunjungan = Penjadwalan::whereDate('tanggal_kunjungan', '>=', $awal)
            ->whereDate('tanggal_kunjungan', '<=', $today)
            ->get()
            ->groupBy(fn ($j) => $j->tanggal_kunjungan->toDateString());

        $pendapatan = Transaksi::where('status_pembayaran', 'lunas')
            ->whereNotNull('tanggal_pembayaran')
            ->whereDate('tanggal_pembayaran', '>=', $awal)
            ->whereDate('tanggal_pembayaran', '<=', $today)
            ->get()
            ->groupBy(fn ($t) => $t->tanggal_pembayaran->toDateString());

        $jadwalHariIni = Penjadwalan::with(['pasien', 'dokter', 'catatan.transaksi'])
            ->whereDate('tanggal_kunjungan', $today)
            ->orderBy('jam_kunjungan')
            ->get();

        $antrianAktifCount = $jadwalHariIni->filter(
            fn (Penjadwalan $j) => $j->status_antrian !== 'selesai' && $j->catatan?->transaksi?->status_pembayaran !== 'lunas'
        )->count();

        $selesaiHariIniCount = $jadwalHariIni->count() - $antrianAktifCount;

        $jadwalMendatang = Penjadwalan::with(['pasien', 'dokter', 'catatan.transaksi'])
            ->whereDate('tanggal_kunjungan', '>', $today)
            ->where('status_antrian', '!=', 'selesai')
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->limit(5)
            ->get();

        $menungguPembayaranQuery = CatatanKunjungan::with(['rekamMedis.pasien', 'dokter', 'detailTindakan', 'transaksi'])
            ->where(fn ($q) => $q->doesntHave('transaksi')->orWhereHas('transaksi', fn ($t) => $t->where('status_pembayaran', '!=', 'lunas')));

        $totalPendapatanKeseluruhan = (int) Transaksi::where('status_pembayaran', 'lunas')->sum('total_harga');
        $totalKunjunganPemeriksaan = CatatanKunjungan::count();

        return view('admin.dashboard', [
            'totalPasien' => Pasien::count(),
            'totalPendapatan' => $totalPendapatanKeseluruhan,
            'totalKunjungan' => $totalKunjunganPemeriksaan,
            'jadwalHariIniCount' => $jadwalHariIni->count(),
            'antrianAktifHariIni' => $antrianAktifCount,
            'selesaiHariIniCount' => $selesaiHariIniCount,
            'menungguPembayaranCount' => (clone $menungguPembayaranQuery)->count(),
            'jadwalHariIni' => $jadwalHariIni,
            'jadwalMendatang' => $jadwalMendatang,
            'menungguPembayaran' => $menungguPembayaranQuery->latest('tanggal_periksa')->latest('id_catatan')->limit(6)->get(),
            'grafikKunjungan' => $hari->map(fn ($d) => [$d->copy()->locale('id')->translatedFormat('D d/m'), $kunjungan->get($d->toDateString(), collect())->count()]),
            'grafikPendapatan' => $hari->map(fn ($d) => [$d->copy()->locale('id')->translatedFormat('D d/m'), (int) $pendapatan->get($d->toDateString(), collect())->sum('total_harga')]),
        ]);
    }
}
