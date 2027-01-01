<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatatanKunjungan;
use App\Models\Pasien;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class ExportController extends Controller
{
    private const CLINIC_NAME = 'Central Dental Care';

    private const CLINIC_SUBTITLE = 'Klinik Pelayanan Kesehatan, Perawatan, dan Pemeriksaan Gigi & Mulut';

    private const CLINIC_ADDRESS = 'Jl. Pembangunan, Kawat, Kec. Tayan Hilir, Kabupaten Sanggau, Kalimantan Barat 78564';

    private const CLINIC_PHONE = '0895-1852-4129';

    private const CLINIC_INSTAGRAM = '@central.dentalcare';

    private function validDate(?string $val): ?string
    {
        if (! $val || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $val) || ! strtotime($val)) {
            return null;
        }

        return $val;
    }

    private function logoDataUri(): string
    {
        $path = public_path('logo-central-dental.jpg');
        if (is_file($path)) {
            return 'data:image/jpeg;base64,'.base64_encode((string) file_get_contents($path));
        }

        return '';
    }

    public function pasien(Request $request)
    {
        $format = strtolower((string) $request->query('format', 'pdf'));
        Log::channel('security')->info('export_pasien', [
            'format' => $format,
            'id_admin' => auth('admin')->id(),
            'ip' => $request->ip(),
        ]);
        $pasienList = Pasien::orderByRaw('LOWER(nama_pasien) ASC')->orderBy('id_pasien')->get();

        $totalPasien = $pasienList->count();
        $jmlLaki = $pasienList->where('jenis_kelamin', 'L')->count();
        $jmlPerempuan = $pasienList->where('jenis_kelamin', 'P')->count();

        $rows = [];
        foreach ($pasienList as $idx => $p) {
            $rows[] = [
                'no' => (string) ($idx + 1),
                'kode' => $p->kode_pasien,
                'nama' => $p->nama_pasien,
                'lahir' => $p->tanggal_lahir->format('d/m/Y').' ('.$p->usia.' Tahun)',
                'gender' => $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'pekerjaan' => $p->pekerjaan ?: '-',
                'hp' => $p->no_handphone,
                'alamat' => preg_replace('/\s+/', ' ', trim((string) $p->alamat)),
            ];
        }

        $minRows = max(10, count($rows));
        for ($i = count($rows); $i < $minRows; $i++) {
            $rows[] = [
                'no' => (string) ($i + 1),
                'kode' => '',
                'nama' => '',
                'lahir' => '',
                'gender' => '',
                'pekerjaan' => '',
                'hp' => '',
                'alamat' => '',
            ];
        }

        $meta = [
            'title' => 'DATA PASIEN TERDAFTAR',
            'subtitle' => 'Daftar identitas pribadi, tanggal lahir, pekerjaan, nomor telepon, dan alamat tempat tinggal pasien',
            'info_line' => "Total Terdaftar: {$totalPasien} Pasien  ({$jmlLaki} Laki-laki, {$jmlPerempuan} Perempuan)",
        ];

        $cols = [
            ['key' => 'no', 'label' => 'No.', 'width' => 32, 'align' => 'center', 'bold' => false],
            ['key' => 'kode', 'label' => 'ID Pasien', 'width' => 74, 'align' => 'left', 'bold' => true],
            ['key' => 'nama', 'label' => 'Nama Lengkap', 'width' => 126, 'align' => 'left', 'bold' => true],
            ['key' => 'lahir', 'label' => 'Tanggal Lahir & Usia', 'width' => 120, 'align' => 'left', 'bold' => false],
            ['key' => 'gender', 'label' => 'Jenis Kelamin', 'width' => 74, 'align' => 'left', 'bold' => false],
            ['key' => 'pekerjaan', 'label' => 'Pekerjaan', 'width' => 94, 'align' => 'left', 'bold' => false],
            ['key' => 'hp', 'label' => 'No. Handphone', 'width' => 86, 'align' => 'left', 'bold' => false],
            ['key' => 'alamat', 'label' => 'Alamat Lengkap', 'width' => 164, 'align' => 'left', 'bold' => false],
        ];

        if ($format === 'word' || $format === 'doc') {
            return $this->downloadThemedWord($rows, $cols, $meta, 'data-pasien-central-dental-care-'.date('Ymd').'.doc');
        }
        if (in_array($format, ['excel', 'xls', 'xlsx'], true)) {
            $excelCols = [
                ['label' => 'No', 'type' => 'int', 'min' => 6, 'max' => 8],
                ['label' => 'ID Pasien', 'type' => 'text_center', 'min' => 14, 'max' => 18],
                ['label' => 'Nama Lengkap', 'type' => 'text', 'min' => 22, 'max' => 34],
                ['label' => 'Tanggal Lahir', 'type' => 'text_center', 'min' => 15, 'max' => 16],
                ['label' => 'Usia (Tahun)', 'type' => 'int', 'min' => 13, 'max' => 14],
                ['label' => 'Jenis Kelamin', 'type' => 'text_center', 'min' => 15, 'max' => 16],
                ['label' => 'Pekerjaan', 'type' => 'text', 'min' => 16, 'max' => 26],
                ['label' => 'No. Handphone', 'type' => 'text', 'min' => 16, 'max' => 20],
                ['label' => 'Alamat Lengkap', 'type' => 'text', 'min' => 28, 'max' => 46],
            ];

            $excelRows = [];
            foreach ($pasienList as $idx => $p) {
                $excelRows[] = [
                    $idx + 1,
                    $p->kode_pasien,
                    $p->nama_pasien,
                    $p->tanggal_lahir->format('d/m/Y'),
                    (int) $p->usia,
                    $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    $p->pekerjaan ?: '-',
                    $p->no_handphone,
                    preg_replace('/\s+/', ' ', trim((string) $p->alamat)),
                ];
            }

            $subtitle = 'Diekspor pada '.now()->locale('id')->translatedFormat('d F Y, H:i')." WIB | Total: {$totalPasien} pasien ({$jmlLaki} Laki-laki, {$jmlPerempuan} Perempuan)";

            return $this->downloadTabularXlsx(
                'Data Pasien',
                'Data Pasien Terdaftar - Central Dental Care',
                $subtitle,
                $excelCols,
                $excelRows,
                [],
                'data-pasien-central-dental-care-'.date('Ymd').'.xlsx'
            );
        }

        return $this->downloadThemedPdf($rows, $cols, $meta, 'data-pasien-central-dental-care-'.date('Ymd').'.pdf');
    }

    public function kunjungan(Request $request)
    {
        $format = strtolower((string) $request->query('format', 'pdf'));
        $catatanList = CatatanKunjungan::with(['rekamMedis.pasien', 'dokter', 'detailTindakan', 'transaksi'])
            ->latest('tanggal_periksa')
            ->latest('id_catatan')
            ->get();

        $totalKunjungan = $catatanList->count();
        $pasienUnik = $catatanList->pluck('rekamMedis.id_pasien')->unique()->count();

        $rows = [];
        foreach ($catatanList as $idx => $c) {
            $p = $c->rekamMedis->pasien;
            $t = $c->transaksi;
            $tindakanStr = $c->detailTindakan->pluck('nama_tindakan')->implode(', ') ?: '-';
            $statusStr = ($t && $t->status_pembayaran === 'lunas')
                ? $t->total_rupiah.' (Lunas)'
                : 'Belum Lunas';

            $rows[] = [
                'no' => (string) ($idx + 1),
                'tanggal' => $c->tanggal_periksa->format('d/m/Y'),
                'kode' => $p->kode_pasien,
                'nama' => $p->nama_pasien,
                'dokter' => $c->dokter->nama_lengkap,
                'diagnosa' => preg_replace('/\s+/', ' ', trim((string) $c->diagnosa)),
                'tindakan' => preg_replace('/\s+/', ' ', trim($tindakanStr)),
                'status' => $statusStr,
            ];
        }

        $minRows = max(10, count($rows));
        for ($i = count($rows); $i < $minRows; $i++) {
            $rows[] = [
                'no' => (string) ($i + 1),
                'tanggal' => '',
                'kode' => '',
                'nama' => '',
                'dokter' => '',
                'diagnosa' => '',
                'tindakan' => '',
                'status' => '',
            ];
        }

        $meta = [
            'title' => 'DATA RIWAYAT KUNJUNGAN & PEMERIKSAAN PASIEN',
            'subtitle' => 'Daftar riwayat pemeriksaan pasien, hasil diagnosa perawat gigi, tindakan perawatan, dan status pembayaran',
            'info_line' => "Total Riwayat: {$totalKunjungan} Kunjungan  |  Jumlah Pasien: {$pasienUnik} Pasien",
        ];

        $cols = [
            ['key' => 'no', 'label' => 'No.', 'width' => 32, 'align' => 'center', 'bold' => false],
            ['key' => 'tanggal', 'label' => 'Tanggal', 'width' => 66, 'align' => 'left', 'bold' => false],
            ['key' => 'kode', 'label' => 'ID Pasien', 'width' => 74, 'align' => 'left', 'bold' => true],
            ['key' => 'nama', 'label' => 'Nama Lengkap', 'width' => 116, 'align' => 'left', 'bold' => true],
            ['key' => 'dokter', 'label' => 'Perawat Pemeriksa', 'width' => 112, 'align' => 'left', 'bold' => false],
            ['key' => 'diagnosa', 'label' => 'Diagnosa Pemeriksaan', 'width' => 114, 'align' => 'left', 'bold' => false],
            ['key' => 'tindakan', 'label' => 'Tindakan Perawatan', 'width' => 138, 'align' => 'left', 'bold' => false],
            ['key' => 'status', 'label' => 'Tagihan & Status', 'width' => 118, 'align' => 'left', 'bold' => true],
        ];

        if ($format === 'word' || $format === 'doc') {
            return $this->downloadThemedWord($rows, $cols, $meta, 'data-kunjungan-central-dental-care-'.date('Ymd').'.doc');
        }
        if (in_array($format, ['excel', 'xls', 'xlsx'], true)) {
            $excelCols = [
                ['label' => 'No', 'type' => 'int', 'min' => 6, 'max' => 8],
                ['label' => 'Tanggal Periksa', 'type' => 'text_center', 'min' => 16, 'max' => 18],
                ['label' => 'ID Pasien', 'type' => 'text_center', 'min' => 14, 'max' => 18],
                ['label' => 'Nama Pasien', 'type' => 'text', 'min' => 20, 'max' => 32],
                ['label' => 'Perawat Pemeriksa', 'type' => 'text', 'min' => 20, 'max' => 30],
                ['label' => 'Diagnosa', 'type' => 'text', 'min' => 22, 'max' => 38],
                ['label' => 'Tindakan Perawatan', 'type' => 'text', 'min' => 24, 'max' => 42],
                ['label' => 'Status Pembayaran', 'type' => 'text_center', 'min' => 18, 'max' => 20],
                ['label' => 'Total Tagihan (Rp)', 'type' => 'currency', 'min' => 18, 'max' => 22],
            ];

            $excelRows = [];
            $totalTagihanSemua = 0;
            foreach ($catatanList as $idx => $c) {
                $p = $c->rekamMedis->pasien;
                $t = $c->transaksi;
                $tindakanStr = $c->detailTindakan->pluck('nama_tindakan')->implode(', ') ?: '-';
                $statusBayar = ($t && $t->status_pembayaran === 'lunas') ? 'Lunas' : 'Belum Bayar';
                $tagihanAngka = $t ? (int) $t->total_harga : $c->totalHarga();
                $totalTagihanSemua += $tagihanAngka;

                $excelRows[] = [
                    $idx + 1,
                    $c->tanggal_periksa->format('d/m/Y'),
                    $p->kode_pasien,
                    $p->nama_pasien,
                    $c->dokter->nama_lengkap,
                    preg_replace('/\s+/', ' ', trim((string) $c->diagnosa)),
                    preg_replace('/\s+/', ' ', trim($tindakanStr)),
                    $statusBayar,
                    $tagihanAngka,
                ];
            }

            $dataStart = 6;
            $dataEnd = $dataStart + max(0, count($excelRows) - 1);
            $summaryRows = count($excelRows) > 0
                ? [[
                    'label' => 'Total Tagihan Kunjungan',
                    'formula' => "SUM(I{$dataStart}:I{$dataEnd})",
                    'value' => $totalTagihanSemua,
                ]]
                : [];

            $subtitle = 'Diekspor pada '.now()->locale('id')->translatedFormat('d F Y, H:i')." WIB | Total: {$totalKunjungan} kunjungan ({$pasienUnik} pasien)";

            return $this->downloadTabularXlsx(
                'Data Kunjungan',
                'Data Riwayat Kunjungan - Central Dental Care',
                $subtitle,
                $excelCols,
                $excelRows,
                $summaryRows,
                'data-kunjungan-central-dental-care-'.date('Ymd').'.xlsx'
            );
        }

        return $this->downloadThemedPdf($rows, $cols, $meta, 'data-kunjungan-central-dental-care-'.date('Ymd').'.pdf');
    }

    public function keuangan(Request $request)
    {
        $format = strtolower((string) $request->query('format', 'pdf'));
        Log::channel('security')->info('export_keuangan', [
            'format' => $format,
            'id_admin' => auth('admin')->id(),
            'ip' => $request->ip(),
        ]);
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

        $list = $query->with(['catatan.rekamMedis.pasien', 'catatan.detailTindakan'])
            ->latest('transaksi.id_transaksi')
            ->get();

        $lunasList = $list->where('status_pembayaran', 'lunas');
        $belumBayarList = $list->where('status_pembayaran', '!=', 'lunas');
        $totalPendapatan = (int) $lunasList->sum('total_harga');
        $totalBelumBayar = (int) $belumBayarList->sum('total_harga');
        $totalCash = (int) $lunasList->filter(fn ($t) => strtolower((string) $t->metode_pembayaran) === 'cash')->sum('total_harga');
        $totalTransfer = (int) $lunasList->filter(fn ($t) => strtolower((string) $t->metode_pembayaran) === 'transfer')->sum('total_harga');

        $rows = [];
        foreach ($list as $idx => $t) {
            $p = $t->catatan->rekamMedis->pasien;
            $rows[] = [
                'no' => (string) ($idx + 1),
                'kode' => $t->kode,
                'tanggal' => ($t->tanggal_pembayaran ?? $t->created_at)->format('d/m/Y'),
                'id_pasien' => $p->kode_pasien,
                'nama' => $p->nama_pasien,
                'tindakan' => preg_replace('/\s+/', ' ', trim($t->catatan->tindakan_gigi)),
                'metode' => $t->metode_pembayaran ? ucfirst($t->metode_pembayaran) : '-',
                'status' => $t->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Bayar',
                'total' => $t->total_rupiah,
            ];
        }

        $minRows = max(10, count($rows));
        for ($i = count($rows); $i < $minRows; $i++) {
            $rows[] = [
                'no' => (string) ($i + 1),
                'kode' => '',
                'tanggal' => '',
                'id_pasien' => '',
                'nama' => '',
                'tindakan' => '',
                'metode' => '',
                'status' => '',
                'total' => '',
            ];
        }

        $rp = fn (int $n) => 'Rp '.number_format($n, 0, ',', '.');
        $meta = [
            'title' => 'LAPORAN TRANSAKSI & PENDAPATAN KLINIK',
            'subtitle' => 'Rincian transaksi pembayaran pemeriksaan pasien serta rekapitulasi pemasukan kasir klinik',
            'info_line' => 'Transaksi: '.$list->count().'  |  Lunas: '.$rp($totalPendapatan).' (Cash '.$rp($totalCash).', Transfer '.$rp($totalTransfer).')  |  Belum Bayar: '.$rp($totalBelumBayar),
        ];

        $cols = [
            ['key' => 'no', 'label' => 'No.', 'width' => 28, 'align' => 'center', 'bold' => false],
            ['key' => 'kode', 'label' => 'ID Transaksi', 'width' => 66, 'align' => 'left', 'bold' => true],
            ['key' => 'tanggal', 'label' => 'Tanggal', 'width' => 62, 'align' => 'left', 'bold' => false],
            ['key' => 'id_pasien', 'label' => 'ID Pasien', 'width' => 70, 'align' => 'left', 'bold' => true],
            ['key' => 'nama', 'label' => 'Nama Lengkap', 'width' => 112, 'align' => 'left', 'bold' => true],
            ['key' => 'tindakan', 'label' => 'Tindakan Perawatan', 'width' => 192, 'align' => 'left', 'bold' => false],
            ['key' => 'metode', 'label' => 'Metode', 'width' => 62, 'align' => 'left', 'bold' => false],
            ['key' => 'status', 'label' => 'Status', 'width' => 76, 'align' => 'left', 'bold' => true],
            ['key' => 'total', 'label' => 'Total Tagihan', 'width' => 102, 'align' => 'left', 'bold' => true],
        ];

        if ($format === 'word' || $format === 'doc') {
            return $this->downloadThemedWord($rows, $cols, $meta, 'laporan-keuangan-central-dental-care-'.date('Ymd').'.doc');
        }
        if (in_array($format, ['excel', 'xls', 'xlsx'], true)) {
            $excelCols = [
                ['label' => 'No', 'type' => 'int', 'min' => 6, 'max' => 8],
                ['label' => 'ID Transaksi', 'type' => 'text_center', 'min' => 14, 'max' => 18],
                ['label' => 'Tanggal', 'type' => 'text_center', 'min' => 13, 'max' => 15],
                ['label' => 'ID Pasien', 'type' => 'text_center', 'min' => 14, 'max' => 18],
                ['label' => 'Nama Pasien', 'type' => 'text', 'min' => 20, 'max' => 32],
                ['label' => 'Tindakan Perawatan', 'type' => 'text', 'min' => 26, 'max' => 44],
                ['label' => 'Metode Pembayaran', 'type' => 'text_center', 'min' => 18, 'max' => 20],
                ['label' => 'Status Pembayaran', 'type' => 'text_center', 'min' => 18, 'max' => 20],
                ['label' => 'Total Tagihan (Rp)', 'type' => 'currency', 'min' => 18, 'max' => 22],
            ];

            $excelRows = [];
            foreach ($list as $idx => $t) {
                $p = $t->catatan->rekamMedis->pasien;
                $excelRows[] = [
                    $idx + 1,
                    $t->kode,
                    ($t->tanggal_pembayaran ?? $t->created_at)->format('d/m/Y'),
                    $p->kode_pasien,
                    $p->nama_pasien,
                    preg_replace('/\s+/', ' ', trim($t->catatan->tindakan_gigi)),
                    $t->metode_pembayaran ? ucfirst($t->metode_pembayaran) : '-',
                    $t->status_pembayaran === 'lunas' ? 'Lunas' : 'Belum Bayar',
                    (int) $t->total_harga,
                ];
            }

            $dataStart = 6;
            $dataEnd = $dataStart + max(0, count($excelRows) - 1);
            $summaryRows = count($excelRows) > 0
                ? [
                    [
                        'label' => 'Total Pendapatan Cash (Lunas)',
                        'formula' => "SUMIFS(I{$dataStart}:I{$dataEnd},H{$dataStart}:H{$dataEnd},\"Lunas\",G{$dataStart}:G{$dataEnd},\"Cash\")",
                        'value' => $totalCash,
                    ],
                    [
                        'label' => 'Total Pendapatan Transfer (Lunas)',
                        'formula' => "SUMIFS(I{$dataStart}:I{$dataEnd},H{$dataStart}:H{$dataEnd},\"Lunas\",G{$dataStart}:G{$dataEnd},\"Transfer\")",
                        'value' => $totalTransfer,
                    ],
                    [
                        'label' => 'Total Pendapatan Lunas',
                        'formula' => "SUMIF(H{$dataStart}:H{$dataEnd},\"Lunas\",I{$dataStart}:I{$dataEnd})",
                        'value' => $totalPendapatan,
                    ],
                    [
                        'label' => 'Total Tagihan Belum Bayar',
                        'formula' => "SUMIF(H{$dataStart}:H{$dataEnd},\"Belum Bayar\",I{$dataStart}:I{$dataEnd})",
                        'value' => $totalBelumBayar,
                    ],
                ]
                : [];

            $subtitle = 'Diekspor pada '.now()->locale('id')->translatedFormat('d F Y, H:i').' WIB | Total Transaksi: '.$list->count().' ('.$lunasList->count().' Lunas, '.$belumBayarList->count().' Belum Bayar)';

            return $this->downloadTabularXlsx(
                'Data Keuangan',
                'Laporan Data Keuangan - Central Dental Care',
                $subtitle,
                $excelCols,
                $excelRows,
                $summaryRows,
                'laporan-keuangan-central-dental-care-'.date('Ymd').'.xlsx'
            );
        }

        return $this->downloadThemedPdf($rows, $cols, $meta, 'laporan-keuangan-central-dental-care-'.date('Ymd').'.pdf');
    }

    public function detailKunjungan(Request $request, CatatanKunjungan $catatan)
    {
        $catatan->load(['rekamMedis.pasien', 'dokter', 'detailTindakan.tindakan', 'transaksi']);
        $format = strtolower((string) $request->query('format', 'pdf'));
        Log::channel('security')->info('export_detail_kunjungan', [
            'id_catatan' => $catatan->id_catatan,
            'format' => $format,
            'id_admin' => auth('admin')->id(),
            'ip' => $request->ip(),
        ]);

        if ($format === 'word' || $format === 'doc') {
            return $this->downloadDetailKunjunganWord($catatan);
        }
        if (in_array($format, ['excel', 'xls', 'xlsx'], true)) {
            return $this->downloadDetailKunjunganExcel($catatan);
        }

        return $this->downloadDetailKunjunganPdf($catatan);
    }

    private function downloadDetailKunjunganWord(CatatanKunjungan $c)
    {
        $p = $c->rekamMedis->pasien;
        $m = $c->rekamMedis;
        $t = $c->transaksi;
        $permukaan = $c->permukaan_terpilih;

        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $tanggalTtd = now()->locale('id')->translatedFormat('d F Y');
        $tanggalPeriksa = $c->tanggal_periksa->copy()->locale('id')->translatedFormat('d F Y');
        $dokterNama = $c->dokter->nama_lengkap ?? '-';
        $tekananDarah = $c->tekanan_darah ?: ($m?->tekanan_darah ?: '-');
        $riwayatPenyakit = ($m?->riwayat_penyakit && $m->riwayat_penyakit !== '-') ? $m->riwayat_penyakit : 'Tidak ada';
        $alergi = $m?->alergi ?: 'Tidak ada';
        $ringkasGigi = collect($permukaan)->map(fn ($sisi, $g) => 'Gigi '.$g.' ('.implode(', ', $sisi).')')->implode(' · ') ?: '-';
        $genderLabel = $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';

        $logoUri = $this->logoDataUri();
        $logoImgHtml = $logoUri !== ''
            ? '<img src="'.$logoUri.'" width="62" height="62" style="display:block;border-radius:10px;border:1px solid #0BA4C5;" alt="Logo Central Dental Care">'
            : '';

        $barisOdontogram = [
            ['kiri' => range(18, 11), 'kanan' => range(21, 28)],
            ['kiri' => range(55, 51), 'kanan' => range(61, 65)],
            ['kiri' => range(85, 81), 'kanan' => range(71, 75)],
            ['kiri' => range(48, 41), 'kanan' => range(31, 38)],
        ];

        $odontogramRowsHtml = '';
        foreach ($barisOdontogram as $bIdx => $baris) {
            $kiriCells = '';
            foreach ($baris['kiri'] as $n) {
                $sisi = $permukaan[$n] ?? [];
                $aktif = count($sisi) > 0;
                $bgBox = $aktif ? '#0A2240' : '#FFFFFF';
                $fgBox = $aktif ? '#7CE7F7' : '#0D3562';
                $borderBox = $aktif ? '2px solid #000000' : '1px solid #4B6884';
                $numWeight = $aktif ? 'font-weight:800;color:#000000;text-decoration:underline;' : 'color:#4B6884;';
                $kiriCells .= '<td style="padding:2px;text-align:center;border:none;">'
                    .'<div style="font-size:7.5pt;'.$numWeight.'">'.$n.'</div>'
                    .'<div style="width:22px;height:22px;line-height:22px;margin:1px auto;background-color:'.$bgBox.';color:'.$fgBox.';border:'.$borderBox.';font-size:7pt;font-weight:700;text-align:center;">'
                    .($aktif ? '&#9632;' : '&nbsp;')
                    .'</div>'
                    .'</td>';
            }

            $kananCells = '';
            foreach ($baris['kanan'] as $n) {
                $sisi = $permukaan[$n] ?? [];
                $aktif = count($sisi) > 0;
                $bgBox = $aktif ? '#0A2240' : '#FFFFFF';
                $fgBox = $aktif ? '#7CE7F7' : '#0D3562';
                $borderBox = $aktif ? '2px solid #000000' : '1px solid #4B6884';
                $numWeight = $aktif ? 'font-weight:800;color:#000000;text-decoration:underline;' : 'color:#4B6884;';
                $kananCells .= '<td style="padding:2px;text-align:center;border:none;">'
                    .'<div style="font-size:7.5pt;'.$numWeight.'">'.$n.'</div>'
                    .'<div style="width:22px;height:22px;line-height:22px;margin:1px auto;background-color:'.$bgBox.';color:'.$fgBox.';border:'.$borderBox.';font-size:7pt;font-weight:700;text-align:center;">'
                    .($aktif ? '&#9632;' : '&nbsp;')
                    .'</div>'
                    .'</td>';
            }

            $odontogramRowsHtml .= '<tr>'
                .'<td style="width:50%;text-align:right;border-right:2px dashed #7C98B3;padding:2px 8px;">'
                .'<table style="margin-left:auto;border-collapse:collapse;border:none;"><tr>'.$kiriCells.'</tr></table>'
                .'</td>'
                .'<td style="width:50%;text-align:left;padding:2px 8px;">'
                .'<table style="margin-right:auto;border-collapse:collapse;border:none;"><tr>'.$kananCells.'</tr></table>'
                .'</td>'
                .'</tr>';
        }

        $tindakanRowsHtml = '';
        foreach ($c->detailTindakan as $idx => $d) {
            $bgRow = ($idx % 2 === 1) ? '#F2F8FD' : '#FFFFFF';
            $kat = $d->tindakan?->kategori ?: ($d->isCustom() ? 'Tindakan Lainnya (Custom)' : '-');
            $tindakanRowsHtml .= '<tr>'
                .'<td style="background-color:#E6F2FC;text-align:center;color:#0A5AA8;font-weight:700;border:1px solid #C4DFF5;padding:7px 6px;">'.($idx + 1).'</td>'
                .'<td style="background-color:'.$bgRow.';border:1px solid #C4DFF5;padding:7px 10px;">'
                .'<div style="font-size:7.5pt;color:#4B6884;font-weight:600;">'.e($kat).'</div>'
                .'<div style="font-size:9.5pt;font-weight:700;color:#0A2240;">'.e($d->nama_tindakan).'</div>'
                .'</td>'
                .'<td style="background-color:'.$bgRow.';color:#0D3562;border:1px solid #C4DFF5;padding:7px 10px;">'.e($d->deskripsi ?: '-').'</td>'
                .'<td style="background-color:'.$bgRow.';font-weight:700;color:#0A2240;border:1px solid #C4DFF5;padding:7px 10px;">'.e($d->harga_rupiah).'</td>'
                .'</tr>';
        }

        $totalHitung = $t ? (int) $t->total_harga : $c->totalHarga();
        $totalLabel = $t ? $t->total_rupiah : ($totalHitung > 0 ? 'Rp '.number_format($totalHitung, 0, ',', '.') : 'Belum diisi admin');
        $statusBayarLabel = ($t && $t->status_pembayaran === 'lunas')
            ? 'LUNAS'.($t->metode_pembayaran ? ' ('.strtoupper($t->metode_pembayaran).')' : '').' — Inv. '.$t->kode
            : 'BELUM BAYAR';

        $eNamaPasien = e($p->nama_pasien);
        $eKodePasien = e($p->kode_pasien);
        $eUsiaGender = e($p->usia.' Tahun · '.$genderLabel);
        $eTanggalPeriksa = e($tanggalPeriksa);
        $eDokter = e($dokterNama);
        $eTekananDarah = e($tekananDarah);
        $eRiwayatPenyakit = e($riwayatPenyakit);
        $eAlergi = e($alergi);
        $eAnamnesis = e($c->anamnesis);
        $eObjektif = e($c->pemeriksaan_objektif);
        $eDiagnosa = e($c->diagnosa);
        $eRingkasGigi = e($ringkasGigi);
        $eTotalLabel = e($totalLabel);
        $eStatusBayar = e($statusBayarLabel);
        $eClinicSubtitle = e(self::CLINIC_SUBTITLE);
        $eClinicAddress = e(self::CLINIC_ADDRESS);
        $eClinicPhone = e(self::CLINIC_PHONE);
        $eClinicInstagram = e(self::CLINIC_INSTAGRAM);

        $html = <<<HTML
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<title>Detail Pemeriksaan Kunjungan — {$eNamaPasien}</title>
<style>
    @page Section1 {
        size: 841.9pt 595.3pt;
        mso-page-orientation: landscape;
        margin: 1.1cm 1.3cm 1.1cm 1.3cm;
    }
    div.Section1 { page: Section1; }
    body {
        font-family: 'Segoe UI', Calibri, Arial, sans-serif;
        font-size: 9pt;
        color: #0A2240;
    }
</style>
</head>
<body>
<div class="Section1">
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:4px;">
        <tr>
            <td style="width:72px;vertical-align:middle;border:none;padding:0 10px 6px 0;">
                {$logoImgHtml}
            </td>
            <td style="vertical-align:middle;border:none;padding:0 0 6px 0;">
                <div style="font-size:17pt;font-weight:800;color:#072852;letter-spacing:0.4px;">
                    CENTRAL DENTAL CARE
                </div>
                <div style="font-size:9pt;font-weight:700;color:#1274D8;margin-top:1px;">
                    {$eClinicSubtitle}
                </div>
                <div style="font-size:8pt;color:#4B6884;margin-top:2px;">
                    Alamat: {$eClinicAddress}
                </div>
                <div style="font-size:8pt;color:#4B6884;margin-top:1px;">
                    Telp/WA: {$eClinicPhone} &bull; Instagram: {$eClinicInstagram}
                </div>
            </td>
            <td style="width:230px;text-align:right;vertical-align:bottom;border:none;padding:0 0 6px 0;">
                <div style="font-size:8pt;color:#4B6884;">Tanggal Cetak:</div>
                <div style="font-size:8.5pt;font-weight:700;color:#0A2240;margin-top:1px;">{$tanggalCetak}</div>
            </td>
        </tr>
    </table>

    <div style="border-top:2.2pt solid #0B4A8B;border-bottom:0.8pt solid #0BA4C5;height:2px;margin-bottom:8px;"></div>

    <!-- Header Banner Detail Pemeriksaan Kunjungan -->
    <table style="width:100%;border-collapse:collapse;background-color:#0B4A8B;color:#FFFFFF;margin-bottom:8px;">
        <tr>
            <td style="padding:10px 14px;border:1px solid #0B4A8B;">
                <div style="font-size:11.5pt;font-weight:800;color:#FFFFFF;letter-spacing:0.4px;">
                    DETAIL PEMERIKSAAN KUNJUNGAN &mdash; <span style="color:#7CE7F7;">{$eNamaPasien} ({$eKodePasien})</span>
                </div>
                <div style="font-size:8pt;color:#D4F0FB;margin-top:2px;">
                    Catatan klinis, pemetaan odontogram elemen gigi, dan rincian tindakan perawatan pasien ({$eUsiaGender})
                </div>
            </td>
        </tr>
    </table>

    <!-- Bagian 1: Informasi Kunjungan & Riwayat Medis Pasien (Teks Rapi Tanpa Card) -->
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:8px;">
        <tr>
            <td style="width:135px;padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">Nama &amp; ID Pasien</td>
            <td style="width:12px;padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">:</td>
            <td style="width:36%;padding:3px 12px 3px 0;font-size:9.5pt;color:#0A2240;font-weight:800;border:none;">{$eNamaPasien} ({$eKodePasien}) &mdash; {$eUsiaGender}</td>
            <td style="width:135px;padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">Tekanan Darah</td>
            <td style="width:12px;padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">:</td>
            <td style="padding:3px 0;font-size:9.5pt;color:#0A2240;font-weight:800;border:none;">{$eTekananDarah}</td>
        </tr>
        <tr>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">Tanggal Periksa</td>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">:</td>
            <td style="padding:3px 12px 3px 0;font-size:9.5pt;color:#0A2240;font-weight:700;border:none;">{$eTanggalPeriksa}</td>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">Riwayat Penyakit</td>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">:</td>
            <td style="padding:3px 0;font-size:9.5pt;color:#0A2240;font-weight:700;border:none;">{$eRiwayatPenyakit}</td>
        </tr>
        <tr>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">Perawat Pemeriksa</td>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">:</td>
            <td style="padding:3px 12px 3px 0;font-size:9.5pt;color:#0A2240;font-weight:700;border:none;">{$eDokter}</td>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">Alergi Pasien</td>
            <td style="padding:3px 0;font-size:9pt;color:#4B6884;font-weight:700;border:none;">:</td>
            <td style="padding:3px 0;font-size:9.5pt;color:#0A2240;font-weight:700;border:none;">{$eAlergi}</td>
        </tr>
    </table>

    <!-- Bagian 2: Hasil Pemeriksaan Klinis (Teks Rapi Tanpa Card) -->
    <div style="font-size:8.5pt;font-weight:800;color:#1274D8;letter-spacing:0.8px;border-top:1px solid #C4DFF5;border-bottom:1px solid #C4DFF5;padding:4px 0;margin-bottom:6px;">
        HASIL PEMERIKSAAN KLINIS
    </div>
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:10px;">
        <tr>
            <td style="width:210px;padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">1. Anamnesis / Keluhan Subjektif</td>
            <td style="width:12px;padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">:</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;color:#0A2240;border:none;">{$eAnamnesis}</td>
        </tr>
        <tr>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">2. Pemeriksaan Objektif</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">:</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;color:#0A2240;border:none;">{$eObjektif}</td>
        </tr>
        <tr>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">3. Diagnosa Pemeriksaan</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">:</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9.5pt;font-weight:800;color:#0A2240;border:none;">{$eDiagnosa}</td>
        </tr>
        <tr>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">4. Elemen Gigi Ditindaki</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9pt;font-weight:700;color:#0A5AA8;border:none;">:</td>
            <td style="padding:3.5px 0;vertical-align:top;font-size:9.5pt;font-weight:800;color:#1274D8;border:none;">{$eRingkasGigi}</td>
        </tr>
    </table>

    <!-- Bagian 3: Visualisasi Odontogram Elemen Gigi -->
    <table style="width:100%;border-collapse:collapse;border:none;border-bottom:1px solid #C4DFF5;margin-bottom:6px;">
        <tr>
            <td style="font-size:8.5pt;font-weight:800;color:#1274D8;letter-spacing:0.8px;padding-bottom:3px;border:none;">
                VISUALISASI ODONTOGRAM ELEMEN GIGI
            </td>
            <td style="text-align:right;font-size:8pt;color:#4B6884;padding-bottom:3px;border:none;">
                <strong>&#9632; Hitam:</strong> Gigi yang ditindaki &nbsp;&nbsp;|&nbsp;&nbsp; <strong>&#9633; Putih:</strong> Normal / tidak ditindaki
            </td>
        </tr>
    </table>
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:10px;">
        {$odontogramRowsHtml}
    </table>

    <!-- Bagian 4: Rincian Tindakan & Biaya Kunjungan -->
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:6px;">
        <tr>
            <td style="font-size:8.5pt;font-weight:800;color:#1274D8;letter-spacing:0.8px;border:none;">
                RINCIAN TINDAKAN &amp; BIAYA KUNJUNGAN
            </td>
            <td style="text-align:right;font-size:8.5pt;font-weight:800;color:#0B4A8B;border:none;">
                Status Pembayaran: {$eStatusBayar}
            </td>
        </tr>
    </table>

    <table style="width:100%;border-collapse:collapse;border:1px solid #9BCBEF;">
        <thead>
            <tr>
                <th style="width:38px;text-align:center;background-color:#0B4A8B;color:#7CE7F7;font-weight:700;padding:8px;border:1px solid #0B4A8B;border-bottom:2px solid #0BA4C5;">No.</th>
                <th style="width:230px;text-align:left;background-color:#0B4A8B;color:#7CE7F7;font-weight:700;padding:8px 10px;border:1px solid #0B4A8B;border-bottom:2px solid #0BA4C5;">Tindakan</th>
                <th style="text-align:left;background-color:#0B4A8B;color:#7CE7F7;font-weight:700;padding:8px 10px;border:1px solid #0B4A8B;border-bottom:2px solid #0BA4C5;">Deskripsi Detail (Catatan Perawat)</th>
                <th style="width:140px;text-align:left;background-color:#0B4A8B;color:#7CE7F7;font-weight:700;padding:8px 10px;border:1px solid #0B4A8B;border-bottom:2px solid #0BA4C5;">Harga</th>
            </tr>
        </thead>
        <tbody>
            {$tindakanRowsHtml}
            <tr>
                <td colspan="3" style="background-color:#EDF6FD;text-align:right;font-weight:800;color:#0A2240;border:1px solid #C4DFF5;padding:8px 10px;">
                    Total Tagihan Kunjungan
                </td>
                <td style="background-color:#EDF6FD;font-weight:800;color:#1274D8;border:1px solid #C4DFF5;padding:8px 10px;font-size:10pt;">
                    {$eTotalLabel}
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Footer Pengesahan -->
    <table style="width:100%;border-collapse:collapse;border:none;margin-top:10px;">
        <tr>
            <td style="vertical-align:top;border:none;font-size:8pt;color:#4B6884;">
                <em>Dicetak melalui Sistem Informasi Manajemen Central Dental Care (@central.dentalcare).</em>
            </td>
            <td style="width:260px;text-align:right;vertical-align:top;border:none;font-size:8.5pt;color:#0A2240;">
                <div>Tayan Hilir, {$tanggalTtd}</div>
                <div style="font-weight:700;color:#0A5AA8;margin-top:2px;">Perawat Pemeriksa: {$eDokter}</div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
HTML;

        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($p->nama_pasien));

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="rekam-medis-kunjungan-'.$slug.'-'.$c->tanggal_periksa->format('Ymd').'.doc"',
        ]);
    }

    private function downloadDetailKunjunganExcel(CatatanKunjungan $c): Response
    {
        $p = $c->rekamMedis->pasien;
        $m = $c->rekamMedis;
        $t = $c->transaksi;
        $permukaan = $c->permukaan_terpilih;

        $tanggalEkspor = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $tanggalPeriksa = $c->tanggal_periksa->format('d/m/Y');
        $dokterNama = $c->dokter->nama_lengkap ?? '-';
        $tekananDarah = $c->tekanan_darah ?: ($m?->tekanan_darah ?: '-');
        $riwayatPenyakit = ($m?->riwayat_penyakit && $m->riwayat_penyakit !== '-') ? $m->riwayat_penyakit : 'Tidak ada';
        $alergi = $m?->alergi ?: 'Tidak ada';
        $ringkasGigi = collect($permukaan)->map(fn ($sisi, $g) => 'Gigi '.$g.' ('.implode(', ', $sisi).')')->implode(', ') ?: '-';
        $genderLabel = $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
        $statusBayarLabel = ($t && $t->status_pembayaran === 'lunas')
            ? 'Lunas'.($t->metode_pembayaran ? ' ('.ucfirst($t->metode_pembayaran).')' : '').' - '.$t->kode
            : 'Belum Bayar';

        $rows = [];
        $merges = [];

        $addMergedRow = function (int $rowNum, string $text, int $style, int $startCol, int $endCol, float $height = 22.0) use (&$rows, &$merges): void {
            $cells = [
                ['col' => $startCol, 'type' => 'string', 'value' => $text, 'style' => $style],
            ];
            for ($col = $startCol + 1; $col <= $endCol; $col++) {
                $cells[] = ['col' => $col, 'type' => 'empty', 'value' => '', 'style' => $style];
            }
            $rows[$rowNum] = ['height' => $height, 'cells' => $cells];
            if ($endCol > $startCol) {
                $merges[] = $this->xlsxColumnLetter($startCol).$rowNum.':'.$this->xlsxColumnLetter($endCol).$rowNum;
            }
        };

        $addKeyValueRow = function (int $rowNum, string $label, string $value, int $valStyle = 6) use (&$rows, &$merges): void {
            $cleanVal = preg_replace('/\s+/', ' ', trim($value)) ?: '-';
            $lines = max(1, (int) ceil(mb_strlen($cleanVal) / 70));
            $rows[$rowNum] = [
                'height' => max(21.0, $lines * 16.0 + 6.0),
                'cells' => [
                    ['col' => 1, 'type' => 'string', 'value' => $label, 'style' => 12],
                    ['col' => 2, 'type' => 'empty', 'value' => '', 'style' => 12],
                    ['col' => 3, 'type' => 'string', 'value' => $cleanVal, 'style' => $valStyle],
                    ['col' => 4, 'type' => 'empty', 'value' => '', 'style' => $valStyle],
                ],
            ];
            $merges[] = "A{$rowNum}:B{$rowNum}";
            $merges[] = "C{$rowNum}:D{$rowNum}";
        };

        $addMergedRow(1, "Detail Pemeriksaan Kunjungan - {$p->nama_pasien} ({$p->kode_pasien})", 1, 1, 4, 24.0);
        $addMergedRow(2, self::CLINIC_NAME.' - '.self::CLINIC_ADDRESS, 2, 1, 4, 18.0);
        $addMergedRow(3, 'Telp/WA: '.self::CLINIC_PHONE.' | Instagram: '.self::CLINIC_INSTAGRAM." | Diekspor pada {$tanggalEkspor}", 2, 1, 4, 18.0);

        $rowNum = 5;
        $addMergedRow($rowNum++, '1. Informasi Pasien & Kunjungan', 11, 1, 4, 22.0);
        $addKeyValueRow($rowNum++, 'ID Pasien', $p->kode_pasien);
        $addKeyValueRow($rowNum++, 'Nama Lengkap Pasien', $p->nama_pasien, 10);
        $addKeyValueRow($rowNum++, 'Usia / Jenis Kelamin', "{$p->usia} Tahun / {$genderLabel}");
        $addKeyValueRow($rowNum++, 'Tanggal Periksa', $tanggalPeriksa);
        $addKeyValueRow($rowNum++, 'Perawat Pemeriksa', $dokterNama);
        $addKeyValueRow($rowNum++, 'Tekanan Darah', $tekananDarah);
        $addKeyValueRow($rowNum++, 'Riwayat Penyakit', $riwayatPenyakit);
        $addKeyValueRow($rowNum++, 'Alergi Pasien', $alergi);

        $rowNum++;
        $addMergedRow($rowNum++, '2. Hasil Pemeriksaan Klinis & Odontogram', 11, 1, 4, 22.0);
        $addKeyValueRow($rowNum++, 'Anamnesis / Keluhan Subjektif', (string) $c->anamnesis);
        $addKeyValueRow($rowNum++, 'Pemeriksaan Objektif', (string) $c->pemeriksaan_objektif);
        $addKeyValueRow($rowNum++, 'Diagnosa Pemeriksaan', (string) $c->diagnosa, 10);
        $addKeyValueRow($rowNum++, 'Elemen Gigi Ditindaki', $ringkasGigi);

        $rowNum++;
        $addMergedRow($rowNum++, '3. Rincian Tindakan & Biaya', 11, 1, 4, 22.0);

        $rows[$rowNum++] = [
            'height' => 23.0,
            'cells' => [
                ['col' => 1, 'type' => 'string', 'value' => 'No', 'style' => 4],
                ['col' => 2, 'type' => 'string', 'value' => 'Tindakan & Kategori', 'style' => 3],
                ['col' => 3, 'type' => 'string', 'value' => 'Deskripsi Detail', 'style' => 3],
                ['col' => 4, 'type' => 'string', 'value' => 'Harga (Rp)', 'style' => 5],
            ],
        ];

        $hargaStartRow = $rowNum;
        $hasNumericHarga = false;

        foreach ($c->detailTindakan as $idx => $d) {
            $kat = $d->tindakan?->kategori ? ' ('.$d->tindakan->kategori.')' : ($d->isCustom() ? ' (Custom)' : '');
            $tindakanText = trim($d->nama_tindakan.$kat);
            $deskripsiText = preg_replace('/\s+/', ' ', trim((string) ($d->deskripsi ?: '-')));
            $lines = max(
                1,
                (int) ceil(mb_strlen($tindakanText) / 30),
                (int) ceil(mb_strlen($deskripsiText) / 48)
            );

            $hargaCell = $d->harga !== null
                ? ['col' => 4, 'type' => 'number', 'value' => (int) $d->harga, 'style' => 9]
                : ['col' => 4, 'type' => 'string', 'value' => 'Belum diisi', 'style' => 7];

            if ($d->harga !== null) {
                $hasNumericHarga = true;
            }

            $rows[$rowNum++] = [
                'height' => max(21.0, $lines * 16.0 + 6.0),
                'cells' => [
                    ['col' => 1, 'type' => 'number', 'value' => $idx + 1, 'style' => 8],
                    ['col' => 2, 'type' => 'string', 'value' => $tindakanText, 'style' => 6],
                    ['col' => 3, 'type' => 'string', 'value' => $deskripsiText, 'style' => 6],
                    $hargaCell,
                ],
            ];
        }

        $hargaEndRow = $rowNum - 1;
        $totalHitung = $t ? (int) $t->total_harga : $c->totalHarga();

        $totalCell = ($hasNumericHarga && $hargaEndRow >= $hargaStartRow && ($t === null || (int) $t->total_harga === $c->totalHarga()))
            ? ['col' => 4, 'type' => 'formula', 'formula' => "SUM(D{$hargaStartRow}:D{$hargaEndRow})", 'value' => $totalHitung, 'style' => 14]
            : ($totalHitung > 0
                ? ['col' => 4, 'type' => 'number', 'value' => $totalHitung, 'style' => 14]
                : ['col' => 4, 'type' => 'string', 'value' => 'Belum diisi', 'style' => 15]);

        $rows[$rowNum] = [
            'height' => 23.0,
            'cells' => [
                ['col' => 1, 'type' => 'string', 'value' => 'Total Tagihan Kunjungan', 'style' => 13],
                ['col' => 2, 'type' => 'empty', 'value' => '', 'style' => 13],
                ['col' => 3, 'type' => 'empty', 'value' => '', 'style' => 13],
                $totalCell,
            ],
        ];
        $merges[] = "A{$rowNum}:C{$rowNum}";
        $rowNum++;

        $addKeyValueRow($rowNum, 'Status Pembayaran', $statusBayarLabel, 10);

        $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($p->nama_pasien));

        return $this->buildXlsxResponse([
            'name' => 'Detail Kunjungan',
            'widths' => [8.0, 34.0, 52.0, 22.0],
            'freezeRow' => 0,
            'autoFilter' => null,
            'merges' => $merges,
            'rows' => $rows,
        ], 'rekam-medis-kunjungan-'.$slug.'-'.$c->tanggal_periksa->format('Ymd').'.xlsx');
    }

    private function downloadDetailKunjunganPdf(CatatanKunjungan $c)
    {
        $p = $c->rekamMedis->pasien;
        $m = $c->rekamMedis;
        $t = $c->transaksi;
        $permukaan = $c->permukaan_terpilih;

        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $tanggalTtd = now()->locale('id')->translatedFormat('d F Y');
        $tanggalPeriksa = $c->tanggal_periksa->copy()->locale('id')->translatedFormat('d F Y');
        $dokterNama = $c->dokter->nama_lengkap ?? '-';
        $tekananDarah = $c->tekanan_darah ?: ($m?->tekanan_darah ?: '-');
        $riwayatPenyakit = ($m?->riwayat_penyakit && $m->riwayat_penyakit !== '-') ? $m->riwayat_penyakit : 'Tidak ada';
        $alergi = $m?->alergi ?: 'Tidak ada';
        $ringkasGigi = collect($permukaan)->map(fn ($sisi, $g) => 'Gigi '.$g.' ('.implode(', ', $sisi).')')->implode(' · ') ?: '-';
        $genderLabel = $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
        $hasLogo = is_file(public_path('logo-central-dental.jpg'));

        $s = '';
        $xStart = 36.0;
        $tableWidth = 770.0;
        $xEnd = $xStart + $tableWidth;

        $s .= "0.043 0.290 0.545 rg 0 589 841.89 6.28 re f\n";
        $s .= "0.043 0.643 0.773 rg 0 587 841.89 2 re f\n";

        $s .= "0.937 0.925 0.922 rg 0.043 0.643 0.773 RG 0.9 w 36 528 46 46 re B\n";
        if ($hasLogo) {
            $s .= "q 42 0 0 42 38 530 cm /Im1 Do Q\n";
        }

        $s .= "0.027 0.157 0.322 rg BT /F2 14.5 Tf 90 562 Td (CENTRAL DENTAL CARE) Tj ET\n";
        $s .= '0.071 0.455 0.847 rg BT /F2 8.3 Tf 90 550 Td ('.$this->pdfEscape(self::CLINIC_SUBTITLE).") Tj ET\n";
        $s .= '0.294 0.408 0.518 rg BT /F1 7.6 Tf 90 539 Td ('.$this->pdfEscape('Alamat: '.self::CLINIC_ADDRESS).") Tj ET\n";
        $s .= '0.294 0.408 0.518 rg BT /F1 7.6 Tf 90 529 Td ('.$this->pdfEscape('Telp/WA: '.self::CLINIC_PHONE.'   |   Instagram: '.self::CLINIC_INSTAGRAM).") Tj ET\n";

        $cetakLabel = "Tanggal Cetak: {$tanggalCetak}";
        $pasienMeta = "Pasien: {$p->nama_pasien} ({$p->kode_pasien})  |  {$p->usia} Thn - {$genderLabel}";
        $s .= "0.192 0.322 0.451 rg\n";
        $s .= sprintf("BT /F2 8 Tf %.2f 550 Td (%s) Tj ET\n", $xEnd - strlen($cetakLabel) * 4.0, $this->pdfEscape($cetakLabel));
        $s .= "0.055 0.443 0.831 rg\n";
        $s .= sprintf("BT /F2 8 Tf %.2f 537 Td (%s) Tj ET\n", $xEnd - strlen($pasienMeta) * 4.0, $this->pdfEscape($pasienMeta));

        $s .= "0.043 0.290 0.545 RG 1.6 w\n";
        $s .= sprintf("%.2f 522 m %.2f 522 l S\n", $xStart, $xEnd);
        $s .= "0.043 0.643 0.773 RG 0.6 w\n";
        $s .= sprintf("%.2f 519.5 m %.2f 519.5 l S\n", $xStart, $xEnd);

        $s .= "0.043 0.290 0.545 rg\n";
        $s .= sprintf("%.2f 491 %.2f 22 re f\n", $xStart, $tableWidth);
        $s .= "1 1 1 rg\n";
        $bannerTitle = "DETAIL PEMERIKSAAN KUNJUNGAN  -  {$p->nama_pasien} ({$p->kode_pasien})";
        $s .= sprintf("BT /F2 9.5 Tf %.2f 498.5 Td (%s) Tj ET\n", $xStart + 10, $this->pdfEscape($bannerTitle));
        $s .= "0.486 0.906 0.969 rg\n";
        $bannerRight = 'Catatan Klinis & Pemetaan Odontogram';
        $s .= sprintf("BT /F2 8 Tf %.2f 499 Td (%s) Tj ET\n", $xEnd - strlen($bannerRight) * 4.2 - 10, $this->pdfEscape($bannerRight));

        $infoRows = [
            [
                'y' => 473.0,
                'left_label' => 'Nama & ID Pasien',
                'left_val' => "{$p->nama_pasien} ({$p->kode_pasien}) - {$p->usia} Thn ({$genderLabel})",
                'right_label' => 'Tekanan Darah',
                'right_val' => $tekananDarah,
            ],
            [
                'y' => 457.0,
                'left_label' => 'Tanggal Periksa',
                'left_val' => $tanggalPeriksa,
                'right_label' => 'Riwayat Penyakit',
                'right_val' => $riwayatPenyakit,
            ],
            [
                'y' => 441.0,
                'left_label' => 'Perawat Pemeriksa',
                'left_val' => $dokterNama,
                'right_label' => 'Alergi Pasien',
                'right_val' => $alergi,
            ],
        ];

        $leftColonX = $xStart + 100.0;
        $leftValX = $xStart + 110.0;
        $rightLblX = $xStart + 400.0;
        $rightColonX = $xStart + 495.0;
        $rightValX = $xStart + 505.0;

        foreach ($infoRows as $ir) {
            $iy = $ir['y'];
            $s .= "0.294 0.408 0.518 rg\n";
            $s .= sprintf("BT /F2 8.4 Tf %.2f %.2f Td (%s) Tj ET\n", $xStart, $iy, $this->pdfEscape($ir['left_label']));
            $s .= sprintf("BT /F2 8.4 Tf %.2f %.2f Td (:) Tj ET\n", $leftColonX, $iy);
            $s .= "0.039 0.133 0.251 rg\n";
            $s .= sprintf("BT /F2 8.8 Tf %.2f %.2f Td (%s) Tj ET\n", $leftValX, $iy, $this->pdfEscape($this->truncatePdfText($ir['left_val'], 275, 8.8)));

            $s .= "0.294 0.408 0.518 rg\n";
            $s .= sprintf("BT /F2 8.4 Tf %.2f %.2f Td (%s) Tj ET\n", $rightLblX, $iy, $this->pdfEscape($ir['right_label']));
            $s .= sprintf("BT /F2 8.4 Tf %.2f %.2f Td (:) Tj ET\n", $rightColonX, $iy);
            $s .= "0.039 0.133 0.251 rg\n";
            $s .= sprintf("BT /F2 8.8 Tf %.2f %.2f Td (%s) Tj ET\n", $rightValX, $iy, $this->pdfEscape($this->truncatePdfText($ir['right_val'], 260, 8.8)));
        }

        $s .= "0.769 0.875 0.961 RG 0.6 w\n";
        $s .= sprintf("%.2f 431 m %.2f 431 l S\n", $xStart, $xEnd);

        $s .= "0.071 0.455 0.847 rg\n";
        $s .= sprintf("BT /F2 8.2 Tf %.2f 418 Td (HASIL PEMERIKSAAN KLINIS) Tj ET\n", $xStart);
        $s .= "0.769 0.875 0.961 RG 0.6 w\n";
        $s .= sprintf("%.2f 414 m %.2f 414 l S\n", $xStart, $xEnd);

        $klinisItems = [
            ['1. Anamnesis / Keluhan Subjektif', (string) $c->anamnesis, false, 'normal'],
            ['2. Pemeriksaan Objektif', (string) $c->pemeriksaan_objektif, false, 'normal'],
            ['3. Diagnosa Pemeriksaan', (string) $c->diagnosa, true, 'normal'],
            ['4. Elemen Gigi Ditindaki', (string) $ringkasGigi, true, 'accent'],
        ];

        $kColonX = $xStart + 165.0;
        $kValX = $xStart + 175.0;
        $kValMaxW = $tableWidth - 175.0;
        $ky = 399.0;

        foreach ($klinisItems as [$kLabel, $kBody, $isBoldBody, $colorMode]) {
            $s .= "0.055 0.443 0.831 rg\n";
            $s .= sprintf("BT /F2 8.4 Tf %.2f %.2f Td (%s) Tj ET\n", $xStart, $ky, $this->pdfEscape($kLabel));
            $s .= sprintf("BT /F2 8.4 Tf %.2f %.2f Td (:) Tj ET\n", $kColonX, $ky);

            $wrappedLines = $this->wrapPdfLines($kBody, $kValMaxW, 8.5, 2);
            $fontBody = $isBoldBody ? '/F2' : '/F1';
            if ($colorMode === 'accent') {
                $s .= "0.071 0.455 0.847 rg\n";
            } else {
                $s .= "0.039 0.133 0.251 rg\n";
            }

            foreach ($wrappedLines as $lIdx => $lineStr) {
                $ly = $ky - ($lIdx * 11.0);
                $s .= sprintf("BT %s 8.5 Tf %.2f %.2f Td (%s) Tj ET\n", $fontBody, $kValX, $ly, $this->pdfEscape($lineStr));
            }

            $ky -= (count($wrappedLines) > 1 ? 24.0 : 16.5);
        }

        $s .= "0.071 0.455 0.847 rg\n";
        $s .= sprintf("BT /F2 8 Tf %.2f 306 Td (VISUALISASI ODONTOGRAM ELEMEN GIGI) Tj ET\n", $xStart);

        $s .= "0 0 0 rg 0 0 0 RG 0.6 w\n";
        $s .= sprintf("%.2f 305.5 6.5 6.5 re B\n", $xEnd - 245);
        $s .= "0.294 0.408 0.518 rg\n";
        $s .= sprintf("BT /F1 7.2 Tf %.2f 306 Td (Sisi gigi yang ditindaki) Tj ET\n", $xEnd - 235);

        $s .= "1 1 1 rg 0 0 0 RG 0.6 w\n";
        $s .= sprintf("%.2f 305.5 6.5 6.5 re B\n", $xEnd - 135);
        $s .= "0.294 0.408 0.518 rg\n";
        $s .= sprintf("BT /F1 7.2 Tf %.2f 306 Td (Normal / tidak ditindaki) Tj ET\n", $xEnd - 125);

        $s .= "0.769 0.875 0.961 RG 0.6 w\n";
        $s .= sprintf("%.2f 302.5 m %.2f 302.5 l S\n", $xStart, $xEnd);

        $barisOdontogram = [
            ['kiri' => range(18, 11), 'kanan' => range(21, 28), 'posisi_nomor' => 'atas', 'y_top' => 286.0],
            ['kiri' => range(55, 51), 'kanan' => range(61, 65), 'posisi_nomor' => 'atas', 'y_top' => 260.0],
            ['kiri' => range(85, 81), 'kanan' => range(71, 75), 'posisi_nomor' => 'bawah', 'y_top' => 238.0],
            ['kiri' => range(48, 41), 'kanan' => range(31, 38), 'posisi_nomor' => 'bawah', 'y_top' => 213.0],
        ];

        $centerX = $xStart + ($tableWidth / 2.0);
        $toothSize = 15.0;
        $toothGap = 2.0;
        $quadPad = 7.0;

        $s .= "0.486 0.596 0.702 RG 1 w\n";
        $s .= sprintf("%.2f 193 m %.2f 293 l S\n", $centerX, $centerX);

        foreach ($barisOdontogram as $baris) {
            $yTopRow = $baris['y_top'];
            $posNomor = $baris['posisi_nomor'];

            $countKiri = count($baris['kiri']);
            $startKiriX = $centerX - $quadPad - ($countKiri * $toothSize) - (($countKiri - 1) * $toothGap);
            foreach ($baris['kiri'] as $idxT => $n) {
                $tx = $startKiriX + $idxT * ($toothSize + $toothGap);
                $s .= $this->drawPdfOdontogramTooth((int) $n, $permukaan[$n] ?? [], $tx, $yTopRow, $toothSize, $posNomor);
            }

            $startKananX = $centerX + $quadPad;
            foreach ($baris['kanan'] as $idxT => $n) {
                $tx = $startKananX + $idxT * ($toothSize + $toothGap);
                $s .= $this->drawPdfOdontogramTooth((int) $n, $permukaan[$n] ?? [], $tx, $yTopRow, $toothSize, $posNomor);
            }
        }

        $s .= "0.071 0.455 0.847 rg\n";
        $s .= sprintf("BT /F2 8 Tf %.2f 173 Td (RINCIAN TINDAKAN & BIAYA KUNJUNGAN) Tj ET\n", $xStart);

        $statusBayarLabel = ($t && $t->status_pembayaran === 'lunas')
            ? 'Status Pembayaran: LUNAS'.($t->metode_pembayaran ? ' ('.ucfirst($t->metode_pembayaran).')' : '').' - Inv. '.$t->kode
            : 'Status Pembayaran: BELUM BAYAR';
        $s .= "0.043 0.290 0.545 rg\n";
        $s .= sprintf("BT /F2 8 Tf %.2f 173 Td (%s) Tj ET\n", $xEnd - strlen($statusBayarLabel) * 4.05, $this->pdfEscape($statusBayarLabel));

        $tCols = [
            ['label' => 'No.', 'width' => 32, 'align' => 'center'],
            ['label' => 'Tindakan & Kategori', 'width' => 248, 'align' => 'left'],
            ['label' => 'Deskripsi Detail (Catatan Perawat)', 'width' => 370, 'align' => 'left'],
            ['label' => 'Harga', 'width' => 120, 'align' => 'left'],
        ];

        $yTableTop = 168.0;
        $tHeaderH = 19.0;
        $tRowH = 17.5;

        $pageStreams = [];
        $allDetails = $c->detailTindakan->values();
        $firstPageDetails = $allDetails->slice(0, 5)->values();
        $extraDetailChunks = $allDetails->slice(5)->values()->chunk(20);
        $hasExtraPages = $extraDetailChunks->isNotEmpty();

        $drawTableHeader = function (string &$stream, float $tableTop) use ($xStart, $tableWidth, $tHeaderH, $tCols): float {
            $stream .= "0.043 0.290 0.545 rg\n";
            $stream .= sprintf("%.2f %.2f %.2f %.2f re f\n", $xStart, $tableTop - $tHeaderH, $tableWidth, $tHeaderH);
            $stream .= "0.043 0.643 0.773 rg\n";
            $stream .= sprintf("%.2f %.2f %.2f 1.5 re f\n", $xStart, $tableTop - $tHeaderH, $tableWidth);

            $stream .= "0.486 0.906 0.969 rg\n";
            $cx = $xStart;
            foreach ($tCols as $tc) {
                $stream .= sprintf("BT /F2 8.2 Tf %.2f %.2f Td (%s) Tj ET\n", $cx + 8, $tableTop - 12.8, $this->pdfEscape($tc['label']));
                $cx += $tc['width'];
            }

            return $tableTop - $tHeaderH;
        };

        $drawDetailRow = function (string &$stream, float $curY, int $rowNumber, $d) use ($xStart, $xEnd, $tableWidth, $tCols, $tRowH): float {
            $rowBot = $curY - $tRowH;
            $stream .= "0.902 0.949 0.988 rg\n";
            $stream .= sprintf("%.2f %.2f %.2f %.2f re f\n", $xStart, $rowBot, $tCols[0]['width'], $tRowH);

            $stream .= (($rowNumber - 1) % 2 === 1) ? "0.949 0.973 0.992 rg\n" : "1 1 1 rg\n";
            $stream .= sprintf("%.2f %.2f %.2f %.2f re f\n", $xStart + $tCols[0]['width'], $rowBot, $tableWidth - $tCols[0]['width'], $tRowH);

            $kat = $d->tindakan?->kategori ? ' ('.$d->tindakan->kategori.')' : ($d->isCustom() ? ' (Custom)' : '');
            $namaTindakanFull = $this->truncatePdfText($d->nama_tindakan.$kat, $tCols[1]['width'] - 14, 8.2);
            $deskFull = $this->truncatePdfText($d->deskripsi ?: '-', $tCols[2]['width'] - 14, 8.2);
            $hargaFull = $this->truncatePdfText($d->harga_rupiah, $tCols[3]['width'] - 14, 8.2);

            $stream .= "0.055 0.443 0.831 rg\n";
            $stream .= sprintf("BT /F2 8.2 Tf %.2f %.2f Td (%d) Tj ET\n", $xStart + 13, $rowBot + 5.5, $rowNumber);

            $stream .= "0.039 0.133 0.251 rg\n";
            $stream .= sprintf("BT /F2 8.2 Tf %.2f %.2f Td (%s) Tj ET\n", $xStart + $tCols[0]['width'] + 8, $rowBot + 5.5, $this->pdfEscape($namaTindakanFull));

            $stream .= "0.051 0.208 0.384 rg\n";
            $stream .= sprintf("BT /F1 8.2 Tf %.2f %.2f Td (%s) Tj ET\n", $xStart + $tCols[0]['width'] + $tCols[1]['width'] + 8, $rowBot + 5.5, $this->pdfEscape($deskFull));

            $stream .= "0.039 0.133 0.251 rg\n";
            $stream .= sprintf("BT /F2 8.2 Tf %.2f %.2f Td (%s) Tj ET\n", $xStart + $tCols[0]['width'] + $tCols[1]['width'] + $tCols[2]['width'] + 8, $rowBot + 5.5, $this->pdfEscape($hargaFull));

            $stream .= "0.769 0.875 0.961 RG 0.5 w\n";
            $stream .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $xStart, $rowBot, $xEnd, $rowBot);

            return $rowBot;
        };

        $drawTableBorders = function (string &$stream, float $tableTop, float $rowsBottom, float $finalBottom, bool $withTotal) use ($xStart, $tHeaderH, $tCols): void {
            $stream .= "0.608 0.796 0.937 RG 0.55 w\n";
            $cx = $xStart;
            for ($i = 0; $i <= count($tCols); $i++) {
                $yTopLine = ($i === 0 || $i === count($tCols)) ? $tableTop : ($tableTop - $tHeaderH);
                $yBotLine = ($withTotal && ($i === 0 || $i === count($tCols) || $i === 3)) ? $finalBottom : $rowsBottom;
                $stream .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $cx, $yTopLine, $cx, $yBotLine);
                if ($i < count($tCols)) {
                    $cx += $tCols[$i]['width'];
                }
            }
        };

        $drawFooter = function (string &$stream) use ($xStart, $xEnd, $tanggalTtd, $dokterNama): void {
            $footerY = 20.0;
            $stream .= "0.608 0.796 0.937 RG 0.6 w\n";
            $stream .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $xStart, $footerY + 10, $xEnd, $footerY + 10);

            $stream .= "0.294 0.408 0.518 rg\n";
            $stream .= sprintf("BT /F1 7.6 Tf %.2f %.2f Td (Dicetak melalui Sistem Informasi Manajemen Central Dental Care - @central.dentalcare) Tj ET\n", $xStart, $footerY);

            $ttdText = "Tayan Hilir, {$tanggalTtd}  |  Perawat Pemeriksa: {$dokterNama}";
            $stream .= "0.043 0.290 0.545 rg\n";
            $stream .= sprintf("BT /F2 7.8 Tf %.2f %.2f Td (%s) Tj ET\n", $xEnd - strlen($ttdText) * 3.95, $footerY, $this->pdfEscape($ttdText));
        };

        $cy = $drawTableHeader($s, $yTableTop);
        $globalIdx = 1;
        foreach ($firstPageDetails as $d) {
            $cy = $drawDetailRow($s, $cy, $globalIdx++, $d);
        }

        $totalHitung = $t ? (int) $t->total_harga : $c->totalHarga();
        $totalLabel = $t ? $t->total_rupiah : ($totalHitung > 0 ? 'Rp '.number_format($totalHitung, 0, ',', '.') : 'Belum diisi admin');

        if (! $hasExtraPages) {
            $totalBot = $cy - $tRowH;
            $s .= "0.902 0.949 0.988 rg 0.608 0.796 0.937 RG 0.6 w\n";
            $s .= sprintf("%.2f %.2f %.2f %.2f re B\n", $xStart, $totalBot, $tableWidth, $tRowH);
            $s .= "0.039 0.133 0.251 rg\n";
            $s .= sprintf("BT /F2 8.5 Tf %.2f %.2f Td (Total Tagihan Kunjungan) Tj ET\n", $xEnd - $tCols[3]['width'] - 118, $totalBot + 5.5);
            $s .= "0.071 0.455 0.847 rg\n";
            $s .= sprintf("BT /F2 9 Tf %.2f %.2f Td (%s) Tj ET\n", $xEnd - $tCols[3]['width'] + 8, $totalBot + 5.5, $this->pdfEscape($totalLabel));
            $drawTableBorders($s, $yTableTop, $cy, $totalBot, true);
        } else {
            $drawTableBorders($s, $yTableTop, $cy, $cy, false);
        }

        $drawFooter($s);
        $pageStreams[] = $s;

        if ($hasExtraPages) {
            $lastChunkKey = $extraDetailChunks->keys()->last();
            foreach ($extraDetailChunks as $chunkKey => $chunkItems) {
                $es = '';
                $es .= "0.043 0.290 0.545 rg 0 589 841.89 6.28 re f\n";
                $es .= "0.043 0.643 0.773 rg 0 587 841.89 2 re f\n";
                $es .= "0.043 0.290 0.545 rg\n";
                $es .= sprintf("%.2f 548 %.2f 22 re f\n", $xStart, $tableWidth);
                $es .= "1 1 1 rg\n";
                $contTitle = "LANJUTAN RINCIAN TINDAKAN  -  {$p->nama_pasien} ({$p->kode_pasien})";
                $es .= sprintf("BT /F2 9.5 Tf %.2f 555.5 Td (%s) Tj ET\n", $xStart + 10, $this->pdfEscape($contTitle));

                $eTableTop = 536.0;
                $ecy = $drawTableHeader($es, $eTableTop);
                foreach ($chunkItems as $d) {
                    $ecy = $drawDetailRow($es, $ecy, $globalIdx++, $d);
                }

                if ($chunkKey === $lastChunkKey) {
                    $totalBot = $ecy - $tRowH;
                    $es .= "0.902 0.949 0.988 rg 0.608 0.796 0.937 RG 0.6 w\n";
                    $es .= sprintf("%.2f %.2f %.2f %.2f re B\n", $xStart, $totalBot, $tableWidth, $tRowH);
                    $es .= "0.039 0.133 0.251 rg\n";
                    $es .= sprintf("BT /F2 8.5 Tf %.2f %.2f Td (Total Tagihan Kunjungan) Tj ET\n", $xEnd - $tCols[3]['width'] - 118, $totalBot + 5.5);
                    $es .= "0.071 0.455 0.847 rg\n";
                    $es .= sprintf("BT /F2 9 Tf %.2f %.2f Td (%s) Tj ET\n", $xEnd - $tCols[3]['width'] + 8, $totalBot + 5.5, $this->pdfEscape($totalLabel));
                    $drawTableBorders($es, $eTableTop, $ecy, $totalBot, true);
                } else {
                    $drawTableBorders($es, $eTableTop, $ecy, $ecy, false);
                }

                $drawFooter($es);
                $pageStreams[] = $es;
            }
        }

        $pdfBinary = $this->compilePdfDocument($pageStreams);
        $slug = trim((string) preg_replace('/[^a-z0-9]+/i', '-', strtolower($p->nama_pasien)), '-') ?: 'pasien';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="rekam-medis-kunjungan-'.$slug.'-'.$c->tanggal_periksa->format('Ymd').'.pdf"',
        ]);
    }

    private function drawPdfOdontogramTooth(int $n, array $sisiAktif, float $tx, float $yTopRow, float $size, string $posisiNomor): string
    {
        $aktif = count($sisiAktif) > 0;
        $out = '';

        if ($posisiNomor === 'atas') {
            $numY = $yTopRow - 6.0;
            $boxTopY = $yTopRow - 8.0;
        } else {
            $boxTopY = $yTopRow;
            $numY = $yTopRow - $size - 7.0;
        }

        if ($aktif) {
            $out .= "0 0 0 rg\n";
            $out .= sprintf("BT /F2 6.8 Tf %.2f %.2f Td (%d) Tj ET\n", $tx + 3.5, $numY, $n);
        } else {
            $out .= "0.294 0.408 0.518 rg\n";
            $out .= sprintf("BT /F1 6.5 Tf %.2f %.2f Td (%d) Tj ET\n", $tx + 3.8, $numY, $n);
        }

        $polygons = ($n % 10) >= 4
            ? [
                'atas' => [[0, 0], [40, 0], [29, 11], [11, 11]],
                'bawah' => [[0, 40], [40, 40], [29, 29], [11, 29]],
                'kiri' => [[0, 0], [11, 11], [11, 29], [0, 40]],
                'kanan' => [[40, 0], [40, 40], [29, 29], [29, 11]],
                'tengah' => [[11, 11], [29, 11], [29, 29], [11, 29]],
            ]
            : [
                'atas' => [[0, 0], [40, 0], [29, 20], [11, 20]],
                'bawah' => [[0, 40], [40, 40], [29, 20], [11, 20]],
                'kiri' => [[0, 0], [11, 20], [0, 40]],
                'kanan' => [[40, 0], [29, 20], [40, 40]],
            ];

        foreach ($polygons as $namaSisi => $pts) {
            $on = in_array($namaSisi, $sisiAktif, true);
            if ($on) {
                $out .= "0 0 0 rg 0.45 0.45 0.45 RG 0.45 w\n";
            } else {
                $out .= "1 1 1 rg 0 0 0 RG 0.45 w\n";
            }

            foreach ($pts as $pIdx => [$sx, $sy]) {
                $px = $tx + ($sx / 40.0) * $size;
                $py = $boxTopY - ($sy / 40.0) * $size;
                $out .= sprintf("%.2f %.2f %s ", $px, $py, $pIdx === 0 ? 'm' : 'l');
            }
            $out .= "h B\n";
        }

        $out .= "0 0 0 RG 0.65 w\n";
        $out .= sprintf("%.2f %.2f %.2f %.2f re S\n", $tx, $boxTopY - $size, $size, $size);

        return $out;
    }

    private function wrapPdfLines(string $text, float $maxWidthPt, float $fontSize, int $maxLines = 2): array
    {
        $clean = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', preg_replace('/\s+/', ' ', trim($text)));
        if ($clean === false || $clean === '') {
            $clean = preg_replace('/[^\x20-\x7E]/', '', trim($text)) ?: '-';
        }

        $maxCharsPerLine = max(12, (int) floor($maxWidthPt / ($fontSize * 0.485)));
        $words = explode(' ', $clean);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;
            if (strlen($candidate) <= $maxCharsPerLine) {
                $current = $candidate;
            } else {
                if ($current !== '') {
                    $lines[] = $current;
                }
                $current = $word;
                if (count($lines) >= $maxLines - 1) {
                    break;
                }
            }
        }

        $remainingIdx = count($lines) > 0
            ? strlen(implode(' ', $lines)) + 1
            : 0;
        $rest = trim(substr($clean, $remainingIdx));
        if ($rest !== '') {
            if (strlen($rest) > $maxCharsPerLine) {
                $rest = substr($rest, 0, $maxCharsPerLine - 3).'...';
            }
            $lines[] = $rest;
        }

        return array_slice($lines ?: ['-'], 0, $maxLines);
    }

    private function downloadThemedWord(array $rows, array $cols, array $meta, string $filename)
    {
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $tanggalTtd = now()->locale('id')->translatedFormat('d F Y');
        $logoUri = $this->logoDataUri();
        $logoImgHtml = $logoUri !== ''
            ? '<img src="'.$logoUri.'" width="62" height="62" style="display:block;border-radius:10px;border:1px solid #0BA4C5;" alt="Logo Central Dental Care">'
            : '';

        $thHtml = '';
        foreach ($cols as $col) {
            $align = $col['align'] === 'center' ? 'center' : 'left';
            $wStyle = 'width:'.round($col['width'] * 1.15).'px;';
            $thHtml .= '<th style="'.$wStyle.'text-align:'.$align.';background-color:#0B4A8B;color:#7CE7F7;font-weight:700;padding:9px 9px;border:1px solid #0B4A8B;border-bottom:2px solid #0BA4C5;font-size:9.5pt;">'
                .e($col['label']).'</th>';
        }

        $trHtml = '';
        foreach ($rows as $idx => $r) {
            $bgRow = ($idx % 2 === 1) ? '#F2F8FD' : '#FFFFFF';
            $trHtml .= '<tr>';
            foreach ($cols as $cIdx => $col) {
                $val = (string) ($r[$col['key']] ?? '');
                if ($cIdx === 0) {
                    $trHtml .= '<td style="background-color:#E6F2FC;text-align:center;color:#0A5AA8;font-weight:700;border:1px solid #C4DFF5;padding:7px 6px;font-size:9pt;">'.e($val).'</td>';
                } else {
                    $fw = $col['bold'] ? 'font-weight:700;color:#0A2240;' : 'color:#0D3562;';
                    $trHtml .= '<td style="background-color:'.$bgRow.';'.$fw.'border:1px solid #C4DFF5;padding:7px 9px;font-size:9pt;">'.e($val).'</td>';
                }
            }
            $trHtml .= '</tr>';
        }

        $docTitle = e($meta['title']);
        $docSubtitle = e($meta['subtitle']);
        $infoLine = e($meta['info_line']);
        $eClinicSubtitle = e(self::CLINIC_SUBTITLE);
        $eClinicAddress = e(self::CLINIC_ADDRESS);
        $eClinicPhone = e(self::CLINIC_PHONE);
        $eClinicInstagram = e(self::CLINIC_INSTAGRAM);

        $html = <<<HTML
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta charset="utf-8">
<title>{$docTitle} — Central Dental Care</title>
<style>
    @page Section1 {
        size: 841.9pt 595.3pt;
        mso-page-orientation: landscape;
        margin: 1.2cm 1.4cm 1.2cm 1.4cm;
    }
    div.Section1 { page: Section1; }
    body {
        font-family: 'Segoe UI', Calibri, Arial, sans-serif;
        font-size: 9.5pt;
        color: #0A2240;
    }
    table.grid-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #9BCBEF;
    }
</style>
</head>
<body>
<div class="Section1">
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:4px;">
        <tr>
            <td style="width:72px;vertical-align:middle;border:none;padding:0 10px 6px 0;">
                {$logoImgHtml}
            </td>
            <td style="vertical-align:middle;border:none;padding:0 0 6px 0;">
                <div style="font-size:17pt;font-weight:800;color:#072852;letter-spacing:0.4px;">
                    CENTRAL DENTAL CARE
                </div>
                <div style="font-size:9pt;font-weight:700;color:#1274D8;margin-top:1px;">
                    {$eClinicSubtitle}
                </div>
                <div style="font-size:8pt;color:#4B6884;margin-top:2px;">
                    Alamat: {$eClinicAddress}
                </div>
                <div style="font-size:8pt;color:#4B6884;margin-top:1px;">
                    Telp/WA: {$eClinicPhone} &bull; Instagram: {$eClinicInstagram}
                </div>
            </td>
            <td style="width:230px;text-align:right;vertical-align:bottom;border:none;padding:0 0 6px 0;">
                <div style="font-size:8pt;color:#4B6884;">Tanggal Cetak:</div>
                <div style="font-size:8.5pt;font-weight:700;color:#0A2240;margin-top:1px;">{$tanggalCetak}</div>
            </td>
        </tr>
    </table>

    <!-- Garis Pembatas Ganda Kop Surat -->
    <div style="border-top:2.2pt solid #0B4A8B;border-bottom:0.8pt solid #0BA4C5;height:2px;margin-bottom:10px;"></div>

    <!-- Baris Judul Laporan & Ringkasan Teks Sederhana (Tanpa Card) -->
    <table style="width:100%;border-collapse:collapse;border:none;margin-bottom:8px;">
        <tr>
            <td style="vertical-align:bottom;border:none;padding:0;">
                <div style="font-size:11.5pt;font-weight:800;color:#072852;">{$docTitle}</div>
                <div style="font-size:8.5pt;color:#4B6884;margin-top:1px;">{$docSubtitle}</div>
            </td>
            <td style="text-align:right;vertical-align:bottom;border:none;padding:0;">
                <div style="font-size:8.5pt;font-weight:700;color:#0A5AA8;">{$infoLine}</div>
            </td>
        </tr>
    </table>

    <!-- Tabel Data Utama -->
    <table class="grid-table">
        <thead>
            <tr>{$thHtml}</tr>
        </thead>
        <tbody>
            {$trHtml}
        </tbody>
    </table>

    <!-- Footer Pengesahan Dokumen -->
    <table style="width:100%;border-collapse:collapse;border:none;margin-top:10px;">
        <tr>
            <td style="vertical-align:top;border:none;font-size:8pt;color:#4B6884;">
                <em>Dicetak melalui Sistem Informasi Manajemen Central Dental Care (@central.dentalcare).</em>
            </td>
            <td style="width:240px;text-align:right;vertical-align:top;border:none;font-size:8.5pt;color:#0A2240;">
                <div>Tayan Hilir, {$tanggalTtd}</div>
                <div style="font-weight:700;color:#0A5AA8;margin-top:2px;">Administrasi Central Dental Care</div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
HTML;

        return response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function downloadTabularXlsx(
        string $sheetName,
        string $title,
        string $subtitle,
        array $cols,
        array $dataRows,
        array $summaryRows,
        string $filename
    ): Response {
        $colCount = count($cols);
        $lastColLetter = $this->xlsxColumnLetter($colCount);

        $widths = [];
        foreach ($cols as $cIdx => $col) {
            $maxLen = mb_strlen($col['label']) + 4;
            foreach ($dataRows as $r) {
                $raw = $r[$cIdx] ?? '';
                $displayLen = $col['type'] === 'currency'
                    ? mb_strlen('Rp '.number_format((float) $raw, 0, ',', '.')) + 3
                    : mb_strlen((string) $raw) + 3;
                if ($displayLen > $maxLen) {
                    $maxLen = $displayLen;
                }
            }
            $widths[] = (float) max($col['min'], min($col['max'], $maxLen));
        }

        $rows = [];
        $merges = [
            "A1:{$lastColLetter}1",
            "A2:{$lastColLetter}2",
            "A3:{$lastColLetter}3",
        ];

        $rows[1] = [
            'height' => 24.0,
            'cells' => [
                ['col' => 1, 'type' => 'string', 'value' => $title, 'style' => 1],
            ],
        ];

        $rows[2] = [
            'height' => 18.0,
            'cells' => [
                ['col' => 1, 'type' => 'string', 'value' => self::CLINIC_NAME.' - '.self::CLINIC_ADDRESS.' | Telp/WA: '.self::CLINIC_PHONE.' | Instagram: '.self::CLINIC_INSTAGRAM, 'style' => 2],
            ],
        ];

        $rows[3] = [
            'height' => 18.0,
            'cells' => [
                ['col' => 1, 'type' => 'string', 'value' => $subtitle, 'style' => 2],
            ],
        ];

        $headerCells = [];
        foreach ($cols as $cIdx => $col) {
            $hStyle = match ($col['type']) {
                'int', 'text_center' => 4,
                'currency' => 5,
                default => 3,
            };
            $headerCells[] = [
                'col' => $cIdx + 1,
                'type' => 'string',
                'value' => $col['label'],
                'style' => $hStyle,
            ];
        }
        $rows[5] = [
            'height' => 24.0,
            'cells' => $headerCells,
        ];

        $rowNum = 6;
        if (count($dataRows) === 0) {
            $emptyCells = [
                ['col' => 1, 'type' => 'string', 'value' => 'Belum ada data untuk diekspor.', 'style' => 7],
            ];
            for ($c = 2; $c <= $colCount; $c++) {
                $emptyCells[] = ['col' => $c, 'type' => 'empty', 'value' => '', 'style' => 7];
            }
            $rows[$rowNum] = ['height' => 22.0, 'cells' => $emptyCells];
            $merges[] = "A{$rowNum}:{$lastColLetter}{$rowNum}";
            $lastDataRow = 5;
        } else {
            foreach ($dataRows as $r) {
                $cells = [];
                $maxLines = 1;

                foreach ($cols as $cIdx => $col) {
                    $val = $r[$cIdx] ?? '';
                    $colNum = $cIdx + 1;

                    if ($col['type'] === 'int') {
                        $cells[] = ['col' => $colNum, 'type' => 'number', 'value' => (int) $val, 'style' => 8];
                    } elseif ($col['type'] === 'currency') {
                        $cells[] = ['col' => $colNum, 'type' => 'number', 'value' => (int) $val, 'style' => 9];
                    } elseif ($col['type'] === 'text_center') {
                        $strVal = (string) $val;
                        $cells[] = ['col' => $colNum, 'type' => 'string', 'value' => $strVal, 'style' => 7];
                    } else {
                        $strVal = (string) $val;
                        $wrapCapacity = max(12, (int) floor($widths[$cIdx] - 2));
                        $lines = max(1, (int) ceil(mb_strlen($strVal) / $wrapCapacity));
                        if ($lines > $maxLines) {
                            $maxLines = $lines;
                        }
                        $cells[] = ['col' => $colNum, 'type' => 'string', 'value' => $strVal, 'style' => 6];
                    }
                }

                $rows[$rowNum++] = [
                    'height' => max(21.0, $maxLines * 15.5 + 5.5),
                    'cells' => $cells,
                ];
            }

            $lastDataRow = $rowNum - 1;

            foreach ($summaryRows as $summary) {
                $summaryCells = [
                    ['col' => 1, 'type' => 'string', 'value' => $summary['label'], 'style' => 13],
                ];
                for ($c = 2; $c < $colCount; $c++) {
                    $summaryCells[] = ['col' => $c, 'type' => 'empty', 'value' => '', 'style' => 13];
                }
                $summaryCells[] = [
                    'col' => $colCount,
                    'type' => 'formula',
                    'formula' => $summary['formula'],
                    'value' => $summary['value'],
                    'style' => 14,
                ];

                $rows[$rowNum] = ['height' => 23.0, 'cells' => $summaryCells];
                if ($colCount > 2) {
                    $merges[] = "A{$rowNum}:".$this->xlsxColumnLetter($colCount - 1).$rowNum;
                }
                $rowNum++;
            }
        }

        return $this->buildXlsxResponse([
            'name' => $sheetName,
            'widths' => $widths,
            'freezeRow' => 5,
            'autoFilter' => $lastDataRow >= 5 ? "A5:{$lastColLetter}{$lastDataRow}" : null,
            'merges' => $merges,
            'rows' => $rows,
        ], $filename);
    }

    private function buildXlsxResponse(array $sheet, string $filename): Response
    {
        $sheetName = substr(preg_replace('/[:\\\\\/\?\*\[\]]/', '', $sheet['name']) ?: 'Sheet1', 0, 31);

        $sharedStrings = [];
        $sharedIndex = [];
        $getSharedIndex = function (string $text) use (&$sharedStrings, &$sharedIndex): int {
            $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $text) ?? '';
            if ($clean !== '' && $clean !== '-' && preg_match('/^[=@\t\r]|^[+-](?!\d+$)/', $clean)) {
                $clean = "'".$clean;
            }
            if (! array_key_exists($clean, $sharedIndex)) {
                $sharedIndex[$clean] = count($sharedStrings);
                $sharedStrings[] = $clean;
            }

            return $sharedIndex[$clean];
        };

        $colsXml = '<cols>';
        foreach ($sheet['widths'] as $idx => $width) {
            $colNum = $idx + 1;
            $w = number_format(max(6.0, $width), 2, '.', '');
            $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$w}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        ksort($sheet['rows']);
        $sheetDataXml = '<sheetData>';
        foreach ($sheet['rows'] as $rowNum => $rowDef) {
            $htAttr = isset($rowDef['height'])
                ? ' ht="'.number_format((float) $rowDef['height'], 1, '.', '').'" customHeight="1"'
                : '';
            $sheetDataXml .= "<row r=\"{$rowNum}\"{$htAttr}>";

            foreach ($rowDef['cells'] as $cell) {
                $ref = $this->xlsxColumnLetter($cell['col']).$rowNum;
                $style = (int) $cell['style'];
                $type = $cell['type'];

                if ($type === 'string') {
                    $si = $getSharedIndex((string) $cell['value']);
                    $sheetDataXml .= "<c r=\"{$ref}\" t=\"s\" s=\"{$style}\"><v>{$si}</v></c>";
                } elseif ($type === 'number') {
                    $numVal = is_float($cell['value'])
                        ? number_format($cell['value'], 2, '.', '')
                        : (string) ((int) $cell['value']);
                    $sheetDataXml .= "<c r=\"{$ref}\" s=\"{$style}\"><v>{$numVal}</v></c>";
                } elseif ($type === 'formula') {
                    $f = $this->xlsxEscape((string) ($cell['formula'] ?? ''));
                    $numVal = is_float($cell['value'])
                        ? number_format($cell['value'], 2, '.', '')
                        : (string) ((int) $cell['value']);
                    $sheetDataXml .= "<c r=\"{$ref}\" s=\"{$style}\"><f>{$f}</f><v>{$numVal}</v></c>";
                } else {
                    $sheetDataXml .= "<c r=\"{$ref}\" s=\"{$style}\"/>";
                }
            }

            $sheetDataXml .= '</row>';
        }
        $sheetDataXml .= '</sheetData>';

        $freezeRow = (int) ($sheet['freezeRow'] ?? 0);
        $sheetViewInner = $freezeRow > 0
            ? '<pane ySplit="'.$freezeRow.'" topLeftCell="A'.($freezeRow + 1).'" activePane="bottomLeft" state="frozen"/>'
            : '';

        $autoFilterXml = ! empty($sheet['autoFilter'])
            ? '<autoFilter ref="'.$this->xlsxEscape($sheet['autoFilter']).'"/>'
            : '';

        $mergeXml = '';
        if (! empty($sheet['merges'])) {
            $mergeXml = '<mergeCells count="'.count($sheet['merges']).'">';
            foreach ($sheet['merges'] as $mRef) {
                $mergeXml .= '<mergeCell ref="'.$this->xlsxEscape($mRef).'"/>';
            }
            $mergeXml .= '</mergeCells>';
        }

        $worksheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView tabSelected="1" workbookViewId="0">'.$sheetViewInner.'</sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="20"/>'
            .$colsXml
            .$sheetDataXml
            .$autoFilterXml
            .$mergeXml
            .'<pageMargins left="0.5" right="0.5" top="0.7" bottom="0.7" header="0.3" footer="0.3"/>'
            .'<pageSetup orientation="landscape" paperSize="9"/>'
            .'</worksheet>';

        $sstCount = count($sharedStrings);
        $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="'.$sstCount.'" uniqueCount="'.$sstCount.'">';
        foreach ($sharedStrings as $str) {
            $preserve = ($str !== trim($str)) ? ' xml:space="preserve"' : '';
            $sharedStringsXml .= '<si><t'.$preserve.'>'.$this->xlsxEscape($str).'</t></si>';
        }
        $sharedStringsXml .= '</sst>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="1">'
            .'<numFmt numFmtId="164" formatCode="&quot;Rp &quot;#,##0"/>'
            .'</numFmts>'
            .'<fonts count="4">'
            .'<font><sz val="11"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="13"/><color rgb="FF000000"/><name val="Calibri"/></font>'
            .'<font><sz val="10"/><color rgb="FF595959"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="4">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFE9EDF4"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="4">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border>'
            .'<left style="thin"><color rgb="FFD9D9D9"/></left>'
            .'<right style="thin"><color rgb="FFD9D9D9"/></right>'
            .'<top style="thin"><color rgb="FFD9D9D9"/></top>'
            .'<bottom style="thin"><color rgb="FFD9D9D9"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'<border>'
            .'<left style="thin"><color rgb="FFBFBFBF"/></left>'
            .'<right style="thin"><color rgb="FFBFBFBF"/></right>'
            .'<top style="thin"><color rgb="FFBFBFBF"/></top>'
            .'<bottom style="thin"><color rgb="FF808080"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'<border>'
            .'<left style="thin"><color rgb="FFD9D9D9"/></left>'
            .'<right style="thin"><color rgb="FFD9D9D9"/></right>'
            .'<top style="thin"><color rgb="FF808080"/></top>'
            .'<bottom style="double"><color rgb="FF808080"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="16">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="1" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            .'<xf numFmtId="49" fontId="1" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            .'<xf numFmtId="49" fontId="1" fillId="2" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            .'<xf numFmtId="164" fontId="1" fillId="2" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            .'<xf numFmtId="49" fontId="1" fillId="2" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            .'</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            .'</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$this->xlsxEscape($sheetName).'" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';

        if (! class_exists(ZipArchive::class)) {
            abort(500, 'Ekstensi PHP ZipArchive (ext-zip) belum aktif di server untuk ekspor Excel.');
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'cd_xlsx_');
        if ($tmpPath === false) {
            abort(500, 'Tidak dapat membuat berkas sementara untuk ekspor Excel.');
        }

        try {
            $zip = new ZipArchive();
            if ($zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                abort(500, 'Gagal menyusun arsip Excel (.xlsx).');
            }
            $zip->addFromString('[Content_Types].xml', $contentTypesXml);
            $zip->addFromString('_rels/.rels', $relsXml);
            $zip->addFromString('xl/workbook.xml', $workbookXml);
            $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
            $zip->addFromString('xl/styles.xml', $stylesXml);
            $zip->addFromString('xl/sharedStrings.xml', $sharedStringsXml);
            $zip->addFromString('xl/worksheets/sheet1.xml', $worksheetXml);
            $zip->close();

            $binary = (string) file_get_contents($tmpPath);
        } finally {
            if (is_file($tmpPath)) {
                @unlink($tmpPath);
            }
        }

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function xlsxColumnLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod).$letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
    }

    private function xlsxEscape(string $value): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function downloadThemedPdf(array $rows, array $cols, array $meta, string $filename)
    {
        $perPage = 14;
        $chunks = array_chunk($rows, $perPage);
        $totalPages = max(1, count($chunks));
        $pageStreams = [];

        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i').' WIB';
        $tanggalTtd = now()->locale('id')->translatedFormat('d F Y');
        $hasLogo = is_file(public_path('logo-central-dental.jpg'));

        foreach ($chunks as $pageIdx => $pageRows) {
            $s = '';
            $xStart = 36.0;
            $tableWidth = 770.0;
            $xEnd = $xStart + $tableWidth;

            $s .= "0.043 0.290 0.545 rg\n";
            $s .= "0 589 841.89 6.28 re f\n";
            $s .= "0.043 0.643 0.773 rg\n";
            $s .= "0 587 841.89 2 re f\n";

            $s .= "0.937 0.925 0.922 rg\n";
            $s .= "0.043 0.643 0.773 RG 0.9 w\n";
            $s .= "36 524 48 48 re B\n";
            if ($hasLogo) {
                $s .= "q 44 0 0 44 38 526 cm /Im1 Do Q\n";
            }

            $s .= "0.027 0.157 0.322 rg\n";
            $s .= "BT /F2 15.5 Tf 94 560 Td (CENTRAL DENTAL CARE) Tj ET\n";

            $s .= "0.071 0.455 0.847 rg\n";
            $s .= 'BT /F2 8.8 Tf 94 547.5 Td ('.$this->pdfEscape(self::CLINIC_SUBTITLE).") Tj ET\n";

            $s .= "0.294 0.408 0.518 rg\n";
            $s .= 'BT /F1 7.8 Tf 94 536 Td ('.$this->pdfEscape('Alamat: '.self::CLINIC_ADDRESS).") Tj ET\n";
            $s .= 'BT /F1 7.8 Tf 94 525.5 Td ('.$this->pdfEscape('Telp/WA: '.self::CLINIC_PHONE.'   |   Instagram: '.self::CLINIC_INSTAGRAM).") Tj ET\n";

            $cetakLabel = "Tanggal Cetak: {$tanggalCetak}";
            $halLabel = 'Halaman '.($pageIdx + 1).' dari '.$totalPages;
            $s .= "0.192 0.322 0.451 rg\n";
            $s .= sprintf("BT /F2 8.2 Tf %.2f 546 Td (%s) Tj ET\n", $xEnd - strlen($cetakLabel) * 4.15, $this->pdfEscape($cetakLabel));
            $s .= "0.294 0.408 0.518 rg\n";
            $s .= sprintf("BT /F1 8 Tf %.2f 533 Td (%s) Tj ET\n", $xEnd - strlen($halLabel) * 4.1, $this->pdfEscape($halLabel));

            $s .= "0.043 0.290 0.545 RG 1.8 w\n";
            $s .= sprintf("%.2f 515 m %.2f 515 l S\n", $xStart, $xEnd);
            $s .= "0.043 0.643 0.773 RG 0.7 w\n";
            $s .= sprintf("%.2f 512.2 m %.2f 512.2 l S\n", $xStart, $xEnd);

            $s .= "0.027 0.157 0.322 rg\n";
            $s .= 'BT /F2 11 Tf 36 495 Td ('.$this->pdfEscape($meta['title']).") Tj ET\n";
            $s .= "0.294 0.408 0.518 rg\n";
            $s .= 'BT /F1 8.2 Tf 36 483 Td ('.$this->pdfEscape($meta['subtitle']).") Tj ET\n";

            $infoLine = (string) ($meta['info_line'] ?? '');
            if ($infoLine !== '') {
                $s .= "0.055 0.443 0.831 rg\n";
                $s .= sprintf("BT /F2 8.5 Tf %.2f 483 Td (%s) Tj ET\n", $xEnd - strlen($infoLine) * 4.25, $this->pdfEscape($infoLine));
            }

            $yTop = 472.0;
            $headerH = 26.0;
            $rowH = 25.0;

            $s .= "0.043 0.290 0.545 rg\n";
            $s .= sprintf("%.2f %.2f %.2f %.2f re f\n", $xStart, $yTop - $headerH, $tableWidth, $headerH);
            $s .= "0.043 0.643 0.773 rg\n";
            $s .= sprintf("%.2f %.2f %.2f 1.8 re f\n", $xStart, $yTop - $headerH, $tableWidth);

            $s .= "0.486 0.906 0.969 rg\n";
            $cx = $xStart;
            foreach ($cols as $col) {
                $lbl = $col['label'];
                $tx = $col['align'] === 'center'
                    ? $cx + ($col['width'] - strlen($lbl) * 4.5) / 2
                    : $cx + 7;
                $ty = $yTop - 16.5;
                $s .= sprintf("BT /F2 8.8 Tf %.2f %.2f Td (%s) Tj ET\n", $tx, $ty, $this->pdfEscape($lbl));
                $cx += $col['width'];
            }

            $cy = $yTop - $headerH;
            foreach ($pageRows as $rIdx => $r) {
                $rowBottom = $cy - $rowH;

                $s .= "0.902 0.949 0.988 rg\n";
                $s .= sprintf("%.2f %.2f %.2f %.2f re f\n", $xStart, $rowBottom, $cols[0]['width'], $rowH);

                if ($rIdx % 2 === 1) {
                    $s .= "0.949 0.973 0.992 rg\n";
                } else {
                    $s .= "1 1 1 rg\n";
                }
                $s .= sprintf("%.2f %.2f %.2f %.2f re f\n", $xStart + $cols[0]['width'], $rowBottom, $tableWidth - $cols[0]['width'], $rowH);

                $cx = $xStart;
                foreach ($cols as $cIdx => $col) {
                    $rawVal = (string) ($r[$col['key']] ?? '');
                    $text = $this->truncatePdfText($rawVal, $col['width'] - 12, 8.6);
                    if ($text !== '') {
                        $font = ($col['bold'] || $cIdx === 0) ? '/F2' : '/F1';
                        if ($cIdx === 0) {
                            $s .= "0.055 0.443 0.831 rg\n";
                        } elseif ($col['bold']) {
                            $s .= "0.039 0.133 0.251 rg\n";
                        } else {
                            $s .= "0.051 0.208 0.384 rg\n";
                        }
                        $tx = $col['align'] === 'center'
                            ? $cx + ($col['width'] - strlen($text) * 4.3) / 2
                            : $cx + 7;
                        $ty = $rowBottom + 8.8;
                        $s .= sprintf("BT %s 8.6 Tf %.2f %.2f Td (%s) Tj ET\n", $font, $tx, $ty, $this->pdfEscape($text));
                    }
                    $cx += $col['width'];
                }

                $s .= "0.769 0.875 0.961 RG 0.55 w\n";
                $s .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $xStart, $rowBottom, $xEnd, $rowBottom);
                $cy = $rowBottom;
            }

            $s .= "0.608 0.796 0.937 RG 0.55 w\n";
            $cx = $xStart;
            $yBottomAll = $yTop - $headerH - count($pageRows) * $rowH;
            for ($i = 0; $i <= count($cols); $i++) {
                $yLineTop = ($i === 0 || $i === count($cols)) ? $yTop : ($yTop - $headerH);
                $s .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $cx, $yLineTop, $cx, $yBottomAll);
                if ($i < count($cols)) {
                    $cx += $cols[$i]['width'];
                }
            }

            $footerY = max(24.0, $yBottomAll - 22.0);
            $s .= "0.608 0.796 0.937 RG 0.6 w\n";
            $s .= sprintf("%.2f %.2f m %.2f %.2f l S\n", $xStart, $footerY + 11, $xEnd, $footerY + 11);

            $s .= "0.294 0.408 0.518 rg\n";
            $s .= sprintf("BT /F1 7.8 Tf %.2f %.2f Td (Dicetak melalui Sistem Informasi Manajemen Central Dental Care - @central.dentalcare) Tj ET\n", $xStart, $footerY);

            $ttdText = "Tayan Hilir, {$tanggalTtd}  |  Administrasi Central Dental Care";
            $s .= "0.043 0.290 0.545 rg\n";
            $s .= sprintf("BT /F2 8 Tf %.2f %.2f Td (%s) Tj ET\n", $xEnd - strlen($ttdText) * 4.1, $footerY, $this->pdfEscape($ttdText));

            $pageStreams[] = $s;
        }

        $pdfBinary = $this->compilePdfDocument($pageStreams);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function truncatePdfText(string $text, float $maxWidthPt, float $fontSize): string
    {
        $clean = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $text);
        if ($clean === false) {
            $clean = preg_replace('/[^\x20-\x7E]/', '', $text);
        }
        $avgCharWidth = $fontSize * 0.485;
        $maxChars = max(4, (int) floor($maxWidthPt / $avgCharWidth));
        if (strlen($clean) > $maxChars) {
            return substr($clean, 0, $maxChars - 3).'...';
        }

        return $clean;
    }

    private function pdfEscape(string $s): string
    {
        $encoded = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $s);
        if ($encoded === false) {
            $encoded = preg_replace('/[^\x20-\x7E]/', ' ', $s) ?? '';
        }

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $encoded);
    }

    private function compilePdfDocument(array $pageStreams): string
    {
        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $nextId = 5;
        $logoObjId = null;
        $logoPath = public_path('logo-central-dental.jpg');
        if (is_file($logoPath)) {
            $imgInfo = @getimagesize($logoPath);
            $rawJpeg = (string) file_get_contents($logoPath);
            if ($imgInfo && $rawJpeg !== '') {
                $logoObjId = $nextId++;
                $w = (int) $imgInfo[0];
                $h = (int) $imgInfo[1];
                $cs = (($imgInfo['channels'] ?? 3) === 1) ? '/DeviceGray' : '/DeviceRGB';
                $len = strlen($rawJpeg);
                $objects[$logoObjId] = "<< /Type /XObject /Subtype /Image /Width {$w} /Height {$h} /ColorSpace {$cs} /BitsPerComponent 8 /Filter /DCTDecode /Length {$len} >>\nstream\n{$rawJpeg}\nendstream";
            }
        }

        $xObjRef = $logoObjId ? " /XObject << /Im1 {$logoObjId} 0 R >>" : '';

        $kids = [];
        foreach ($pageStreams as $stream) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $kids[] = "{$pageId} 0 R";
            $len = strlen($stream);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$stream}endstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 841.89 595.28] /Resources << /Font << /F1 3 0 R /F2 4 0 R >>{$xObjRef} >> /Contents {$contentId} 0 R >>";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($kids).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjs = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjs}\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < $totalObjs; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size {$totalObjs} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
