<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Penjadwalan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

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

        $jadwalBulan = Penjadwalan::with(['pasien', 'dokter', 'catatan.transaksi', 'catatan.detailTindakan'])
            ->whereDate('tanggal_kunjungan', '>=', $awalBulan->toDateString())
            ->whereDate('tanggal_kunjungan', '<=', $akhirBulan->toDateString())
            ->orderBy('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->get();

        $perTanggal = $jadwalBulan->groupBy(fn (Penjadwalan $j) => $j->tanggal_kunjungan->toDateString());
        $jadwalHariIni = $perTanggal->get($tanggal, collect());

        $selesaiCount = $jadwalBulan->filter(
            fn (Penjadwalan $j) => $j->status_antrian === 'selesai' || $j->catatan?->transaksi?->status_pembayaran === 'lunas'
        )->count();

        $stat = [
            'bulan_ini' => $jadwalBulan->count(),
            'menunggu' => $jadwalBulan->count() - $selesaiCount,
            'selesai' => $selesaiCount,
        ];

        $jadwalAktifMap = Penjadwalan::where('status_antrian', '!=', 'selesai')
            ->whereDoesntHave('catatan.transaksi', fn ($t) => $t->where('status_pembayaran', 'lunas'))
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id_jadwal')
            ->get()
            ->keyBy('id_pasien');

        $pasienBelumBayarIds = CatatanKunjungan::where(function ($q) {
            $q->doesntHave('transaksi')
                ->orWhereHas('transaksi', fn ($t) => $t->where('status_pembayaran', '!=', 'lunas'));
        })
            ->join('rekam_medis as rm', 'rm.id_rekam_medis', '=', 'catatan_kunjungan.id_rekam_medis')
            ->distinct()
            ->pluck('rm.id_pasien')
            ->flip();

        return view('admin.jadwal.index', [
            'jadwalBulan' => $jadwalBulan,
            'perTanggal' => $perTanggal,
            'jadwal' => $jadwalHariIni,
            'stat' => $stat,
            'tanggal' => $tanggal,
            'mode' => $mode,
            'awalBulan' => $awalBulan,
            'akhirBulan' => $akhirBulan,
            'pasienList' => Pasien::where('status', 'aktif')->orderBy('nama_pasien')->get(['id_pasien', 'nama_pasien', 'no_handphone', 'created_at']),
            'jadwalAktifMap' => $jadwalAktifMap,
            'pasienBelumBayarIds' => $pasienBelumBayarIds,
            'dokterList' => Dokter::orderBy('nama_lengkap')->get(['id_dokter', 'nama_lengkap']),
            'nextKode' => 'JAD-'.str_pad((Penjadwalan::max('id_jadwal') ?? 0) + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $error = DB::transaction(function () use ($data) {
            Dokter::whereKey($data['id_dokter'])->lockForUpdate()->first();

            if ($jadwalAktif = $this->cariJadwalAktif($data)) {
                return ['id_pasien' => $this->pesanJadwalAktif($jadwalAktif)];
            }
            if (Penjadwalan::bentrok((int) $data['id_dokter'], $data['tanggal_kunjungan'], $data['jam_kunjungan'])) {
                return ['jam_kunjungan' => 'Jadwal bentrok: perawat sudah memiliki jadwal pada tanggal dan jam ini'];
            }

            Penjadwalan::create($data + ['id_admin' => auth('admin')->id()]);

            return null;
        });

        if ($error !== null) {
            return back()->withInput()->withErrors($error);
        }

        return redirect()->route('admin.jadwal.index', ['tanggal' => $data['tanggal_kunjungan']])->with('success', 'Jadwal kunjungan berhasil dibuat');
    }

    public function update(Request $request, Penjadwalan $jadwal)
    {
        if ($jadwal->status_antrian === 'selesai' || $jadwal->catatan()->exists()) {
            return back()->with('error', 'Jadwal yang sudah diperiksa atau selesai tidak dapat diubah.');
        }

        $data = $this->validated($request, $jadwal);

        $error = DB::transaction(function () use ($data, $jadwal) {
            Dokter::whereKey($data['id_dokter'])->lockForUpdate()->first();

            $freshJadwal = Penjadwalan::whereKey($jadwal->id_jadwal)->lockForUpdate()->first();
            if (! $freshJadwal || $freshJadwal->status_antrian === 'selesai' || $freshJadwal->catatan()->exists()) {
                return ['_locked' => 'Jadwal yang sudah diperiksa atau selesai tidak dapat diubah.'];
            }

            if ($jadwalAktif = $this->cariJadwalAktif($data, $jadwal->id_jadwal)) {
                return ['id_pasien' => $this->pesanJadwalAktif($jadwalAktif)];
            }
            if (Penjadwalan::bentrok((int) $data['id_dokter'], $data['tanggal_kunjungan'], $data['jam_kunjungan'], $jadwal->id_jadwal)) {
                return ['jam_kunjungan' => 'Jadwal bentrok: perawat sudah memiliki jadwal pada tanggal dan jam ini'];
            }

            $freshJadwal->update($data);

            return null;
        });

        if ($error !== null) {
            if (isset($error['_locked'])) {
                return back()->with('error', $error['_locked']);
            }

            return back()->withInput()->withErrors($error);
        }

        return redirect()->route('admin.jadwal.index', ['tanggal' => $data['tanggal_kunjungan']])->with('success', 'Jadwal berhasil diubah');
    }

    public function destroy(Request $request, Penjadwalan $jadwal)
    {
        if ($jadwal->status_antrian === 'selesai' || $jadwal->catatan()->exists()) {
            return back()->with('error', 'Jadwal yang sudah diperiksa atau selesai tidak dapat dihapus.');
        }

        $deletedInfo = [
            'id_jadwal' => $jadwal->id_jadwal,
            'kode_jadwal' => $jadwal->kode_jadwal,
            'id_pasien' => $jadwal->id_pasien,
            'id_admin' => auth('admin')->id(),
            'ip' => $request->ip(),
        ];

        $jadwal->delete();

        Log::channel('security')->info('jadwal_deleted', $deletedInfo);

        return back()->with('success', 'Jadwal berhasil dihapus');
    }

    private function validated(Request $request, ?Penjadwalan $jadwal = null): array
    {
        $pasienRule = Rule::exists('pasien', 'id_pasien');
        if ($jadwal === null || (int) $request->input('id_pasien') !== (int) $jadwal->id_pasien) {
            $pasienRule = $pasienRule->where('status', 'aktif');
        }

        $data = $request->validate([
            'id_pasien' => ['required', $pasienRule],
            'id_dokter' => ['required', 'exists:dokter,id_dokter'],
            'tanggal_kunjungan' => ['required', 'date', ...($jadwal === null || $request->input('tanggal_kunjungan') !== $jadwal->tanggal_kunjungan->toDateString() ? ['after_or_equal:today'] : [])],
            'jam_kunjungan' => ['required', 'date_format:H:i'],
        ], [
            'id_pasien.required' => 'Silakan pilih pasien terlebih dahulu.',
            'id_pasien.exists' => 'Data pasien yang dipilih tidak ditemukan di sistem.',
            'id_dokter.required' => 'Silakan pilih perawat pemeriksa terlebih dahulu.',
            'id_dokter.exists' => 'Data perawat yang dipilih tidak ditemukan di sistem.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh dipilih pada tanggal yang sudah lewat.',
            'jam_kunjungan.required' => 'Waktu kunjungan wajib diisi.',
            'jam_kunjungan.date_format' => 'Format waktu kunjungan harus Jam:Menit (contoh: 09:00).',
        ]);
        $data['jam_kunjungan'] .= ':00';
        $data['prioritas'] = 'normal';
        $data['status_antrian'] = $jadwal?->status_antrian ?? 'menunggu';

        return $data;
    }

    private function cariJadwalAktif(array $data, ?int $exceptId = null): ?Penjadwalan
    {
        if ($data['status_antrian'] === 'selesai') {
            return null;
        }

        return Penjadwalan::where('id_pasien', $data['id_pasien'])
            ->where('status_antrian', '!=', 'selesai')
            ->whereDoesntHave('catatan.transaksi', fn ($t) => $t->where('status_pembayaran', 'lunas'))
            ->when($exceptId, fn ($q) => $q->where('id_jadwal', '!=', $exceptId))
            ->latest('tanggal_kunjungan')
            ->first();
    }

    private function pesanJadwalAktif(Penjadwalan $j): string
    {
        $tgl = $j->tanggal_kunjungan->copy()->locale('id')->translatedFormat('d F Y');
        $jam = substr((string) $j->jam_kunjungan, 0, 5);

        return "Pasien sudah memiliki jadwal aktif ({$j->kode_jadwal}) pada {$tgl} pukul {$jam}.";
    }

    private function conflict()
    {
        return back()->withInput()->withErrors(['jam_kunjungan' => 'Jadwal bentrok: perawat sudah memiliki jadwal pada tanggal dan jam ini']);
    }
}
