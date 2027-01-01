<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CatatanKunjungan;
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
        return Transaksi::create([
            'id_catatan' => $c->id_catatan,
            'id_admin' => Admin::first()->id_admin,
            'total_harga' => 1000,
            'status_pembayaran' => $status,
            'metode_pembayaran' => $status === 'lunas' ? 'cash' : null,
        ]);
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
        $r(['status' => 'belum_bayar'])->assertSee('Andi Baru')->assertSee('Sari Bayar')->assertDontSee('Tono Lunas');
        $r(['status' => 'lunas'])->assertSee('Tono Lunas')->assertDontSee('Sari Bayar');
        $r(['pasien' => $tono->id_pasien])->assertSee('Tono Lunas')->assertDontSee('Andi Baru');

        $this->assertFalse(Route::has('admin.pasien.riwayat'));
        $this->get(route('admin.kunjungan.edit', $c))->assertOk()->assertSee(route('admin.rekam-medis.biaya', $c), false);
    }

    public function test_show_pages_render_properly(): void
    {
        $d = Dokter::factory()->create(['nama_lengkap' => 'drg. Baca']);
        $c = $this->catatan($this->pasien(), $d, $this->tindakan('Tambal', 150000));

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('admin.kunjungan.show', $c))
            ->assertOk()
            ->assertSee('Pulpitis')
            ->assertSee('drg. Baca')
            ->assertSee('Tambal');

        $html = $this->actingAs($d, 'dokter')
            ->get(route('dokter.kunjungan.show', $c))
            ->assertOk()
            ->assertSee('Pulpitis')
            ->assertSee(route('dokter.rekam-medis.edit', $c), false)
            ->getContent();
        $this->assertStringNotContainsString('<form', $this->tanpaSidebar($html));
    }

    public function test_dokter_index_filters(): void
    {
        $d = Dokter::factory()->create();
        $lain = Dokter::factory()->create();
        $this->catatan($this->pasien(['nama_pasien' => 'Milik Saya']), $d);
        $this->catatan($this->pasien(['nama_pasien' => 'Milik Lain']), $lain);

        $r = fn (array $q = []) => $this->actingAs($d, 'dokter')->get(route('dokter.kunjungan.index', $q));
        $r()->assertOk()->assertSee('Milik Saya')->assertSee('Milik Lain');
        $r(['saya' => 1])->assertSee('Milik Saya')->assertDontSee('Milik Lain');
        $r(['q' => 'Lain'])->assertSee('Milik Lain')->assertDontSee('Milik Saya');
    }

    public function test_dokter_pasien_riwayat_is_view_only(): void
    {
        $d = Dokter::factory()->create();
        $p = $this->pasien();
        $c = $this->catatan($p, $d);

        $this->actingAs($d, 'dokter')->get(route('dokter.pasien.riwayat', $p))
            ->assertOk()
            ->assertSee($p->nama_pasien)
            ->assertDontSee(route('dokter.rekam-medis.edit', $c), false)
            ->assertDontSee(route('dokter.rekam-medis.create', $p), false);
    }

    public function test_admin_cannot_use_dokter_kunjungan_routes(): void
    {
        $c = $this->catatan($this->pasien(), Dokter::factory()->create());

        $this->actingAs(Admin::factory()->create(), 'admin');
        $this->get(route('dokter.kunjungan.index'))->assertRedirect();
        $this->get(route('dokter.kunjungan.show', $c))->assertRedirect();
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
