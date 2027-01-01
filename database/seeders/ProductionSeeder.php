<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Tindakan;
use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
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

        foreach ($daftarTindakan as $item) {
            Tindakan::firstOrCreate(
                ['nama_tindakan' => $item['nama_tindakan']],
                $item
            );
        }

        $adminUsername = trim((string) env('ADMIN_INIT_USERNAME', 'Admin Central'));
        $adminPassword = (string) env('ADMIN_INIT_PASSWORD', '');
        if ($adminUsername !== '' && mb_strlen($adminPassword) >= 10 && Admin::count() === 0) {
            Admin::create([
                'username' => $adminUsername,
                'password' => $adminPassword,
            ]);
        }

        $dokterUsername = trim((string) env('DOKTER_INIT_USERNAME', 'Perawat Central'));
        $dokterPassword = (string) env('DOKTER_INIT_PASSWORD', '');
        $dokterNama = trim((string) env('DOKTER_INIT_NAME', 'Perawat Central'));
        if ($dokterUsername !== '' && mb_strlen($dokterPassword) >= 10 && Dokter::count() === 0) {
            Dokter::create([
                'nama_lengkap' => $dokterNama !== '' ? $dokterNama : 'Perawat Central',
                'username' => $dokterUsername,
                'password' => $dokterPassword,
            ]);
        }
    }
}
