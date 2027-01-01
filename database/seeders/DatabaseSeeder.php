<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\CatatanKunjungan;
use App\Models\DetailTindakan;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Penjadwalan;
use App\Models\RekamMedis;
use App\Models\Tindakan;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->call(ProductionSeeder::class);

            return;
        }

        $admin = Admin::firstOrCreate(
            ['username' => 'admin'],
            ['password' => 'password']
        );

        $dokter1 = Dokter::firstOrCreate(
            ['username' => 'dokter'],
            ['nama_lengkap' => 'drg. Amanda Putri', 'password' => 'password']
        );

        $dokter2 = Dokter::firstOrCreate(
            ['username' => 'dokter2'],
            ['nama_lengkap' => 'drg. Hendra Wijaya, Sp.KG', 'password' => 'password']
        );

        $dokter3 = Dokter::firstOrCreate(
            ['username' => 'dokter3'],
            ['nama_lengkap' => 'drg. Nadia Kusuma, Sp.BM', 'password' => 'password']
        );

        $daftarTindakan = [
            ['kategori' => 'Screening / Pemeriksaan', 'nama_tindakan' => 'Pemeriksaan Gigi', 'harga' => null],
            ['kategori' => 'Screening / Pemeriksaan', 'nama_tindakan' => 'Premedikasi', 'harga' => null],
            ['kategori' => 'Screening / Pemeriksaan', 'nama_tindakan' => 'Premedikasi & Obat', 'harga' => null],

            ['kategori' => 'Ekstraksi / Pencabutan', 'nama_tindakan' => 'Ekstraksi - Gigi Susu', 'harga' => null],
            ['kategori' => 'Ekstraksi / Pencabutan', 'nama_tindakan' => 'Ekstraksi - Gigi Goyang (Anastesi Topikal)', 'harga' => 100000],
            ['kategori' => 'Ekstraksi / Pencabutan', 'nama_tindakan' => 'Ekstraksi - Gigi Normal (Infiltrasi Anastesi)', 'harga' => null],
            ['kategori' => 'Ekstraksi / Pencabutan', 'nama_tindakan' => 'Ekstraksi - Gigi dengan Kasus Tertentu', 'harga' => null],

            ['kategori' => 'Scalling / Pembersihan Karang Gigi', 'nama_tindakan' => 'Scalling - Skor 1 (Ringan)', 'harga' => 150000],
            ['kategori' => 'Scalling / Pembersihan Karang Gigi', 'nama_tindakan' => 'Scalling - Skor 2 (Sedang)', 'harga' => 200000],
            ['kategori' => 'Scalling / Pembersihan Karang Gigi', 'nama_tindakan' => 'Scalling - Skor 3', 'harga' => 250000],
            ['kategori' => 'Scalling / Pembersihan Karang Gigi', 'nama_tindakan' => 'Scalling - Skor 3 + Stain', 'harga' => 300000],

            ['kategori' => 'Restorasi / Penambalan', 'nama_tindakan' => 'Restorasi - Karies Mencapai Email', 'harga' => 200000],
            ['kategori' => 'Restorasi / Penambalan', 'nama_tindakan' => 'Restorasi - Karies Mencapai Dentin', 'harga' => null],
            ['kategori' => 'Restorasi / Penambalan', 'nama_tindakan' => 'Restorasi - Karies Mendekati Pulpa', 'harga' => 300000],
        ];

        $tindakanMap = [];
        foreach ($daftarTindakan as $item) {
            $t = Tindakan::firstOrCreate(
                ['nama_tindakan' => $item['nama_tindakan']],
                $item
            );
            $tindakanMap[$item['nama_tindakan']] = $t;
        }

        $dataPasien = [
            ['Budi Santoso', '081234567890', '1985-05-12', 'L', 'Pegawai Swasta', 'Jl. Mawar No. 123, Tayan Hilir'],
            ['Siti Aminah', '085566789432', '1992-11-03', 'P', 'Guru SMA', 'Jl. Melati No. 8, Tayan Hilir'],
            ['Andi Wijaya', '087711223344', '1987-02-20', 'L', 'Wiraswasta', 'Jl. Kenanga No. 5, Kawat, Tayan'],
            ['Rina Kartika', '081345678901', '1996-07-18', 'P', 'Apoteker', 'Jl. Tanjung Pura No. 42, Pulau Tayan'],
            ['Dedi Kurniawan', '082198765432', '1978-09-25', 'L', 'PNS / ASN', 'Jl. Merdeka No. 17, Balai Ingin, Tayan'],
            ['Maya Sari', '085233445566', '2002-03-14', 'P', 'Mahasiswi', 'Jl. Cempaka Putih No. 11, Pedalaman'],
            ['Hendra Gunawan', '081122334455', '1983-12-08', 'L', 'Karyawan BUMN', 'Kompleks Antam Blok B2 No. 9, Tayan'],
            ['Lestari Wulandari', '089655443322', '1990-06-30', 'P', 'Ibu Rumah Tangga', 'Jl. Ahmad Yani No. 64, Tayan Hilir'],
            ['Fajar Nugroho', '081987654321', '2017-04-10', 'L', 'Pelajar SD', 'Jl. Dahlia No. 19, Kawat, Tayan'],
            ['Dewi Anggraini', '085712344321', '1994-01-22', 'P', 'Akuntan', 'Jl. Diponegoro No. 31, Tayan Hilir'],
            ['Reza Pratama', '081399887766', '1989-08-15', 'L', 'Arsitek', 'Jl. Sudirman No. 77, Sosok, Tayan'],
            ['Nurul Hidayah', '082244556677', '1998-10-05', 'P', 'Bidan', 'Jl. Flamboyan No. 3, Pulau Tayan'],
        ];

        $pasienMap = [];
        foreach ($dataPasien as [$nama, $hp, $lahir, $jk, $kerja, $alamat]) {
            $pasienMap[$nama] = Pasien::firstOrCreate(
                ['nama_pasien' => $nama],
                [
                    'no_handphone' => $hp,
                    'tanggal_lahir' => $lahir,
                    'jenis_kelamin' => $jk,
                    'pekerjaan' => $kerja,
                    'alamat' => $alamat,
                    'status' => 'aktif',
                ]
            );
        }

        $profilMedis = [
            'Budi Santoso' => [
                'tekanan_darah' => '120/90',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => 'Asma',
                'alergi' => 'Angin',
            ],
            'Siti Aminah' => [
                'tekanan_darah' => '118/78',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => 'Maag Kronis (Gastritis)',
                'alergi' => 'Antibiotik Amoxicillin',
            ],
            'Andi Wijaya' => [
                'tekanan_darah' => '125/82',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => null,
                'alergi' => null,
            ],
            'Rina Kartika' => [
                'tekanan_darah' => '110/75',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => null,
                'alergi' => 'Ibuprofen & Lateks',
            ],
            'Dedi Kurniawan' => [
                'tekanan_darah' => '135/88',
                'penyakit_jantung' => false,
                'diabetes' => true,
                'hepatitis' => false,
                'penyakit_lainnya' => 'Hipertensi Terkontrol',
                'alergi' => 'Paracetamol Dosis Tinggi',
            ],
            'Maya Sari' => [
                'tekanan_darah' => '115/76',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => null,
                'alergi' => 'Debu & Cuaca Dingin',
            ],
            'Hendra Gunawan' => [
                'tekanan_darah' => '128/84',
                'penyakit_jantung' => true,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => null,
                'alergi' => 'Aspirin',
            ],
            'Lestari Wulandari' => [
                'tekanan_darah' => '122/80',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => 'Migrain Episodik',
                'alergi' => 'Seafood & Udang',
            ],
            'Fajar Nugroho' => [
                'tekanan_darah' => '100/70',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => false,
                'penyakit_lainnya' => null,
                'alergi' => null,
            ],
            'Dewi Anggraini' => [
                'tekanan_darah' => '116/74',
                'penyakit_jantung' => false,
                'diabetes' => false,
                'hepatitis' => true,
                'penyakit_lainnya' => null,
                'alergi' => 'Asam Mefenamat',
            ],
        ];

        $rekamMap = [];
        foreach ($profilMedis as $namaPasien => $medisData) {
            $pasien = $pasienMap[$namaPasien];
            $rekamMap[$namaPasien] = RekamMedis::updateOrCreate(
                ['id_pasien' => $pasien->id_pasien],
                $medisData
            );
        }

        $today = today();

        $riwayatDummy = [
            [
                'pasien' => 'Budi Santoso',
                'dokter' => $dokter1,
                'tanggal' => $today->copy()->subDays(9)->toDateString(),
                'jam' => '09:00:00',
                'tekanan_darah' => '125/85',
                'anamnesis' => 'Pasien mengeluhkan gusi sering berdarah saat menyikat gigi pagi hari serta terdapat penumpukan karang gigi pada rahang bawah bagian depan.',
                'pemeriksaan_objektif' => 'Tampak kalkulus supragingiva dan subgingiva skor 2 pada regio anterior rahang bawah (gigi 31, 32, 41, 42) disertai hiperemis gingiva marginalis.',
                'diagnosa' => 'Gingivitis marginalis kronis et causa kalkulus dentalis (K05.1).',
                'permukaan_gigi' => [
                    '31' => ['atas', 'bawah'],
                    '32' => ['atas', 'bawah'],
                    '41' => ['atas', 'bawah'],
                    '42' => ['atas', 'bawah'],
                ],
                'tindakan' => [
                    ['nama' => 'Pemeriksaan Gigi', 'deskripsi' => 'Screening kebersihan rongga mulut dan indeks kalkulus', 'harga' => 50000],
                    ['nama' => 'Scalling - Skor 2 (Sedang)', 'deskripsi' => 'Pembersihan karang gigi rahang atas dan bawah dengan ultrasonic scaler', 'harga' => 200000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Siti Aminah',
                'dokter' => $dokter1,
                'tanggal' => $today->copy()->subDays(6)->toDateString(),
                'jam' => '10:00:00',
                'tekanan_darah' => '122/80',
                'anamnesis' => 'Pasien datang dengan keluhan gigi geraham kiri bawah berlubang dan sering terselip sisa makanan sejak 2 bulan terakhir, terasa ngilu saat minum air dingin.',
                'pemeriksaan_objektif' => 'Kavitas kelas I mencapai dentin pada permukaan oklusal gigi 36, tes sondasi (+), perkusi (-), palpasi (-), vitalitas (+).',
                'diagnosa' => 'Karies dentin profundus (Pulpitis reversibel) pada elemen gigi 36 (K02.1).',
                'permukaan_gigi' => [
                    '36' => ['tengah', 'atas'],
                ],
                'tindakan' => [
                    ['nama' => 'Pemeriksaan Gigi', 'deskripsi' => 'Pemeriksaan klinis dan tes vitalitas gigi 36', 'harga' => 50000],
                    ['nama' => 'Restorasi - Karies Mencapai Dentin', 'deskripsi' => 'Penambalan resin komposit sinar (light-cured) shade A2 pada oklusal gigi 36', 'harga' => 250000],
                ],
                'metode' => 'transfer',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Siti Aminah',
                'dokter' => $dokter2,
                'tanggal' => $today->copy()->subDays(3)->toDateString(),
                'jam' => '11:00:00',
                'tekanan_darah' => '120/78',
                'anamnesis' => 'Pasien kontrol tambalan gigi 36 sudah nyaman, sekaligus ingin menambal gigi geraham kanan bawah yang mulai terasa kasar pada bagian permukaan kunyah.',
                'pemeriksaan_objektif' => 'Restorasi gigi 36 baik dan utuh. Pada gigi 46 tampak karies superfisial mencapai lapisan email pada pit dan fisura oklusal.',
                'diagnosa' => 'Karies email (Karies superfisialis) pada elemen gigi 46 (K02.0).',
                'permukaan_gigi' => [
                    '46' => ['tengah'],
                ],
                'tindakan' => [
                    ['nama' => 'Restorasi - Karies Mencapai Email', 'deskripsi' => 'Penambalan komposit preventif pit dan fisura oklusal gigi 46', 'harga' => 200000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Siti Aminah',
                'dokter' => $dokter1,
                'tanggal' => $today->copy()->subDays(1)->toDateString(),
                'jam' => '09:30:00',
                'tekanan_darah' => '118/78',
                'anamnesis' => 'Pasien ingin membersihkan karang gigi rutin semesteran agar gusi tetap sehat.',
                'pemeriksaan_objektif' => 'Kalkulus minimal skor 1 pada lingual gigi anterior bawah (31, 41). Gingiva sehat, tidak ada poket periodontal.',
                'diagnosa' => 'Kalkulus supragingiva ringan regio anterior mandibula (K03.6).',
                'permukaan_gigi' => [
                    '31' => ['bawah'],
                    '41' => ['bawah'],
                ],
                'tindakan' => [
                    ['nama' => 'Scalling - Skor 1 (Ringan)', 'deskripsi' => 'Scalling full mouth dan polishing pasta profilaksis', 'harga' => 150000],
                ],
                'metode' => 'transfer',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Andi Wijaya',
                'dokter' => $dokter2,
                'tanggal' => $today->copy()->subDays(5)->toDateString(),
                'jam' => '13:30:00',
                'tekanan_darah' => '128/82',
                'anamnesis' => 'Pasien mengeluhkan noda kecokelatan akibat kopi dan rokok pada gigi depan atas dan bawah serta karang gigi tebal yang mengganggu.',
                'pemeriksaan_objektif' => 'Kalkulus subgingiva dan supragingiva skor 3 disertai extrinsic stain tebal pada permukaan labial dan palatal gigi 12, 11, 21, 22.',
                'diagnosa' => 'Deposit kalkulus berat disertai stain ekstrinsik pada gigi anterior maksila (K03.6).',
                'permukaan_gigi' => [
                    '12' => ['atas', 'bawah'],
                    '11' => ['atas', 'bawah'],
                    '21' => ['atas', 'bawah'],
                    '22' => ['atas', 'bawah'],
                ],
                'tindakan' => [
                    ['nama' => 'Scalling - Skor 3 + Stain', 'deskripsi' => 'Ultrasonic scalling mendalam + penghilangan stain nikotin/kopi dan polishing', 'harga' => 300000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Andi Wijaya',
                'dokter' => $dokter1,
                'tanggal' => $today->copy()->subDays(2)->toDateString(),
                'jam' => '14:00:00',
                'tekanan_darah' => '125/82',
                'anamnesis' => 'Setelah karang gigi dibersihkan, terlihat lubang cukup dalam pada gigi geraham kanan atas yang terasa ngilu tajam saat minum es.',
                'pemeriksaan_objektif' => 'Kavitas kelas II mesio-oklusal pada gigi 16 mendekati atap kamar pulpa, tes dingin (+) ngilu sesaat, perkusi (-).',
                'diagnosa' => 'Karies profundus mendekati pulpa dengan hiperemia pulpa pada gigi 16 (K02.1).',
                'permukaan_gigi' => [
                    '16' => ['tengah', 'kiri', 'atas'],
                ],
                'tindakan' => [
                    ['nama' => 'Premedikasi', 'deskripsi' => 'Aplikasi pulp capping kalsium hidroksida dan lining GIC', 'harga' => 75000],
                    ['nama' => 'Restorasi - Karies Mendekati Pulpa', 'deskripsi' => 'Restorasi komposit berlapis kelas II mesio-oklusal gigi 16', 'harga' => 300000],
                ],
                'metode' => 'transfer',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Rina Kartika',
                'dokter' => $dokter1,
                'tanggal' => $today->copy()->subDays(4)->toDateString(),
                'jam' => '10:30:00',
                'tekanan_darah' => '112/74',
                'anamnesis' => 'Pasien mengeluhkan gigi geraham kiri atas berdenyut sejak kemarin malam sehingga sulit tidur, belum sempat minum obat pereda nyeri karena alergi Ibuprofen.',
                'pemeriksaan_objektif' => 'Gigi 26 mengalami karies luas disertai pembengkakan ringan pada mukosa bukal, perkusi (+) nyeri sedang. Diresepkan antibiotik non-penisilin dan analgesik paracetamol.',
                'diagnosa' => 'Periodontitis apikalis akut et causa nekrosis pulpa gigi 26 (K04.4).',
                'permukaan_gigi' => [
                    '26' => ['atas', 'bawah', 'kiri', 'kanan', 'tengah'],
                ],
                'tindakan' => [
                    ['nama' => 'Pemeriksaan Gigi', 'deskripsi' => 'Pemeriksaan intraoral dan observasi abses periapikal gigi 26', 'harga' => 50000],
                    ['nama' => 'Premedikasi & Obat', 'deskripsi' => 'Pemberian premedikasi antibiotik Clindamycin dan Paracetamol selama 5 hari sebelum tindakan ekstraksi', 'harga' => 120000],
                ],
                'metode' => 'transfer',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Rina Kartika',
                'dokter' => $dokter3,
                'tanggal' => $today->copy()->subDays(1)->toDateString(),
                'jam' => '13:30:00',
                'tekanan_darah' => '110/75',
                'anamnesis' => 'Pasien kembali setelah menyelesaikan obat premedikasi selama 3 hari. Nyeri dan bengkak pada gusi kiri atas sudah reda sepenuhnya dan siap dilakukan pencabutan.',
                'pemeriksaan_objektif' => 'Mukosa sekitar gigi 26 tenang, tidak ada tanda inflamasi akut, perkusi (-), tekanan darah stabil 110/75 mmHg.',
                'diagnosa' => 'Nekrosis pulpa pasca premedikasi pada elemen gigi 26, indikasi ekstraksi (K04.1).',
                'permukaan_gigi' => [
                    '26' => ['atas', 'bawah', 'kiri', 'kanan', 'tengah'],
                ],
                'tindakan' => [
                    ['nama' => 'Ekstraksi - Gigi Normal (Infiltrasi Anastesi)', 'deskripsi' => 'Pencabutan gigi 26 dengan anestesi infiltrasi lidokain menggunakan sarung tangan non-lateks (nitril)', 'harga' => 250000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Dedi Kurniawan',
                'dokter' => $dokter3,
                'tanggal' => $today->copy()->subDays(5)->toDateString(),
                'jam' => '09:00:00',
                'tekanan_darah' => '138/88',
                'anamnesis' => 'Pasien datang dengan keluhan dua gigi depan bawah goyang derajat 2-3 sehingga terasa tidak nyaman saat mengunyah makanan.',
                'pemeriksaan_objektif' => 'Mobilitas grade 3 pada gigi 31 dan 41 akibat resorpsi tulang alveolar fisiologis/periodontitis kronis. GDS puasa terkontrol 118 mg/dL.',
                'diagnosa' => 'Periodontitis kronis disertai mobilitas gigi derajat 3 pada elemen 31 dan 41 (K05.3).',
                'permukaan_gigi' => [
                    '31' => ['atas', 'bawah', 'kiri', 'kanan'],
                    '41' => ['atas', 'bawah', 'kiri', 'kanan'],
                ],
                'tindakan' => [
                    ['nama' => 'Ekstraksi - Gigi Goyang (Anastesi Topikal)', 'deskripsi' => 'Ekstraksi atraumatik gigi 31 dan 41 dengan anestesi topikal serta kontrol perdarahan', 'harga' => 100000],
                    ['nama' => 'Premedikasi & Obat', 'deskripsi' => 'Pemberian obat kumur antiseptik Chlorhexidine dan analgesik', 'harga' => 80000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Dedi Kurniawan',
                'dokter' => $dokter2,
                'tanggal' => $today->copy()->subDays(2)->toDateString(),
                'jam' => '10:00:00',
                'tekanan_darah' => '135/88',
                'anamnesis' => 'Kontrol luka pasca pencabutan gigi depan bawah sekaligus menambal gigi premolar kanan atas yang berlubang.',
                'pemeriksaan_objektif' => 'Soket pasca ekstraksi 31 dan 41 menutup baik tanpa tanda infeksi. Terdapat karies dentin pada distal gigi 15.',
                'diagnosa' => 'Karies dentin kelas II pada elemen gigi 15 (K02.1).',
                'permukaan_gigi' => [
                    '15' => ['tengah', 'kiri'],
                ],
                'tindakan' => [
                    ['nama' => 'Restorasi - Karies Mencapai Dentin', 'deskripsi' => 'Penambalan GIC (Glass Ionomer Cement) pada kavitas disto-oklusal gigi 15', 'harga' => 225000],
                ],
                'metode' => 'transfer',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Fajar Nugroho',
                'dokter' => $dokter1,
                'tanggal' => $today->copy()->subDays(3)->toDateString(),
                'jam' => '15:00:00',
                'tekanan_darah' => '100/70',
                'anamnesis' => 'Pasien diantar orang tua karena gigi susu geraham kanan atas sudah goyang dan gigi tetap penggantinya mulai tampak tumbuh.',
                'pemeriksaan_objektif' => 'Gigi decidui 54 dan 55 mengalami persistensi dengan mobilitas derajat 3, mahkota gigi premolar permanen sudah mulai erupsi.',
                'diagnosa' => 'Persistensi gigi sulung (decidui) elemen 54 dan 55 (K00.6).',
                'permukaan_gigi' => [
                    '54' => ['atas', 'bawah', 'kiri', 'kanan', 'tengah'],
                    '55' => ['atas', 'bawah', 'kiri', 'kanan', 'tengah'],
                ],
                'tindakan' => [
                    ['nama' => 'Ekstraksi - Gigi Susu', 'deskripsi' => 'Pencabutan gigi susu 54 dan 55 dengan anestesi topikal gel rasa buah', 'harga' => 150000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Dewi Anggraini',
                'dokter' => $dokter1,
                'tanggal' => $today->toDateString(),
                'jam' => '08:30:00',
                'tekanan_darah' => '116/74',
                'anamnesis' => 'Pasien datang untuk pembersihan karang gigi menyeluruh dan penambalan estetis pada gigi seri depan kanan atas yang sedikit terkikis.',
                'pemeriksaan_objektif' => 'Kalkulus skor 2 pada regio posterior dan karies email mesial pada gigi 11.',
                'diagnosa' => 'Karies email gigi 11 disertai kalkulus dentalis skor 2 (K02.0).',
                'permukaan_gigi' => [
                    '11' => ['kanan', 'atas'],
                ],
                'tindakan' => [
                    ['nama' => 'Scalling - Skor 2 (Sedang)', 'deskripsi' => 'Scalling rahang atas dan bawah + polishing', 'harga' => 200000],
                    ['nama' => 'Restorasi - Karies Mencapai Email', 'deskripsi' => 'Direct composite estetis pada mesial gigi 11', 'harga' => 200000],
                ],
                'metode' => 'transfer',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Hendra Gunawan',
                'dokter' => $dokter1,
                'tanggal' => $today->toDateString(),
                'jam' => '09:30:00',
                'tekanan_darah' => '128/84',
                'anamnesis' => 'Pasien mengeluhkan ngilu ringan pada leher gigi taring dan premolar kiri bawah saat menyikat gigi.',
                'pemeriksaan_objektif' => 'Abrasi servikal mencapai dentin pada aspek bukal gigi 33 dan 34, vitalitas (+), perkusi (-).',
                'diagnosa' => 'Abrasi servikal gigi 33 dan 34 (K03.1).',
                'permukaan_gigi' => [
                    '33' => ['bawah'],
                    '34' => ['bawah', 'tengah'],
                ],
                'tindakan' => [
                    ['nama' => 'Restorasi - Karies Mencapai Dentin', 'deskripsi' => 'Penambalan servikal kelas V dengan resin-modified GIC pada gigi 33 dan 34', 'harga' => 300000],
                ],
                'metode' => 'cash',
                'status_pembayaran' => 'lunas',
            ],

            [
                'pasien' => 'Maya Sari',
                'dokter' => $dokter1,
                'tanggal' => $today->toDateString(),
                'jam' => '10:30:00',
                'tekanan_darah' => '115/76',
                'anamnesis' => 'Pasien mengeluhkan gigi geraham kanan bawah terasa berlubang dan ngilu saat makan manis.',
                'pemeriksaan_objektif' => 'Kavitas kelas I mencapai dentin pada gigi 47, sondasi (+), perkusi (-).',
                'diagnosa' => 'Pulpitis reversibel et causa karies dentin gigi 47 (K02.1).',
                'permukaan_gigi' => [
                    '47' => ['tengah', 'kanan'],
                ],
                'tindakan' => [
                    ['nama' => 'Pemeriksaan Gigi', 'deskripsi' => 'Pemeriksaan klinis intraoral', 'harga' => 50000],
                    ['nama' => 'Restorasi - Karies Mendekati Pulpa', 'deskripsi' => 'Penambalan komposit posterior gigi 47 dengan base lining', 'harga' => 300000],
                ],
                'metode' => null,
                'status_pembayaran' => 'belum_bayar',
            ],

            [
                'pasien' => 'Lestari Wulandari',
                'dokter' => $dokter1,
                'tanggal' => $today->toDateString(),
                'jam' => '11:30:00',
                'tekanan_darah' => '122/80',
                'anamnesis' => 'Pasien mengeluhkan sisa akar gigi geraham kiri bawah sering menimbulkan bau mulut dan gusi bengkak berulang.',
                'pemeriksaan_objektif' => 'Gangren radiks pada elemen gigi 37 dengan bifurkasi terbuka, mukosa sekitar tenang.',
                'diagnosa' => 'Gangren radiks elemen gigi 37 indikasi ekstraksi komplikasi ringan (K04.1).',
                'permukaan_gigi' => [
                    '37' => ['atas', 'bawah', 'kiri', 'kanan', 'tengah'],
                ],
                'tindakan' => [
                    ['nama' => 'Scalling - Skor 1 (Ringan)', 'deskripsi' => 'Pembersihan kalkulus lokal regio kerja sebelum tindakan ekstraksi', 'harga' => 150000],
                    ['nama' => 'Ekstraksi - Gigi dengan Kasus Tertentu', 'deskripsi' => 'Separasi dan ekstraksi sisa akar gigi 37 + penjahitan 1 simpul', 'harga' => null],
                ],
                'metode' => null,
                'status_pembayaran' => null,
            ],
        ];

        foreach ($riwayatDummy as $item) {
            $pasien = $pasienMap[$item['pasien']];
            $rekam = $rekamMap[$item['pasien']];
            $dokter = $item['dokter'];

            $sudahAda = CatatanKunjungan::where('id_rekam_medis', $rekam->id_rekam_medis)
                ->whereDate('tanggal_periksa', $item['tanggal'])
                ->where('diagnosa', $item['diagnosa'])
                ->exists();

            if ($sudahAda) {
                continue;
            }

            $statusJadwal = $item['status_pembayaran'] === 'lunas' ? 'selesai' : 'dalam_perawatan';

            $jadwal = Penjadwalan::firstOrCreate(
                [
                    'id_pasien' => $pasien->id_pasien,
                    'tanggal_kunjungan' => $item['tanggal'],
                    'jam_kunjungan' => $item['jam'],
                ],
                [
                    'id_admin' => $admin->id_admin,
                    'id_dokter' => $dokter->id_dokter,
                    'prioritas' => 'normal',
                    'status_antrian' => $statusJadwal,
                ]
            );

            $catatan = CatatanKunjungan::create([
                'id_rekam_medis' => $rekam->id_rekam_medis,
                'id_dokter' => $dokter->id_dokter,
                'id_jadwal' => $jadwal->id_jadwal,
                'tanggal_periksa' => $item['tanggal'],
                'tekanan_darah' => $item['tekanan_darah'],
                'anamnesis' => $item['anamnesis'],
                'pemeriksaan_objektif' => $item['pemeriksaan_objektif'],
                'diagnosa' => $item['diagnosa'],
                'elemen_gigi' => array_map('strval', array_keys($item['permukaan_gigi'])),
                'permukaan_gigi' => $item['permukaan_gigi'],
            ]);

            $total = 0;
            foreach ($item['tindakan'] as $row) {
                $master = $tindakanMap[$row['nama']] ?? null;
                DetailTindakan::create([
                    'id_catatan' => $catatan->id_catatan,
                    'id_tindakan' => $master?->id_tindakan,
                    'nama_tindakan' => $row['nama'],
                    'deskripsi' => $row['deskripsi'],
                    'harga' => $row['harga'],
                ]);
                $total += (int) ($row['harga'] ?? 0);
            }

            if ($item['status_pembayaran'] === 'lunas') {
                Transaksi::create([
                    'id_catatan' => $catatan->id_catatan,
                    'id_admin' => $admin->id_admin,
                    'total_harga' => $total,
                    'metode_pembayaran' => $item['metode'],
                    'tanggal_pembayaran' => $item['tanggal'],
                    'status_pembayaran' => 'lunas',
                ]);
            } elseif ($item['status_pembayaran'] === 'belum_bayar') {
                Transaksi::create([
                    'id_catatan' => $catatan->id_catatan,
                    'id_admin' => $admin->id_admin,
                    'total_harga' => $total,
                    'metode_pembayaran' => null,
                    'tanggal_pembayaran' => null,
                    'status_pembayaran' => 'belum_bayar',
                ]);
            }
        }

        $jadwalMendatang = [
            ['pasien' => 'Reza Pratama', 'dokter' => $dokter1, 'tanggal' => $today->toDateString(), 'jam' => '13:30:00'],
            ['pasien' => 'Nurul Hidayah', 'dokter' => $dokter1, 'tanggal' => $today->toDateString(), 'jam' => '15:00:00'],

            ['pasien' => 'Siti Aminah', 'dokter' => $dokter1, 'tanggal' => $today->copy()->addDays(1)->toDateString(), 'jam' => '09:00:00'],
            ['pasien' => 'Andi Wijaya', 'dokter' => $dokter2, 'tanggal' => $today->copy()->addDays(1)->toDateString(), 'jam' => '10:30:00'],
            ['pasien' => 'Rina Kartika', 'dokter' => $dokter3, 'tanggal' => $today->copy()->addDays(2)->toDateString(), 'jam' => '09:30:00'],
            ['pasien' => 'Dedi Kurniawan', 'dokter' => $dokter2, 'tanggal' => $today->copy()->addDays(2)->toDateString(), 'jam' => '13:00:00'],
            ['pasien' => 'Fajar Nugroho', 'dokter' => $dokter1, 'tanggal' => $today->copy()->addDays(3)->toDateString(), 'jam' => '10:00:00'],
        ];

        foreach ($jadwalMendatang as $j) {
            $pasien = $pasienMap[$j['pasien']];

            Penjadwalan::where('id_pasien', $pasien->id_pasien)
                ->where('status_antrian', 'menunggu')
                ->whereDoesntHave('catatan')
                ->whereDate('tanggal_kunjungan', '<', $today)
                ->update(['tanggal_kunjungan' => $j['tanggal'], 'jam_kunjungan' => $j['jam']]);

            $punyaAktif = Penjadwalan::where('id_pasien', $pasien->id_pasien)
                ->where('status_antrian', '!=', 'selesai')
                ->exists();

            if (! $punyaAktif && ! Penjadwalan::bentrok($j['dokter']->id_dokter, $j['tanggal'], $j['jam'])) {
                Penjadwalan::create([
                    'id_pasien' => $pasien->id_pasien,
                    'id_admin' => $admin->id_admin,
                    'id_dokter' => $j['dokter']->id_dokter,
                    'tanggal_kunjungan' => $j['tanggal'],
                    'jam_kunjungan' => $j['jam'],
                    'prioritas' => 'normal',
                    'status_antrian' => 'menunggu',
                ]);
            }
        }
    }
}
