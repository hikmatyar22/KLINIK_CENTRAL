<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Dokter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_redirects_by_role_and_rejects_bad_password(): void
    {
        Admin::factory()->create(['username' => 'adm']);
        Dokter::factory()->create(['username' => 'drg']);

        $this->post('/login', ['username' => 'adm', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['username' => 'drg', 'password' => 'password'])->assertRedirect(route('dokter.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['username' => 'adm', 'password' => 'salah'])->assertSessionHasErrors('password');
        $this->post('/login', ['username' => 'tidak_ada', 'password' => 'password'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }
}
