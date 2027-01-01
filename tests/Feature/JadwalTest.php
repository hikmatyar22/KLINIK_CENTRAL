<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Penjadwalan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatData;
use Tests\TestCase;

class JadwalTest extends TestCase
{
    use BuatData, RefreshDatabase;

    private Admin $admin;

    private Dokter $dokter;

    private Pasien $pasien;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::factory()->create();
        $this->dokter = Dokter::factory()->create();
        $this->pasien = $this->pasien(['nama_pasien' => 'Budi']);
    }

    private function payload(?Pasien $p = null, array $o = []): array
    {
        return $o + [
            'id_pasien' => ($p ?? $this->pasien)->id_pasien, 'id_dokter' => $this->dokter->id_dokter, 'prioritas' => 'normal',
            'tanggal_kunjungan' => now()->addDays(3)->toDateString(), 'jam_kunjungan' => '09:00', 'status_antrian' => 'menunggu', 'keluhan_awal' => 'Sakit gigi',
        ];
    }

    private function asAdmin(): static
    {
        return $this->actingAs($this->admin, 'admin');
    }

    public function test_jadwal_baru_di_tanggal_lampau_ditolak(): void
    {
        $this->asAdmin()->post(route('admin.jadwal.store'), $this->payload(null, ['tanggal_kunjungan' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('tanggal_kunjungan');
        $this->assertSame(0, Penjadwalan::count());
    }

    public function test_mode_jadwal_menggeser_ke_hari_ini_dan_riwayat_membuka_tanggal_lampau(): void
    {
        $lampau = now()->subDays(40)->toDateString();
        $this->asAdmin()->get(route('admin.jadwal.index', ['tanggal' => $lampau]))->assertViewHas('tanggal', today()->toDateString());
        $this->asAdmin()->get(route('admin.jadwal.index', ['mode' => 'riwayat', 'tanggal' => $lampau]))->assertViewHas('tanggal', $lampau);
        $this->get(route('admin.jadwal.index'))->assertSee('aria-label="Pilih tahun"', false)->assertSee('aria-label="Pilih bulan"', false);
    }

    public function test_admin_membuat_jadwal(): void
    {
        $this->asAdmin()->post(route('admin.jadwal.store'), $this->payload(null, ['prioritas' => 'darurat', 'jenis_tindakan' => 'Scaling']))
            ->assertRedirect()->assertSessionHas('success', 'Jadwal kunjungan berhasil dibuat');

        $j = Penjadwalan::first();
        $this->assertSame('JAD-0001', $j->kode_jadwal);
        $this->assertSame($this->admin->id_admin, $j->id_admin);
        $this->assertSame($this->dokter->id_dokter, $j->id_dokter);
        $this->assertSame('darurat', $j->prioritas);
        $this->assertSame('Scaling', $j->jenis_tindakan);
    }

    public function test_dokter_dan_prioritas_wajib(): void
    {
        $this->asAdmin()->post(route('admin.jadwal.store'), $this->payload(null, ['id_dokter' => '', 'prioritas' => 'x']))
            ->assertSessionHasErrors(['id_dokter', 'prioritas']);
        $this->assertSame(0, Penjadwalan::count());
    }

    public function test_bentrok_per_dokter(): void
    {
        $this->asAdmin()->post(route('admin.jadwal.store'), $this->payload());
        $lain = $this->pasien();

        $this->post(route('admin.jadwal.store'), $this->payload($lain))->assertSessionHasErrors('jam_kunjungan');
        $d2 = Dokter::factory()->create();
        $this->post(route('admin.jadwal.store'), $this->payload($lain, ['id_dokter' => $d2->id_dokter]))->assertSessionHasNoErrors();
        $p3 = $this->pasien();
        $this->post(route('admin.jadwal.store'), $this->payload($p3, ['jam_kunjungan' => '10:00']))->assertSessionHasNoErrors();
        $this->assertSame(3, Penjadwalan::count());
    }

    public function test_hanya_satu_jadwal_aktif_per_pasien_tapi_riwayat_selesai_boleh(): void
    {
        $this->jadwal($this->pasien, $this->dokter, $this->admin);

        $this->asAdmin()->post(route('admin.jadwal.store'), $this->payload())
            ->assertSessionHasErrors(['id_pasien' => 'Pasien sudah memiliki jadwal aktif']);
        $this->assertSame(1, Penjadwalan::count());

        Penjadwalan::query()->update(['status_antrian' => 'selesai']);
        $this->post(route('admin.jadwal.store'), $this->payload())->assertSessionHasNoErrors();
        $this->assertSame(2, $this->pasien->penjadwalan()->count());
        $this->assertSame(1, Penjadwalan::where('status_antrian', 'selesai')->count());
    }

    public function test_admin_mengubah_dan_menghapus_jadwal(): void
    {
        $j = $this->jadwal($this->pasien, $this->dokter, $this->admin, ['tanggal_kunjungan' => now()->addDays(3)->toDateString()]);

        $this->asAdmin()->put(route('admin.jadwal.update', $j->id_jadwal), $this->payload(null, ['jam_kunjungan' => '11:30', 'status_antrian' => 'selesai']))
            ->assertSessionHas('success', 'Jadwal berhasil diubah');
        $this->assertSame('11:30', substr($j->fresh()->jam_kunjungan, 0, 5));
        $this->assertSame('selesai', $j->fresh()->status_antrian);

        $this->delete(route('admin.jadwal.destroy', $j->id_jadwal))->assertSessionHas('success', 'Jadwal berhasil dihapus');
        $this->assertSame(0, Penjadwalan::count());
    }

    public function test_update_tidak_bentrok_dengan_dirinya_sendiri_tapi_dengan_jadwal_lain(): void
    {
        $j = $this->jadwal($this->pasien, $this->dokter, $this->admin, ['tanggal_kunjungan' => now()->addDays(3)->toDateString(), 'jam_kunjungan' => '09:00:00']);
        $lain = $this->pasien();
        $this->jadwal($lain, $this->dokter, $this->admin, ['tanggal_kunjungan' => now()->addDays(3)->toDateString(), 'jam_kunjungan' => '11:00:00']);

        $this->asAdmin()->put(route('admin.jadwal.update', $j->id_jadwal), $this->payload(null, ['keluhan_awal' => 'Baru']))->assertSessionHasNoErrors();
        $this->put(route('admin.jadwal.update', $j->id_jadwal), $this->payload(null, ['jam_kunjungan' => '11:00']))->assertSessionHasErrors('jam_kunjungan');
    }

    public function test_ubah_ke_pasien_yang_sudah_punya_jadwal_aktif_ditolak(): void
    {
        $lain = $this->pasien();
        $j = $this->jadwal($this->pasien, $this->dokter, $this->admin);
        $this->jadwal($lain, $this->dokter, $this->admin, ['jam_kunjungan' => '11:00:00']);

        $this->asAdmin()->put(route('admin.jadwal.update', $j->id_jadwal), $this->payload($lain))->assertSessionHasErrors('id_pasien');
    }

    public function test_filter_status(): void
    {
        $this->jadwal($this->pasien, $this->dokter, $this->admin, ['jam_kunjungan' => '08:00:00']);
        $this->jadwal($this->pasien(['nama_pasien' => 'Siti Selesai']), $this->dokter, $this->admin, ['jam_kunjungan' => '09:00:00', 'status_antrian' => 'selesai']);

        $this->asAdmin()->get(route('admin.jadwal.index', ['status' => 'selesai']))
            ->assertOk()->assertSee('<td>Siti Selesai</td>', false)->assertDontSee('<td>Budi</td>', false);
    }

    public function test_akses_per_guard(): void
    {
        $this->get(route('admin.jadwal.index'))->assertRedirect(route('login'));
        $this->actingAs($this->dokter, 'dokter')->get(route('admin.jadwal.index'))->assertRedirect(route('login'));
    }

    public function test_admin_ditolak_di_halaman_dokter(): void
    {
        $this->asAdmin()->get(route('dokter.jadwal.index'))->assertRedirect(route('login'));
    }

    public function test_dokter_hanya_melihat_jadwalnya_sendiri(): void
    {
        $lain = Dokter::factory()->create();
        $this->jadwal($this->pasien, $this->dokter, $this->admin);
        $this->jadwal($this->pasien(['nama_pasien' => 'Pasien Dokter Lain']), $lain, $this->admin, ['jam_kunjungan' => '11:00:00']);

        foreach ([route('dokter.jadwal.index'), route('dokter.dashboard')] as $url) {
            $this->actingAs($this->dokter, 'dokter')->get($url)->assertOk()->assertSee('Budi')->assertDontSee('Pasien Dokter Lain');
        }
    }
}
