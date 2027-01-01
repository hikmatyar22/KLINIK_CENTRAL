<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CatatanKunjungan;
use App\Models\DetailTindakan;
use App\Models\Dokter;
use App\Models\RekamMedis;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatData;
use Tests\TestCase;

class RekamMedisTest extends TestCase
{
    use BuatData, RefreshDatabase;

    private function payload(array $o = []): array
    {
        return $o + [
            'anamnesis' => 'Sakit gigi',
            'pemeriksaan_objektif' => 'Karies',
            'diagnosa' => 'Pulpitis',
            'tanggal_periksa' => today()->toDateString(),
            'elemen_gigi' => ['16', '46'],
            'tindakan' => [['id' => 'custom', 'nama' => 'Bleaching']],
        ];
    }

    public function test_dokter_opens_list_and_riwayat(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $this->catatan($p, $d);

        $this->actingAs($d, 'dokter')->get(route('dokter.pasien.index', ['q' => 'Budi']))->assertOk()->assertSee('Budi');
        $this->get(route('dokter.pasien.riwayat', $p))->assertOk()->assertSee($p->nama_pasien);
        $this->get(route('dokter.kunjungan.index', ['pasien' => $p->id_pasien]))->assertOk()->assertSee('Pulpitis');
    }

    public function test_store_tarif_creates_catatan_and_data_medik_and_updates_jadwal(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $t = $this->tindakan();
        $j = $this->jadwal($p, $d, Admin::factory()->create());

        $this->actingAs($d, 'dokter')->get(route('dokter.rekam-medis.create', $p))->assertOk();
        $this->post(route('dokter.rekam-medis.store', $p), $this->payload([
            'tindakan' => [['id' => $t->id_tindakan]],
            'tekanan_darah' => '120/80',
            'diabetes' => 1,
            'alergi' => 'Penisilin',
        ]))->assertRedirect(route('dokter.kunjungan.index', ['pasien' => $p->id_pasien]))
            ->assertSessionHas('success', 'Rekam medis berhasil disimpan');

        $rm = $p->fresh()->rekamMedis;
        $this->assertSame('120/80', $rm->tekanan_darah);
        $this->assertTrue($rm->diabetes);
        $this->assertFalse($rm->hepatitis);
        $c = $rm->catatanKunjungan()->firstOrFail();
        $this->assertSame($d->id_dokter, $c->id_dokter);
        $this->assertSame(['16', '46'], $c->elemen_gigi);
        $this->assertSame('Tambal', $c->tindakan_gigi);
        $this->assertSame(150000, $c->totalHarga());
        $this->assertSame($j->id_jadwal, $c->id_jadwal);
        $this->assertSame('dalam_perawatan', $j->fresh()->status_antrian);
    }

    public function test_jadwal_selesai_hanya_setelah_pembayaran_lunas(): void
    {
        $d = Dokter::factory()->create();
        $admin = Admin::factory()->create();
        $p = $this->pasien();
        $j = $this->jadwal($p, $d, $admin);

        $this->actingAs($d, 'dokter')->post(route('dokter.rekam-medis.store', $p), $this->payload(['id_jadwal' => $j->id_jadwal]))->assertSessionHasNoErrors();
        $c = CatatanKunjungan::firstOrFail();
        $this->assertSame('dalam_perawatan', $j->fresh()->status_antrian);

        $url = route('admin.rekam-medis.biaya', $c);
        $harga = ['harga_custom' => [$c->detailTindakan->first()->id_detail => 100000]];
        $this->actingAs($admin, 'admin')->post($url, $harga + ['status_pembayaran' => 'belum_bayar'])->assertSessionHasNoErrors();
        $this->assertSame('dalam_perawatan', $j->fresh()->status_antrian);

        $this->post($url, $harga + ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'cash'])->assertSessionHasNoErrors();
        $this->assertSame('selesai', $j->fresh()->status_antrian);
    }

    public function test_data_medik_pasien_terisi_otomatis_saat_kontrol_berikutnya(): void
    {
        $d = Dokter::factory()->create();
        $admin = Admin::factory()->create();
        $p = $this->pasien();
        $j1 = $this->jadwal($p, $d, $admin, ['jam_kunjungan' => '09:00:00']);

        $this->actingAs($d, 'dokter')->post(route('dokter.rekam-medis.store', $p), $this->payload([
            'id_jadwal' => $j1->id_jadwal,
            'tekanan_darah' => '130/90',
            'alergi' => 'Penisilin',
            'hepatitis' => 1,
        ]))->assertSessionHasNoErrors();

        $j1->update(['status_antrian' => 'selesai']);
        $j2 = $this->jadwal($p, $d, $admin, ['jam_kunjungan' => '11:00:00']);

        $this->get(route('dokter.rekam-medis.create', [$p, 'jadwal' => $j2->id_jadwal]))
            ->assertOk()
            ->assertSee('value="Penisilin"', false)
            ->assertDontSee('Sakit gigi')
            ->assertDontSee('Pulpitis');
        $this->assertTrue($p->fresh()->rekamMedis->hepatitis);
    }

    public function test_store_requires_active_today_jadwal_and_allows_multiple_visits_with_separate_jadwal(): void
    {
        $d = Dokter::factory()->create();
        $admin = Admin::factory()->create();
        $p = $this->pasien();

        $this->actingAs($d, 'dokter')->post(route('dokter.rekam-medis.store', $p), $this->payload())
            ->assertRedirect(route('dokter.jadwal.index'))
            ->assertSessionHas('error');
        $this->assertSame(0, CatatanKunjungan::count());

        $j1 = $this->jadwal($p, $d, $admin, ['jam_kunjungan' => '09:00:00']);
        $this->post(route('dokter.rekam-medis.store', $p), $this->payload(['id_jadwal' => $j1->id_jadwal]))->assertSessionHasNoErrors();

        $j1->update(['status_antrian' => 'selesai']);
        $j2 = $this->jadwal($p, $d, $admin, ['jam_kunjungan' => '11:00:00']);
        $this->post(route('dokter.rekam-medis.store', $p), $this->payload([
            'id_jadwal' => $j2->id_jadwal,
            'diagnosa' => 'Gangren',
            'alergi' => 'Debu',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(1, RekamMedis::count());
        $this->assertSame(2, CatatanKunjungan::count());
        $c = CatatanKunjungan::first();
        $this->assertTrue($c->detailTindakan->first()->isCustom());
        $this->assertNull($c->detailTindakan->first()->harga);
        $this->assertSame('Bleaching', $c->tindakan_gigi);
        $this->assertSame($j1->id_jadwal, $c->id_jadwal);
        $this->assertSame('Debu', RekamMedis::first()->alergi);
    }

    public function test_store_multiple_tindakan_with_duplicate_and_custom(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $t = $this->tindakan('Tambal', 150000);
        $t2 = $this->tindakan('Scaling', 300000);
        $j = $this->jadwal($p, $d, Admin::factory()->create());

        $this->actingAs($d, 'dokter')->post(route('dokter.rekam-medis.store', $p), $this->payload([
            'id_jadwal' => $j->id_jadwal,
            'tindakan' => [['id' => $t->id_tindakan], ['id' => $t->id_tindakan], ['id' => $t2->id_tindakan], ['id' => 'custom', 'nama' => 'Bleaching']],
        ]))->assertSessionHasNoErrors();

        $c = CatatanKunjungan::firstOrFail();
        $this->assertSame(4, DetailTindakan::count());
        $this->assertSame('Tambal, Tambal, Scaling, Bleaching', $c->tindakan_gigi);
        $this->assertSame(600000, $c->totalHarga());
        $t->update(['harga' => 1]);
        $this->assertSame(600000, $c->totalHarga());
    }

    public function test_explicit_id_jadwal_is_linked(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $a = Admin::factory()->create();
        $lama = $this->jadwal($p, $d, $a, ['status_antrian' => 'selesai']);
        $baru = $this->jadwal($p, $d, $a, ['jam_kunjungan' => '11:00:00']);

        $this->actingAs($d, 'dokter')->post(route('dokter.rekam-medis.store', $p), $this->payload(['id_jadwal' => $baru->id_jadwal]));
        $this->assertSame($baru->id_jadwal, CatatanKunjungan::firstOrFail()->id_jadwal);
        $this->assertSame('dalam_perawatan', $baru->fresh()->status_antrian);
        $this->assertNull($lama->fresh()->catatan);
    }

    public function test_validation(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $this->jadwal($p, $d, Admin::factory()->create());
        $url = route('dokter.rekam-medis.store', $p);

        $this->actingAs($d, 'dokter')->post($url, $this->payload(['elemen_gigi' => []]))->assertSessionHasErrors('elemen_gigi');
        $this->post($url, $this->payload(['elemen_gigi' => ['99']]))->assertSessionHasErrors('elemen_gigi.0');
        $this->post($url, $this->payload(['tindakan' => [['id' => 'custom', 'nama' => '']]]))->assertSessionHasErrors('tindakan.0.nama');
        $this->post($url, $this->payload(['tindakan' => [['id' => 999]]]))->assertSessionHasErrors('tindakan.0.id');
        $this->post($url, $this->payload(['tindakan' => []]))->assertSessionHasErrors('tindakan');
        $this->assertSame(0, CatatanKunjungan::count());
    }

    public function test_update_only_by_owner_preserves_custom_harga_and_locks_tindakan_when_lunas(): void
    {
        $a = Admin::factory()->create();
        $d = Dokter::factory()->create();
        $d2 = Dokter::factory()->create();
        $p = $this->pasien();
        $t1 = $this->tindakan('Tambal', 150000);
        $t2 = $this->tindakan('Scaling', 300000);
        $c = $this->catatan($p, $d, [$t1, null]);
        [$tambal, $custom] = $c->detailTindakan;
        $custom->update(['harga' => 75000]);
        $trx = Transaksi::create(['id_catatan' => $c->id_catatan, 'id_admin' => $a->id_admin, 'total_harga' => 225000]);

        $this->actingAs($d2, 'dokter')->get(route('dokter.rekam-medis.edit', $c))
            ->assertRedirect(route('dokter.kunjungan.show', $c))
            ->assertSessionHas('error');

        $this->actingAs($d, 'dokter')->get(route('dokter.rekam-medis.edit', $c))->assertOk()->assertSee('Custom X');
        $this->put(route('dokter.rekam-medis.update', $c), $this->payload([
            'diagnosa' => 'Gangren',
            'elemen_gigi' => ['11'],
            'diabetes' => 1,
            'tindakan' => [
                ['id' => $t2->id_tindakan, 'id_detail' => $tambal->id_detail],
                ['id' => 'custom', 'nama' => 'Custom Y', 'id_detail' => $custom->id_detail],
            ],
        ]))->assertRedirect(route('dokter.kunjungan.show', $c))
            ->assertSessionHas('success', 'Catatan rekam medis berhasil diperbarui');

        $c->refresh();
        $this->assertSame('Gangren', $c->diagnosa);
        $this->assertSame(['11'], $c->elemen_gigi);
        $this->assertTrue($c->rekamMedis->diabetes);
        $this->assertSame('Custom Y, Scaling', $c->tindakan_gigi);
        $this->assertSame($custom->id_detail, $c->detailTindakan[0]->id_detail);
        $this->assertSame(75000, (int) $c->detailTindakan[0]->harga);
        $this->assertNull(DetailTindakan::find($tambal->id_detail));
        $this->assertSame(375000, (int) $trx->fresh()->total_harga);

        $trx->update(['status_pembayaran' => 'lunas']);
        $this->put(route('dokter.rekam-medis.update', $c), $this->payload([
            'tindakan' => [
                ['id' => 'custom', 'nama' => 'Custom Y', 'id_detail' => $custom->id_detail, 'deskripsi' => 'Catatan baru'],
            ],
        ]));
        $this->assertSame(2, $c->detailTindakan()->count());
        $this->assertSame('Catatan baru', $custom->fresh()->deskripsi);
        $this->assertSame(375000, (int) $trx->fresh()->total_harga);
    }

    public function test_admin_biaya_sums_all_tindakan_and_requires_metode_when_lunas(): void
    {
        $a = Admin::factory()->create();
        $p = $this->pasien();
        $c = $this->catatan($p, Dokter::factory()->create(), [$this->tindakan('Tambal', 150000), $this->tindakan('Scaling', 300000)]);
        $url = route('admin.rekam-medis.biaya', $c);

        $this->actingAs($a, 'admin')->get(route('admin.kunjungan.edit', $c))->assertOk();
        $this->post($url, ['status_pembayaran' => 'belum_bayar', 'total_harga' => 1])
            ->assertRedirect(route('admin.kunjungan.show', $c))
            ->assertSessionHas('success');
        $this->assertSame(450000, (int) Transaksi::first()->total_harga);

        $this->post($url, ['status_pembayaran' => 'lunas'])->assertSessionHasErrors('metode_pembayaran');
        $this->post($url, ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'transfer'])
            ->assertRedirect(route('admin.kunjungan.show', $c))
            ->assertSessionHas('success');
        $trx = Transaksi::first();
        $this->assertSame('lunas', $trx->status_pembayaran);
        $this->assertSame('transfer', $trx->metode_pembayaran);
        $this->assertSame(today()->toDateString(), $trx->tanggal_pembayaran->toDateString());
        $this->assertSame(1, Transaksi::count());
    }

    public function test_admin_biaya_custom_harga_required_and_added_to_total(): void
    {
        $a = Admin::factory()->create();
        $c = $this->catatan($this->pasien(), Dokter::factory()->create(), [$this->tindakan('Tambal', 150000), null]);
        $custom = $c->detailTindakan->last();
        $url = route('admin.rekam-medis.biaya', $c);

        $this->actingAs($a, 'admin')->post($url, ['status_pembayaran' => 'belum_bayar'])->assertSessionHasErrors("harga_custom.{$custom->id_detail}");
        $this->post($url, ['status_pembayaran' => 'belum_bayar', 'harga_custom' => [$custom->id_detail => -1]])->assertSessionHasErrors("harga_custom.{$custom->id_detail}");
        $this->assertSame(0, Transaksi::count());
        $this->post($url, ['status_pembayaran' => 'belum_bayar', 'harga_custom' => [$custom->id_detail => 200000]])->assertSessionHasNoErrors();
        $this->assertSame(350000, (int) Transaksi::first()->total_harga);
        $this->assertSame(200000, (int) $custom->fresh()->harga);
    }

    public function test_tarif_change_does_not_alter_existing_total(): void
    {
        $a = Admin::factory()->create();
        $t = $this->tindakan('Tambal', 150000);
        $c = $this->catatan($this->pasien(), Dokter::factory()->create(), $t);
        $url = route('admin.rekam-medis.biaya', $c);

        $this->actingAs($a, 'admin')->post($url, ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'cash']);
        $t->update(['harga' => 999000]);
        $this->post($url, ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'cash']);
        $this->assertSame(150000, (int) Transaksi::first()->total_harga);
    }

    public function test_admin_cannot_use_dokter_routes(): void
    {
        $c = $this->catatan($this->pasien(), Dokter::factory()->create());

        $this->actingAs(Admin::factory()->create(), 'admin')->get(route('dokter.pasien.index'))->assertRedirect();
        $this->get(route('dokter.rekam-medis.edit', $c))->assertRedirect();
    }

    public function test_admin_tidak_bisa_mengubah_harga_pasti_tapi_bisa_mengisi_harga_rentang(): void
    {
        $d = Dokter::factory()->create();
        $pasti = $this->tindakan('Scaling Skor 3', 250000);
        $rentang = $this->tindakan('Pemeriksaan Gigi', null);
        $c = $this->catatan($this->pasien(), $d, [$pasti, $rentang]);
        [$dPasti, $dRentang] = [$c->detailTindakan[0], $c->detailTindakan[1]];

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('admin.kunjungan.edit', $c))->assertOk()->assertSee('disabled', false);

        $this->post(route('admin.rekam-medis.biaya', $c), [
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'cash',
            'harga_tindakan' => [$dPasti->id_detail => 1, $dRentang->id_detail => 40000],
        ])->assertSessionHasNoErrors();
        $this->assertSame(250000, (int) $dPasti->fresh()->harga);
        $this->assertSame(40000, (int) $dRentang->fresh()->harga);
        $this->assertSame(290000, Transaksi::firstOrFail()->total_harga);

        $this->post(route('admin.rekam-medis.biaya', $c), ['status_pembayaran' => 'belum_bayar'])->assertSessionHasErrors();
    }

    public function test_odontogram_menyimpan_sisi_per_gigi_dan_menampilkannya(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $j = $this->jadwal($p, $d, Admin::factory()->create());

        $this->actingAs($d, 'dokter')->post(route('dokter.rekam-medis.store', $p), $this->payload([
            'id_jadwal' => $j->id_jadwal,
            'elemen_gigi' => null,
            'permukaan_gigi' => ['46' => ['atas', 'tengah'], '11' => ['kiri']],
        ]))->assertSessionHasNoErrors();

        $c = CatatanKunjungan::firstOrFail();
        $this->assertSame(['11', '46'], $c->elemen_gigi);
        $this->assertSame(['atas', 'tengah'], $c->permukaan_gigi['46']);
        $this->assertSame(['kiri'], $c->permukaan_gigi[11]);

        $this->get(route('dokter.kunjungan.show', $c))->assertOk()->assertSee('46 (atas, tengah)')->assertSee('11 (kiri)');
        $this->get(route('dokter.rekam-medis.edit', $c))->assertOk()->assertSee('&quot;46&quot;', false);
    }

    public function test_sisi_gigi_tidak_valid_ditolak(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $this->jadwal($p, $d, Admin::factory()->create());
        $url = route('dokter.rekam-medis.store', $p);

        $this->actingAs($d, 'dokter')->post($url, $this->payload(['elemen_gigi' => null, 'permukaan_gigi' => ['11' => ['tengah']]]))->assertSessionHasErrors('permukaan_gigi');
        $this->post($url, $this->payload(['elemen_gigi' => null, 'permukaan_gigi' => ['99' => ['atas']]]))->assertSessionHasErrors('permukaan_gigi');
        $this->post($url, $this->payload(['elemen_gigi' => null, 'permukaan_gigi' => ['16' => []]]))->assertSessionHasErrors('permukaan_gigi');
        $this->post($url, $this->payload(['elemen_gigi' => null]))->assertSessionHasErrors('elemen_gigi');
        $this->assertSame(0, CatatanKunjungan::count());
    }

    public function test_catatan_lama_tanpa_data_sisi_dianggap_seluruh_gigi(): void
    {
        $c = $this->catatan($this->pasien(), Dokter::factory()->create());

        $this->assertSame(['atas', 'bawah', 'kiri', 'kanan', 'tengah'], $c->permukaan_terpilih['16']);
    }

    public function test_dokter_cannot_use_admin_routes(): void
    {
        $d = Dokter::factory()->create();
        $c = $this->catatan($this->pasien(), $d);

        $this->actingAs($d, 'dokter')->get(route('admin.keuangan.index'))->assertRedirect();
        $this->post(route('admin.rekam-medis.biaya', $c), ['status_pembayaran' => 'belum_bayar'])->assertRedirect();
        $this->assertSame(0, Transaksi::count());
    }
}
