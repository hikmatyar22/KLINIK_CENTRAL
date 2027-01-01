<?php

namespace Tests\Feature;

use App\Models\Tindakan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TarifTindakanTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_harga_pasti_dan_mengosongkan_harga_rentang(): void
    {
        $this->seed();

        $this->assertSame(100000, (int) Tindakan::where('nama_tindakan', 'like', 'Ekstraksi - Gigi Goyang%')->value('harga'));
        $this->assertSame(250000, (int) Tindakan::where('nama_tindakan', 'Scalling - Skor 3')->value('harga'));
        $this->assertNull(Tindakan::where('nama_tindakan', 'Pemeriksaan Gigi')->value('harga'));
        $this->assertSame(7, Tindakan::whereNull('harga')->count());
        $this->assertSame(7, Tindakan::whereNotNull('harga')->count());
    }
}
