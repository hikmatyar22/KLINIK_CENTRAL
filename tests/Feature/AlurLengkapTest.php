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
            'id_pasien' => $pasien->id_pasien, 'id_dokter' => $dokter->id_dokter, 'prioritas' => 'normal',
            'tanggal_kunjungan' => now()->toDateString(), 'jam_kunjungan' => '09:00', 'status_antrian' => 'menunggu', 'keluhan_awal' => 'Ngilu',
        ])->assertSessionHasNoErrors();
        $this->assertSame('menunggu', Penjadwalan::firstOrFail()->status_antrian);

        $payload = [
            'tanggal_periksa' => now()->toDateString(), 'anamnesis' => 'Sakit gigi', 'pemeriksaan_objektif' => 'Karies',
            'elemen_gigi' => ['16', '46'], 'diagnosa' => 'Pulpitis', 'tindakan' => [['id' => $tindakan->id_tindakan], ['id' => 'custom', 'nama' => 'Fluoride']],
        ];
        $this->actingAs($dokter, 'dokter')->post(route('dokter.rekam-medis.store', $pasien), $payload)->assertSessionHasNoErrors();
        $this->post(route('dokter.rekam-medis.store', $pasien), $payload)->assertSessionHasNoErrors();
        $catatan = $pasien->fresh()->catatanKunjungan()->orderBy('id_catatan')->get();
        $this->assertCount(2, $catatan);
        $this->assertSame('selesai', Penjadwalan::firstOrFail()->status_antrian);

        $this->actingAs($admin, 'admin')->post(route('admin.rekam-medis.biaya', $catatan[0]), ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'cash', 'harga_custom' => [$catatan[0]->detailTindakan[1]->id_detail => 50000]])
            ->assertSessionHasNoErrors();
        $this->assertSame(350000, (int) Transaksi::firstOrFail()->total_harga);

        $this->get(route('admin.pasien.show', $pasien))->assertOk()->assertSee('Pulpitis')->assertSee('drg. Uji');
        $this->get(route('admin.kunjungan.index', ['pasien' => $pasien->id_pasien]))->assertOk()->assertSee('Budi Uji')->assertSee('Scaling, Fluoride');
        $this->get(route('admin.kunjungan.show', $catatan[0]))->assertOk()->assertSee('Pulpitis');
        $this->get(route('admin.keuangan.index'))->assertOk()->assertSee('Budi Uji')->assertSee('Scaling, Fluoride');
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Data Keuangan');
        $csv = $this->get(route('admin.pasien.export'))->assertOk()->streamedContent();
        $this->assertStringContainsString('Pulpitis', $csv);
        $this->assertStringContainsString('16 46', $csv);
        $this->assertStringContainsString('Scaling, Fluoride', $csv);

        $this->actingAs($dokter, 'dokter')->get(route('dokter.pasien.riwayat', $pasien))->assertOk()->assertSee('Pulpitis');
        $this->get(route('dokter.dashboard'))->assertOk();
        $this->get(route('dokter.rekam-medis.edit', $catatan[0]))->assertOk();
    }
}
