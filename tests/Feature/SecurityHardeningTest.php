<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Tindakan;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatData;
use Tests\TestCase;
use ZipArchive;

class SecurityHardeningTest extends TestCase
{
    use BuatData, RefreshDatabase;

    public function test_login_prevents_username_enumeration_and_enforces_rate_limits(): void
    {
        Admin::factory()->create(['username' => 'admin_valid']);

        $resValidUser = $this->post('/login', ['username' => 'admin_valid', 'password' => 'salah']);
        $resValidUser->assertSessionHasErrors('password');
        $msgValid = session('errors')->first('password');

        $resInvalidUser = $this->post('/login', ['username' => 'tidak_terdaftar', 'password' => 'salah']);
        $resInvalidUser->assertSessionHasErrors('password');
        $msgInvalid = session('errors')->first('password');

        $this->assertSame($msgValid, $msgInvalid);

        for ($i = 0; $i < 4; $i++) {
            $this->post('/login', ['username' => 'admin_valid', 'password' => 'salah']);
        }
        $throttled = $this->post('/login', ['username' => 'admin_valid', 'password' => 'password']);
        $throttled->assertSessionHas('retry_after');
        $this->assertGuest('admin');
    }

    public function test_security_headers_and_no_store_cache_for_authenticated_pages(): void
    {
        $guestResponse = $this->get('/login');
        $guestResponse->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $admin = Admin::factory()->create();
        $authResponse = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));
        $authResponse->assertOk();
        $this->assertStringContainsString('no-store', (string) $authResponse->headers->get('Cache-Control'));
    }

    public function test_nested_malformed_arrays_on_rekam_medis_are_rejected_cleanly_without_500(): void
    {
        $dokter = Dokter::factory()->create();
        $pasien = $this->pasien();
        $jadwal = $this->jadwal($pasien, $dokter, Admin::factory()->create());

        $response = $this->actingAs($dokter, 'dokter')->post(route('dokter.rekam-medis.store', $pasien), [
            'id_jadwal' => $jadwal->id_jadwal,
            'tanggal_periksa' => today()->toDateString(),
            'anamnesis' => 'Sakit',
            'pemeriksaan_objektif' => 'Karies',
            'diagnosa' => 'Pulpitis',
            'permukaan_gigi' => ['11' => [['atas']]],
            'tindakan' => [['id' => [1]]],
        ]);

        $response->assertStatus(302)->assertSessionHasErrors(['permukaan_gigi', 'tindakan.0.id']);
    }

    public function test_phone_normalization_blocks_duplicate_prefix_variants(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->post(route('admin.pasien.store'), [
            'nama_pasien' => 'Pasien Satu',
            'no_handphone' => '081234567890',
            'tanggal_lahir' => '1995-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Melati 1',
        ])->assertSessionHasNoErrors();

        $this->post(route('admin.pasien.store'), [
            'nama_pasien' => 'Pasien Dua',
            'no_handphone' => '+6281234567890',
            'tanggal_lahir' => '1995-01-01',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Melati 2',
        ])->assertSessionHasErrors('no_handphone');

        $this->assertDatabaseCount('pasien', 1);
    }

    public function test_nonaktif_pasien_cannot_be_scheduled(): void
    {
        $admin = Admin::factory()->create();
        $dokter = Dokter::factory()->create();
        $pasien = $this->pasien(['status' => 'nonaktif']);

        $this->actingAs($admin, 'admin')->post(route('admin.jadwal.store'), [
            'id_pasien' => $pasien->id_pasien,
            'id_dokter' => $dokter->id_dokter,
            'tanggal_kunjungan' => today()->addDay()->toDateString(),
            'jam_kunjungan' => '09:00',
        ])->assertSessionHasErrors('id_pasien');
    }

    public function test_like_wildcards_are_escaped_in_patient_search(): void
    {
        $admin = Admin::factory()->create();
        $this->pasien(['nama_pasien' => 'Budi Santoso', 'no_handphone' => '081200001111']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.pasien.index', ['q' => '%']))
            ->assertOk()
            ->assertDontSee('Budi Santoso');
    }

    public function test_pdf_detail_export_renders_more_than_five_tindakan_and_xlsx_neutralizes_formulas(): void
    {
        $admin = Admin::factory()->create();
        $dokter = Dokter::factory()->create();
        $pasien = $this->pasien(['nama_pasien' => '=HYPERLINK("http://evil")']);

        $tindakanList = [];
        for ($i = 1; $i <= 7; $i++) {
            $tindakanList[] = $this->tindakan("Tindakan Uji {$i}", 50000);
        }
        $catatan = $this->catatan($pasien, $dokter, $tindakanList);

        $pdf = $this->actingAs($admin, 'admin')
            ->get(route('admin.kunjungan.export-detail', ['catatan' => $catatan, 'format' => 'pdf']))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('Tindakan Uji 6', $pdf);
        $this->assertStringContainsString('Tindakan Uji 7', $pdf);
        $this->assertStringContainsString('Perawat Pemeriksa', $pdf);
        $this->assertStringContainsString('Catatan Perawat', $pdf);
        $this->assertStringNotContainsString('Dokter Pemeriksa', $pdf);
        $this->assertStringNotContainsString('Catatan Dokter', $pdf);

        $word = $this->get(route('admin.kunjungan.export-detail', ['catatan' => $catatan, 'format' => 'word']))
            ->assertOk()
            ->getContent();
        $this->assertStringContainsString('Perawat Pemeriksa', $word);
        $this->assertStringNotContainsString('Dokter Pemeriksa', $word);

        $xlsxBinary = $this->get(route('admin.pasien.export', ['format' => 'excel']))
            ->assertOk()
            ->getContent();
        $tmp = tempnam(sys_get_temp_dir(), 'test_xlsx_');
        file_put_contents($tmp, $xlsxBinary);
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($tmp) === true);
        $sharedStrings = (string) $zip->getFromName('xl/sharedStrings.xml');
        $zip->close();
        @unlink($tmp);

        $this->assertStringContainsString('&apos;=HYPERLINK', $sharedStrings);
    }

    public function test_dokter_cannot_see_edit_button_on_another_dokter_visit(): void
    {
        $pemeriksa = Dokter::factory()->create();
        $dokterLain = Dokter::factory()->create();
        $catatan = $this->catatan($this->pasien(), $pemeriksa);

        $this->actingAs($dokterLain, 'dokter')
            ->get(route('dokter.kunjungan.show', $catatan))
            ->assertOk()
            ->assertDontSee(route('dokter.rekam-medis.edit', $catatan), false);
    }

    public function test_production_seeder_only_seeds_master_tindakan_and_no_dummy_data(): void
    {
        $this->seed(ProductionSeeder::class);

        $this->assertSame(14, Tindakan::count());
        $this->assertSame(0, Pasien::count());
        $this->assertSame(0, Admin::count());
        $this->assertSame(0, Dokter::count());
    }

    public function test_custom_indonesian_404_error_page_renders(): void
    {
        $this->get('/halaman-yang-tidak-ada-xyz')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('Central Dental Care');
    }

    public function test_cli_atur_akun_creates_admin_central_and_perawat_central_with_strong_password(): void
    {
        $this->artisan('klinik:atur-akun', [
            '--role' => 'admin',
            '--username' => 'admincentral',
            '--password' => 'pendek',
        ])->assertFailed();

        $this->artisan('klinik:atur-akun', [
            '--role' => 'admin',
            '--username' => 'admincentral',
            '--password' => 'CentralAdmin#2027',
        ])->assertSuccessful();

        $this->artisan('klinik:atur-akun', [
            '--role' => 'perawat',
            '--username' => 'perawatcentral',
            '--nama' => 'Perawat Central',
            '--password' => 'CentralPerawat#2027',
        ])->assertSuccessful();

        $this->artisan('klinik:atur-akun', [
            '--role' => 'perawat',
            '--username' => 'admincentral',
            '--nama' => 'Bentrok',
            '--password' => 'CentralPerawat#2027',
        ])->assertFailed();

        $this->assertDatabaseHas('admin', ['username' => 'admincentral']);
        $this->assertDatabaseHas('dokter', ['username' => 'perawatcentral', 'nama_lengkap' => 'Perawat Central']);

        $this->post('/login', ['username' => 'admincentral', 'password' => 'CentralAdmin#2027'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['username' => 'perawatcentral', 'password' => 'CentralPerawat#2027'])
            ->assertRedirect(route('dokter.dashboard'));
    }
}
