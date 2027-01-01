<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Penjadwalan;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatData;
use Tests\TestCase;

class AlurLengkapTest extends TestCase
{
    use BuatData, RefreshDatabase;

    public function test_jadwal_catatan_biaya_dan_halaman_berisi_data(): void
    {
        $admin = Admin::factory()->create();
        $dokter = Dokter::factory()->create(['nama_lengkap' => 'drg. Uji']);
        $pasien = $this->pasien(['nama_pasien' => 'Budi Uji']);
        $tindakan = $this->tindakan('Scaling', 300000);

        $this->actingAs($admin, 'admin')->post(route('admin.jadwal.store'), [
            'id_pasien' => $pasien->id_pasien,
            'id_dokter' => $dokter->id_dokter,
            'tanggal_kunjungan' => now()->toDateString(),
            'jam_kunjungan' => '09:00',
        ])->assertSessionHasNoErrors();
        $jadwal = Penjadwalan::firstOrFail();
        $this->assertSame('menunggu', $jadwal->status_antrian);

        $payload = [
            'id_jadwal' => $jadwal->id_jadwal,
            'tanggal_periksa' => now()->toDateString(),
            'anamnesis' => 'Sakit gigi',
            'pemeriksaan_objektif' => 'Karies',
            'elemen_gigi' => ['16', '46'],
            'diagnosa' => 'Pulpitis',
            'tindakan' => [['id' => $tindakan->id_tindakan], ['id' => 'custom', 'nama' => 'Fluoride']],
        ];
        $this->actingAs($dokter, 'dokter')->post(route('dokter.rekam-medis.store', $pasien), $payload)->assertSessionHasNoErrors();
        $catatan = $pasien->fresh()->catatanKunjungan()->orderBy('id_catatan')->get();
        $this->assertCount(1, $catatan);
        $this->assertSame('dalam_perawatan', $jadwal->fresh()->status_antrian);

        $this->actingAs($admin, 'admin')->post(route('admin.rekam-medis.biaya', $catatan[0]), [
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'cash',
            'harga_custom' => [$catatan[0]->detailTindakan[1]->id_detail => 50000],
        ])->assertSessionHasNoErrors();
        $this->assertSame(350000, (int) Transaksi::firstOrFail()->total_harga);
        $this->assertSame('selesai', $jadwal->fresh()->status_antrian);

        $this->get(route('admin.pasien.show', $pasien))->assertOk()->assertSee('Budi Uji');
        $this->get(route('admin.kunjungan.index', ['pasien' => $pasien->id_pasien]))->assertOk()->assertSee('Budi Uji')->assertSee('Scaling');
        $this->get(route('admin.kunjungan.show', $catatan[0]))->assertOk()->assertSee('Pulpitis');
        $this->get(route('admin.keuangan.index'))->assertOk()->assertSee('Budi Uji')->assertSee('Scaling, Fluoride');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Data Keuangan');

        $detailPdf = $this->get(route('admin.kunjungan.export-detail', ['catatan' => $catatan[0], 'format' => 'pdf']))->assertOk();
        $this->assertStringStartsWith('%PDF-1.4', $detailPdf->getContent());
        $this->assertStringContainsString('Pulpitis', $detailPdf->getContent());

        $this->actingAs($dokter, 'dokter')->get(route('dokter.pasien.riwayat', $pasien))->assertOk()->assertSee('Budi Uji');
        $this->get(route('dokter.dashboard'))->assertOk();
        $this->get(route('dokter.rekam-medis.edit', $catatan[0]))->assertOk();
    }
}
