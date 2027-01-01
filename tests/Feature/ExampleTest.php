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

    public function test_login_redirects_by_role_and_rejects_bad_credentials_uniformly(): void
    {
        Admin::factory()->create(['username' => 'adm']);
        Dokter::factory()->create(['username' => 'drg']);

        $this->post('/login', ['username' => 'adm', 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');
        $this->post('/login', ['username' => 'drg', 'password' => 'password'])->assertRedirect(route('dokter.dashboard'));
        $this->post('/logout');

        $wrongPass = $this->post('/login', ['username' => 'adm', 'password' => 'salah']);
        $wrongPass->assertSessionHasErrors('password');

        $unknownUser = $this->post('/login', ['username' => 'tidak_ada', 'password' => 'password']);
        $unknownUser->assertSessionHasErrors('password');

        $this->assertGuest();
    }
}
