<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Penjadwalan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RekamMedisController extends Controller
{
    public function simpanBiaya(Request $request, CatatanKunjungan $catatan)
    {
        $details = $catatan->detailTindakan()->with('tindakan')->get();
        $transaksiLama = $catatan->transaksi;
        $sudahLunas = $transaksiLama?->status_pembayaran === 'lunas';

        if ($sudahLunas) {
            $request->merge(['status_pembayaran' => 'lunas']);
        } elseif (! $request->filled('status_pembayaran')) {
            $request->merge(['status_pembayaran' => 'lunas']);
        }

        foreach (['harga_tindakan', 'harga_custom'] as $fieldKey) {
            if (is_array($request->input($fieldKey))) {
                $normalized = [];
                foreach ($request->input($fieldKey) as $k => $v) {
                    $normalized[$k] = (is_string($v) && preg_match('/^\d{1,3}(\.\d{3})+$/', trim($v)))
                        ? str_replace('.', '', trim($v))
                        : $v;
                }
                $request->merge([$fieldKey => $normalized]);
            }
        }

        if ($request->input('status_pembayaran') === 'belum_bayar') {
            $request->merge(['metode_pembayaran' => null]);
        }

        $rules = [
            'status_pembayaran' => 'required|in:belum_bayar,lunas',
            'metode_pembayaran' => 'required_if:status_pembayaran,lunas|nullable|in:cash,transfer',
        ];

        foreach ($details as $d) {
            if ($d->isHargaTetap()) {
                continue;
            }
            if ($request->has("harga_tindakan.{$d->id_detail}")) {
                $rules["harga_tindakan.{$d->id_detail}"] = 'required|integer|min:0|max:100000000';
            } else {
                $rules["harga_custom.{$d->id_detail}"] = 'required|integer|min:0|max:100000000';
            }
        }

        $data = $request->validate($rules, [
            'harga_tindakan.*.required' => 'Nominal harga tindakan wajib diisi.',
            'harga_tindakan.*.integer' => 'Nominal harga tindakan harus berupa angka bulat (Rupiah).',
            'harga_tindakan.*.min' => 'Nominal harga tindakan tidak boleh kurang dari Rp 0.',
            'harga_tindakan.*.max' => 'Nominal harga tindakan melebihi batas maksimum (Rp 100.000.000).',
            'harga_custom.*.required' => 'Nominal harga tindakan lainnya (custom) wajib diisi.',
            'harga_custom.*.integer' => 'Nominal harga tindakan harus berupa angka bulat (Rupiah).',
            'harga_custom.*.min' => 'Nominal harga tindakan tidak boleh kurang dari Rp 0.',
            'harga_custom.*.max' => 'Nominal harga tindakan melebihi batas maksimum (Rp 100.000.000).',
            'status_pembayaran.required' => 'Status pembayaran wajib dipilih.',
            'status_pembayaran.in' => 'Status pembayaran tidak valid.',
            'metode_pembayaran.required_if' => 'Silakan pilih metode pembayaran (Cash atau Transfer) untuk melunasi tagihan.',
            'metode_pembayaran.in' => 'Metode pembayaran harus berupa Cash atau Transfer.',
        ]);

        $transaksi = DB::transaction(function () use ($details, $data, $catatan, $transaksiLama) {
            CatatanKunjungan::whereKey($catatan->id_catatan)->lockForUpdate()->first();

            foreach ($details as $d) {
                if ($d->isHargaTetap()) {
                    $d->harga ??= $d->tindakan->harga;
                    $d->save();
                } elseif (isset($data['harga_tindakan'][$d->id_detail])) {
                    $d->update(['harga' => (int) $data['harga_tindakan'][$d->id_detail]]);
                } elseif (isset($data['harga_custom'][$d->id_detail])) {
                    $d->update(['harga' => (int) $data['harga_custom'][$d->id_detail]]);
                }
            }
            unset($data['harga_tindakan'], $data['harga_custom']);

            $data['total_harga'] = $catatan->totalHarga();
            if ($data['status_pembayaran'] === 'lunas') {
                $data['tanggal_pembayaran'] = $transaksiLama?->tanggal_pembayaran ?? today();
            } else {
                $data['metode_pembayaran'] = null;
                $data['tanggal_pembayaran'] = null;
            }

            $trx = Transaksi::updateOrCreate(['id_catatan' => $catatan->id_catatan], $data + ['id_admin' => auth('admin')->id()]);

            $statusJadwal = $trx->status_pembayaran === 'lunas' ? 'selesai' : 'dalam_perawatan';
            $jadwal = $catatan->jadwal ?? Penjadwalan::where('id_pasien', $catatan->rekamMedis->id_pasien)
                ->where('id_dokter', $catatan->id_dokter)
                ->where('status_antrian', '!=', 'selesai')
                ->whereDoesntHave('catatan')
                ->latest('tanggal_kunjungan')
                ->first();
            if ($jadwal) {
                if (! $catatan->jadwal) {
                    $catatan->update(['id_jadwal' => $jadwal->id_jadwal]);
                }
                $jadwal->update(['status_antrian' => $statusJadwal]);
            }

            return $trx;
        });

        $totalLama = $transaksiLama ? (int) $transaksiLama->total_harga : null;
        $metodeLama = $transaksiLama?->metode_pembayaran;

        if ($sudahLunas) {
            Log::channel('security')->warning('transaksi_lunas_updated', [
                'id_transaksi' => $transaksi->id_transaksi,
                'kode' => $transaksi->kode,
                'id_catatan' => $catatan->id_catatan,
                'id_admin' => auth('admin')->id(),
                'old_total' => $totalLama,
                'new_total' => (int) $transaksi->total_harga,
                'old_metode' => $metodeLama,
                'new_metode' => $transaksi->metode_pembayaran,
                'ip' => $request->ip(),
            ]);
        } elseif ($transaksi->status_pembayaran === 'lunas') {
            Log::channel('security')->info('transaksi_settled', [
                'id_transaksi' => $transaksi->id_transaksi,
                'kode' => $transaksi->kode,
                'id_catatan' => $catatan->id_catatan,
                'id_admin' => auth('admin')->id(),
                'total_harga' => (int) $transaksi->total_harga,
                'metode' => $transaksi->metode_pembayaran,
                'ip' => $request->ip(),
            ]);
        }

        if ($transaksi->status_pembayaran === 'belum_bayar') {
            $pesan = $transaksi->wasRecentlyCreated
                ? "Tagihan berhasil disimpan dengan status Belum Bayar (Invoice {$transaksi->kode})."
                : "Data tagihan Belum Bayar (Invoice {$transaksi->kode}) berhasil diperbarui.";
        } else {
            $pesan = (! $sudahLunas)
                ? "Pembayaran berhasil diselesaikan (Lunas — Invoice {$transaksi->kode})."
                : "Data harga & pembayaran (Invoice {$transaksi->kode}) berhasil diperbarui.";
        }

        return redirect()->route('admin.kunjungan.show', $catatan)->with('success', $pesan);
    }
}
