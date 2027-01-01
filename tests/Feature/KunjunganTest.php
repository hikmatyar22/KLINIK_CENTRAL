<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CatatanKunjungan;
use App\Models\DetailTindakan;
use App\Models\Dokter;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\BuatData;
use Tests\TestCase;

class KunjunganTest extends TestCase
{
    use BuatData, RefreshDatabase;

    private function trx(CatatanKunjungan $c, string $status): Transaksi
    {
        return Transaksi::create(['id_catatan' => $c->id_catatan, 'id_admin' => Admin::first()->id_admin, 'total_harga' => 1000,
            'status_pembayaran' => $status, 'metode_pembayaran' => $status === 'lunas' ? 'cash' : null]);
    }

    private function tanpaSidebar(string $html): string
    {
        return preg_replace('/<aside.*?<\/aside>/s', '', $html);
    }

    public function test_admin_index_filters_and_billing_form(): void
    {
        $a = Admin::factory()->create();
        $d = Dokter::factory()->create();
        $andi = $this->pasien(['nama_pasien' => 'Andi Baru']);
        $sari = $this->pasien(['nama_pasien' => 'Sari Bayar']);
        $tono = $this->pasien(['nama_pasien' => 'Tono Lunas']);
        $this->catatan($andi, $d);
        $this->trx($this->catatan($sari, $d), 'belum_bayar');
        $c = $this->catatan($tono, $d);
        $this->trx($c, 'lunas');

        $r = fn (array $q = []) => $this->actingAs($a, 'admin')->get(route('admin.kunjungan.index', $q));
        $r()->assertOk()->assertSee('Riwayat Kunjungan')->assertSee('Andi Baru')->assertSee('Sari Bayar')->assertSee('Tono Lunas');
        $r(['q' => 'Sari'])->assertSee('Sari Bayar')->assertDontSee('Andi Baru');
        $r(['status' => 'belum_ditagih'])->assertSee('Andi Baru')->assertDontSee('Sari Bayar')->assertDontSee('Tono Lunas');
        $r(['status' => 'belum_bayar'])->assertSee('Sari Bayar')->assertDontSee('Andi Baru');
        $r(['status' => 'lunas'])->assertSee('Tono Lunas')->assertDontSee('Sari Bayar');
        $r(['pasien' => $tono->id_pasien])->assertSee('Tono Lunas')->assertDontSee('Andi Baru');

        $this->assertFalse(Route::has('admin.pasien.riwayat'));
        $this->get(route('admin.kunjungan.edit', $c))->assertOk()->assertSee(route('admin.rekam-medis.biaya', $c), false);
    }

    public function test_show_pages_are_readonly(): void
    {
        $d = Dokter::factory()->create(['nama_lengkap' => 'drg. Baca']);
        $c = $this->catatan($this->pasien(), $d, $this->tindakan('Tambal', 150000));

        $html = $this->actingAs(Admin::factory()->create(), 'admin')->get(route('admin.kunjungan.show', $c))
            ->assertOk()->assertSee('Pulpitis')->assertSee('drg. Baca')->assertSee('Tambal')->getContent();
        $this->assertStringNotContainsString('<form', $this->tanpaSidebar($html));

        $html = $this->actingAs($d, 'dokter')->get(route('dokter.kunjungan.show', $c))->assertOk()->assertSee('Pulpitis')->getContent();
        $this->assertStringNotContainsString('<form', $this->tanpaSidebar($html));
    }

    public function test_dokter_index_filters_and_picker(): void
    {
        $d = Dokter::factory()->create();
        $lain = Dokter::factory()->create();
        $this->catatan($this->pasien(['nama_pasien' => 'Milik Saya']), $d);
        $this->catatan($this->pasien(['nama_pasien' => 'Milik Lain']), $lain);

        $r = fn (array $q = []) => $this->actingAs($d, 'dokter')->get(route('dokter.kunjungan.index', $q));
        $r()->assertOk()->assertSee('Input Rekam Medis')->assertSee('<div class="font-semibold">Milik Saya</div>', false)->assertSee('<div class="font-semibold">Milik Lain</div>', false);
        $r(['saya' => 1])->assertSee('<div class="font-semibold">Milik Saya</div>', false)->assertDontSee('<div class="font-semibold">Milik Lain</div>', false);
        $r(['q' => 'Lain'])->assertSee('<div class="font-semibold">Milik Lain</div>', false)->assertDontSee('<div class="font-semibold">Milik Saya</div>', false);
    }

    public function test_dokter_create_redirects_or_validates(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();

        $this->actingAs($d, 'dokter')->get(route('dokter.kunjungan.create', ['pasien' => $p->id_pasien]))
            ->assertRedirect(route('dokter.rekam-medis.create', $p->id_pasien));
        $this->get(route('dokter.kunjungan.create'))->assertSessionHasErrors('pasien');
        $this->get(route('dokter.kunjungan.create', ['pasien' => 9999]))->assertSessionHasErrors('pasien');
    }

    public function test_dokter_destroy_rules(): void
    {
        $d = Dokter::factory()->create();
        Admin::factory()->create();
        $bebas = $this->catatan($this->pasien(), $d, $this->tindakan('Tambal'));
        $belum = $this->catatan($this->pasien(), $d);
        $lunas = $this->catatan($this->pasien(), $d);
        $this->trx($belum, 'belum_bayar');
        $this->trx($lunas, 'lunas');

        $this->actingAs($d, 'dokter')->delete(route('dokter.kunjungan.destroy', $lunas))->assertSessionHas('error');
        $this->assertNotNull($lunas->fresh());

        $this->delete(route('dokter.kunjungan.destroy', $bebas))->assertRedirect(route('dokter.kunjungan.index'))->assertSessionHas('success');
        $this->assertNull($bebas->fresh());
        $this->assertSame(0, DetailTindakan::where('id_catatan', $bebas->id_catatan)->count());

        $this->delete(route('dokter.kunjungan.destroy', $belum))->assertSessionHas('success');
        $this->assertNull($belum->fresh());
        $this->assertSame(1, Transaksi::count());
    }

    public function test_dokter_pasien_riwayat_is_view_only(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $c = $this->catatan($p, $d);

        $this->actingAs($d, 'dokter')->get(route('dokter.pasien.riwayat', $p))->assertOk()->assertSee('Pulpitis')
            ->assertSee(route('dokter.kunjungan.show', $c), false)
            ->assertDontSee('Input Rekam Medis')
            ->assertDontSee(route('dokter.rekam-medis.edit', $c), false)
            ->assertDontSee(route('dokter.rekam-medis.create', $p), false);
    }

    public function test_admin_cannot_use_dokter_kunjungan_routes(): void
    {
        $c = $this->catatan($this->pasien(), Dokter::factory()->create());

        $this->actingAs(Admin::factory()->create(), 'admin');
        $this->get(route('dokter.kunjungan.index'))->assertRedirect();
        $this->get(route('dokter.kunjungan.show', $c))->assertRedirect();
        $this->delete(route('dokter.kunjungan.destroy', $c))->assertRedirect();
        $this->assertNotNull($c->fresh());
    }

    public function test_dokter_cannot_use_admin_kunjungan_routes(): void
    {
        $d = Dokter::factory()->create();
        $c = $this->catatan($this->pasien(), $d);

        $this->actingAs($d, 'dokter');
        $this->get(route('admin.kunjungan.index'))->assertRedirect();
        $this->get(route('admin.kunjungan.show', $c))->assertRedirect();
        $this->get(route('admin.kunjungan.edit', $c))->assertRedirect();
    }
}
