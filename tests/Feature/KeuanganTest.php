<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\BuatData;
use Tests\TestCase;

class KeuanganTest extends TestCase
{
    use BuatData, RefreshDatabase;

    private function trx(string $nama, array $o = []): Transaksi
    {
        $c = $this->catatan($this->pasien(['nama_pasien' => $nama]), Dokter::factory()->create());

        return Transaksi::create($o + ['id_catatan' => $c->id_catatan, 'id_admin' => Admin::first()->id_admin, 'total_harga' => 100000]);
    }

    public function test_readonly_filters_and_label(): void
    {
        $a = Admin::factory()->create();
        $this->trx('Andi Baru');
        $this->trx('Sari Lunas', ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'cash', 'tanggal_pembayaran' => today()]);
        $this->trx('Tono Lama', ['status_pembayaran' => 'lunas', 'metode_pembayaran' => 'transfer', 'tanggal_pembayaran' => '2020-01-15']);

        $this->assertFalse(Route::has('admin.keuangan.update'));
        $r = fn (array $q = []) => $this->actingAs($a, 'admin')->get(route('admin.keuangan.index', $q));

        $r()->assertOk()->assertSee('Data Keuangan')->assertSee('Andi Baru')->assertSee('Sari Lunas')->assertSee('Tono Lama');
        $r(['periode' => 'hari_ini'])->assertSee('Andi Baru')->assertSee('Sari Lunas')->assertDontSee('Tono Lama');
        $r(['periode' => 'semua', 'status' => 'lunas'])->assertSee('Sari Lunas')->assertDontSee('Andi Baru');
        $r(['periode' => 'semua', 'metode' => 'transfer'])->assertSee('Tono Lama')->assertDontSee('Sari Lunas');
        $r(['periode' => 'semua', 'q' => 'TX-0001'])->assertSee('Andi Baru')->assertDontSee('Sari Lunas');
        $r(['periode' => 'semua', 'q' => 'Sari'])->assertSee('Sari Lunas')->assertDontSee('Andi Baru');
        $r(['periode' => 'semua', 'dari' => '2020-01-01', 'sampai' => '2020-01-31'])->assertSee('Tono Lama')->assertDontSee('Andi Baru');
        $r(['periode' => 'hari_ini', 'dari' => '2020-01-01', 'sampai' => '2020-01-31'])->assertSee('Andi Baru')->assertDontSee('Tono Lama');
        $r(['periode' => 'bulan_ini', 'dari' => '2020-01-01', 'sampai' => '2020-01-31'])->assertDontSee('Tono Lama')->assertSee('Andi Baru');
    }
}
