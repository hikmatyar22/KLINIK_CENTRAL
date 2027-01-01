<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    private function validDate(?string $val): ?string
    {
        if (! $val || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $val) || ! strtotime($val)) {
            return null;
        }

        return $val;
    }

    public function index(Request $request)
    {
        $periode = in_array($request->query('periode'), ['hari_ini', 'bulan_ini', 'semua'], true) ? $request->query('periode') : 'semua';
        $dari = $periode === 'semua' ? $this->validDate($request->query('dari')) : null;
        $sampai = $periode === 'semua' ? $this->validDate($request->query('sampai')) : null;

        if ($dari && $sampai && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        $status = in_array($request->query('status'), ['lunas', 'belum_bayar'], true) ? $request->query('status') : null;
        $metode = $status === 'belum_bayar' ? null : $request->query('metode');
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $qEscaped = addcslashes($q, '%_\\');
        $tgl = 'DATE(COALESCE(transaksi.tanggal_pembayaran, transaksi.created_at))';

        $query = Transaksi::query()
            ->when($periode === 'hari_ini', fn ($s) => $s->whereRaw("$tgl = ?", [today()->toDateString()]))
            ->when($periode === 'bulan_ini' && ! $dari && ! $sampai, fn ($s) => $s->whereRaw("$tgl BETWEEN ? AND ?", [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]))
            ->when($dari, fn ($s) => $s->whereRaw("$tgl >= ?", [$dari]))
            ->when($sampai, fn ($s) => $s->whereRaw("$tgl <= ?", [$sampai]))
            ->when($status, fn ($s) => $s->where('transaksi.status_pembayaran', $status))
            ->when(in_array($metode, ['cash', 'transfer'], true), fn ($s) => $s->whereRaw('LOWER(transaksi.metode_pembayaran) = ?', [$metode]))
            ->when($q !== '', function ($s) use ($q, $qEscaped) {
                $s->where(function ($w) use ($q, $qEscaped) {
                    $w->whereHas('catatan.rekamMedis.pasien', function ($p) use ($q, $qEscaped) {
                        $p->where('nama_pasien', 'like', "%{$qEscaped}%")
                            ->orWhere('no_handphone', 'like', "%{$qEscaped}%");
                        if (preg_match('/^cd-\d{4}-(\d+)$/i', $q, $mp)) {
                            $p->orWhere('id_pasien', (int) $mp[1]);
                        }
                    })->orWhereHas('catatan.detailTindakan', fn ($dt) => $dt->where('nama_tindakan', 'like', "%{$qEscaped}%"));

                    if (preg_match('/^(?:tx-?)?(\d+)$/i', $q, $m)) {
                        $w->orWhere('transaksi.id_transaksi', (int) $m[1]);
                    }
                });
            });

        $pendapatan = (int) (clone $query)->where('transaksi.status_pembayaran', 'lunas')->sum('transaksi.total_harga');
        $pendapatanCash = (int) (clone $query)->where('transaksi.status_pembayaran', 'lunas')->whereRaw('LOWER(transaksi.metode_pembayaran) = ?', ['cash'])->sum('transaksi.total_harga');
        $pendapatanTransfer = (int) (clone $query)->where('transaksi.status_pembayaran', 'lunas')->whereRaw('LOWER(transaksi.metode_pembayaran) = ?', ['transfer'])->sum('transaksi.total_harga');
        $belumBayarTotal = (int) (clone $query)->where('transaksi.status_pembayaran', '!=', 'lunas')->sum('transaksi.total_harga');
        $belumBayarCount = (clone $query)->where('transaksi.status_pembayaran', '!=', 'lunas')->count();
        $lunasCount = (clone $query)->where('transaksi.status_pembayaran', 'lunas')->count();
        $jumlah = (clone $query)->count();

        $transaksi = $query->with(['catatan.rekamMedis.pasien', 'catatan.detailTindakan'])->latest('transaksi.id_transaksi')->paginate(10)->withQueryString();

        return view('admin.keuangan.index', compact(
            'transaksi', 'periode', 'status', 'metode', 'dari', 'sampai', 'q',
            'pendapatan', 'pendapatanCash', 'pendapatanTransfer', 'belumBayarTotal', 'belumBayarCount', 'lunasCount', 'jumlah'
        ));
    }
}
