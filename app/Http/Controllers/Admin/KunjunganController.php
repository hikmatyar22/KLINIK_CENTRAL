<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Pasien;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $q = mb_substr(trim((string) $request->query('q')), 0, 100);
        $qEscaped = addcslashes($q, '%_\\');
        $status = $request->query('status');
        $pasien = null;

        if ($request->filled('pasien')) {
            $pasien = Pasien::with('rekamMedis')->whereHas('catatanKunjungan')->find($request->integer('pasien'));
            if (! $pasien) {
                return redirect()->route('admin.kunjungan.index')->with('error', 'Pasien belum memiliki riwayat kunjungan.');
            }
        }

        $kunjungan = CatatanKunjungan::with([
            'rekamMedis' => fn ($r) => $r->with('pasien')
                ->withCount('catatanKunjungan')
                ->withCount([
                    'catatanKunjungan as belum_bayar_count' => fn ($ck) => $ck->where(fn ($w) => $w
                        ->doesntHave('transaksi')
                        ->orWhereHas('transaksi', fn ($t) => $t->where('status_pembayaran', '!=', 'lunas'))
                    ),
                ]),
            'dokter',
            'detailTindakan',
            'transaksi',
        ])
            ->when($pasien, fn ($s) => $s->whereHas('rekamMedis', fn ($r) => $r->where('id_pasien', $pasien->id_pasien)))
            ->when(! $pasien, fn ($s) => $s->whereNotExists(function ($sub) {
                $sub->from('catatan_kunjungan as c2')
                    ->whereColumn('c2.id_rekam_medis', 'catatan_kunjungan.id_rekam_medis')
                    ->where(function ($w) {
                        $w->whereColumn('c2.tanggal_periksa', '>', 'catatan_kunjungan.tanggal_periksa')
                            ->orWhere(function ($w2) {
                                $w2->whereColumn('c2.tanggal_periksa', 'catatan_kunjungan.tanggal_periksa')
                                    ->whereColumn('c2.id_catatan', '>', 'catatan_kunjungan.id_catatan');
                            });
                    });
            }))
            ->when($q !== '', fn ($s) => $s->where(function ($w) use ($q, $qEscaped) {
                $w->whereHas('rekamMedis.pasien', function ($p) use ($q, $qEscaped) {
                    $p->where('nama_pasien', 'like', "%{$qEscaped}%")
                        ->orWhere('no_handphone', 'like', "%{$qEscaped}%");
                    if (preg_match('/^cd-\d{4}-(\d+)$/i', $q, $mp)) {
                        $p->orWhere('id_pasien', (int) $mp[1]);
                    } elseif (preg_match('/^\d+$/', $q)) {
                        $p->orWhere('id_pasien', (int) $q);
                    }
                })
                    ->orWhereHas('dokter', fn ($d) => $d->where('nama_lengkap', 'like', "%{$qEscaped}%"))
                    ->orWhere('diagnosa', 'like', "%{$qEscaped}%")
                    ->orWhereHas('detailTindakan', fn ($dt) => $dt->where('nama_tindakan', 'like', "%{$qEscaped}%"))
                    ->orWhereHas('rekamMedis.catatanKunjungan', function ($ck) use ($qEscaped) {
                        $ck->where('diagnosa', 'like', "%{$qEscaped}%")
                            ->orWhereHas('dokter', fn ($d) => $d->where('nama_lengkap', 'like', "%{$qEscaped}%"))
                            ->orWhereHas('detailTindakan', fn ($dt) => $dt->where('nama_tindakan', 'like', "%{$qEscaped}%"));
                    });
            }))
            ->when($status === 'belum_bayar', function ($s) use ($pasien) {
                if ($pasien) {
                    $s->where(function ($w) {
                        $w->doesntHave('transaksi')
                            ->orWhereHas('transaksi', fn ($t) => $t->where('status_pembayaran', '!=', 'lunas'));
                    });
                } else {
                    $s->whereHas('rekamMedis.catatanKunjungan', function ($ck) {
                        $ck->where(function ($w) {
                            $w->doesntHave('transaksi')
                                ->orWhereHas('transaksi', fn ($t) => $t->where('status_pembayaran', '!=', 'lunas'));
                        });
                    });
                }
            })
            ->when($status === 'lunas', function ($s) use ($pasien) {
                if ($pasien) {
                    $s->whereHas('transaksi', fn ($t) => $t->where('status_pembayaran', 'lunas'));
                } else {
                    $s->whereDoesntHave('rekamMedis.catatanKunjungan', function ($ck) {
                        $ck->where(function ($w) {
                            $w->doesntHave('transaksi')
                                ->orWhereHas('transaksi', fn ($t) => $t->where('status_pembayaran', '!=', 'lunas'));
                        });
                    });
                }
            })
            ->when(
                $pasien,
                fn ($s) => $s->latest('tanggal_periksa')->latest('id_catatan'),
                fn ($s) => $s->orderByRaw('(SELECT LOWER(p.nama_pasien) FROM rekam_medis rm JOIN pasien p ON p.id_pasien = rm.id_pasien WHERE rm.id_rekam_medis = catatan_kunjungan.id_rekam_medis) ASC')
            )
            ->paginate(10)->withQueryString();

        return view('admin.kunjungan.index', compact('kunjungan', 'q', 'status', 'pasien'));
    }

    public function show(CatatanKunjungan $catatan)
    {
        $catatan->load(['rekamMedis.pasien', 'dokter', 'detailTindakan.tindakan', 'transaksi']);

        return view('kunjungan.show', [
            'c' => $catatan,
            'kembali' => route('admin.kunjungan.index', ['pasien' => $catatan->rekamMedis->id_pasien]),
        ]);
    }

    public function edit(CatatanKunjungan $catatan)
    {
        return view('admin.kunjungan.edit', ['c' => $catatan->load(['rekamMedis.pasien', 'dokter', 'detailTindakan.tindakan', 'transaksi'])]);
    }
}
