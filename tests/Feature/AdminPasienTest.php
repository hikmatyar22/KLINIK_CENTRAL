<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuatData;
use Tests\TestCase;

class AdminPasienTest extends TestCase
{
    use BuatData, RefreshDatabase;

    private function data(array $o = []): array
    {
        return $o + [
            'nama_pasien' => 'Budi Santoso',
            'no_handphone' => '081234567890',
            'tanggal_lahir' => '1990-05-01',
            'jenis_kelamin' => 'L',
            'pekerjaan' => 'Guru',
            'alamat' => 'Jl. Mawar 1',
        ];
    }

    private function pasienData(array $o = []): Pasien
    {
        return Pasien::create($this->data($o));
    }

    private function admin(): static
    {
        return $this->actingAs(Admin::factory()->create(), 'admin');
    }

    public function test_guest_redirected_and_dokter_cannot_enter(): void
    {
        $this->get(route('admin.pasien.index'))->assertRedirect(route('login'));
        $this->actingAs(Dokter::factory()->create(), 'dokter')->get(route('admin.pasien.index'))->assertRedirect(route('login'));
    }

    public function test_admin_creates_patient(): void
    {
        $this->admin()->get(route('admin.pasien.create'))->assertOk();
        $this->post(route('admin.pasien.store'), $this->data())
            ->assertRedirect(route('admin.pasien.index'))
            ->assertSessionHas('success', 'Data pasien berhasil disimpan');

        $p = Pasien::firstOrFail();
        $this->assertSame('CD-'.date('Y').'-001', $p->kode_pasien);
        $this->assertSame(\Carbon\Carbon::parse('1990-05-01')->age, $p->usia);
        $this->get(route('admin.pasien.index'))->assertOk()->assertSee('Budi Santoso')->assertSee('Total: 1 Pasien');
    }

    public function test_duplicate_and_invalid_phone_rejected(): void
    {
        $this->pasienData();
        $this->admin()->post(route('admin.pasien.store'), $this->data(['nama_pasien' => 'Lain']))
            ->assertSessionHasErrors('no_handphone');
        $this->post(route('admin.pasien.store'), $this->data(['no_handphone' => '12345']))
            ->assertSessionHasErrors('no_handphone');
        $this->assertDatabaseCount('pasien', 1);
    }

    public function test_show_edit_update_delete(): void
    {
        $p = $this->pasienData();
        $this->admin()->get(route('admin.pasien.show', $p))->assertOk()->assertSee('Budi Santoso');
        $this->get(route('admin.pasien.edit', $p))->assertOk()->assertSee('Edit Data Pasien');
        $this->put(route('admin.pasien.update', $p), $this->data(['nama_pasien' => 'Budi Baru']))
            ->assertRedirect(route('admin.pasien.index'))
            ->assertSessionHas('success', 'Data berhasil diperbarui');
        $this->assertDatabaseHas('pasien', ['id_pasien' => $p->id_pasien, 'nama_pasien' => 'Budi Baru']);
        $this->delete(route('admin.pasien.destroy', $p))->assertRedirect(route('admin.pasien.index'));
        $this->assertDatabaseMissing('pasien', ['id_pasien' => $p->id_pasien]);
    }

    public function test_pasien_dengan_riwayat_kunjungan_tidak_bisa_dihapus(): void
    {
        $admin = Admin::factory()->create();
        $dokter = Dokter::factory()->create();
        $p = $this->pasienData();
        $this->catatan($p, $dokter);

        $this->actingAs($admin, 'admin')->delete(route('admin.pasien.destroy', $p))->assertSessionHas('error');
        $this->assertDatabaseHas('pasien', ['id_pasien' => $p->id_pasien]);
    }

    public function test_search_filters_by_name_and_kode(): void
    {
        $this->pasienData();
        $siti = $this->pasienData(['nama_pasien' => 'Siti Aminah', 'no_handphone' => '081999999999']);
        $this->admin()->get(route('admin.pasien.index', ['q' => 'Siti']))->assertSee('Siti Aminah')->assertDontSee('Budi Santoso');
        $this->get(route('admin.pasien.index', ['q' => $siti->kode_pasien]))->assertSee('Siti Aminah')->assertDontSee('Budi Santoso');
    }

    public function test_status_defaults_aktif_and_can_be_updated(): void
    {
        $p = $this->pasienData();
        $this->assertSame('aktif', $p->fresh()->status);
        $this->admin()->put(route('admin.pasien.update', $p), $this->data(['status' => 'nonaktif']))->assertSessionHasNoErrors();
        $this->assertSame('nonaktif', $p->fresh()->status);
        $this->put(route('admin.pasien.update', $p), $this->data())->assertSessionHasNoErrors();
        $this->assertSame('nonaktif', $p->fresh()->status);
        $this->put(route('admin.pasien.update', $p), $this->data(['status' => 'x']))->assertSessionHasErrors('status');
    }

    public function test_pasien_exports_pdf_word_excel_and_dashboard(): void
    {
        $admin = Admin::factory()->create();
        $dokter = Dokter::factory()->create(['nama_lengkap' => 'drg. Ayu']);
        $p = $this->pasienData();
        $c = $this->catatan($p, $dokter, $this->tindakan('Tambal', 150000));
        Transaksi::create([
            'id_catatan' => $c->id_catatan,
            'id_admin' => $admin->id_admin,
            'total_harga' => 150000,
            'metode_pembayaran' => 'cash',
            'tanggal_pembayaran' => today(),
            'status_pembayaran' => 'lunas',
        ]);

        $this->actingAs($admin, 'admin')->get(route('admin.dashboard'))->assertOk()->assertSee('Data Keuangan');

        $pdf = $this->get(route('admin.pasien.export', ['format' => 'pdf']));
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());

        $word = $this->get(route('admin.pasien.export', ['format' => 'word']));
        $word->assertOk()->assertHeader('content-type', 'application/msword; charset=UTF-8');
        $this->assertStringContainsString('Budi Santoso', $word->getContent());

        $excel = $this->get(route('admin.pasien.export', ['format' => 'excel']));
        $excel->assertOk()->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringStartsWith('PK', $excel->getContent());
    }
}
