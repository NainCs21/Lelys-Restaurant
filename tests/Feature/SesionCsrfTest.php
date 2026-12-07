<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SesionCsrfTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(ValidateCsrfToken::class, fn ($app) => new class($app, $app['encrypter']) extends ValidateCsrfToken {
            protected function runningUnitTests()
            {
                return false;
            }
        });
    }

    private function usuario(): User
    {
        return User::factory()->create(['password' => bcrypt('secreto123')]);
    }

    public function test_login_con_recordarme_logout_y_login_otra_vez_no_da_419(): void
    {
        $u = $this->usuario();

        $this->get('/login');
        $r = $this->post('/login', ['email' => $u->email, 'password' => 'secreto123', 'remember' => '1', '_token' => csrf_token()]);
        $r->assertRedirect();
        $this->assertAuthenticated();

        $this->post('/logout', ['_token' => csrf_token()])->assertRedirect();
        $this->assertGuest();

        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => $u->email, 'password' => 'secreto123', 'remember' => '1', '_token' => csrf_token()])
            ->assertRedirect();
        $this->assertAuthenticated();
    }

    public function test_token_vencido_en_login_redirige_con_mensaje_en_vez_de_419(): void
    {
        $u = $this->usuario();

        $this->get('/login');
        $this->post('/login', ['email' => $u->email, 'password' => 'secreto123', '_token' => 'token-viejo'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');
        $this->assertGuest();
    }

    public function test_logout_con_token_vencido_vuelve_al_login(): void
    {
        $this->actingAs($this->usuario());

        $this->post('/logout', ['_token' => 'token-viejo'])
            ->assertRedirect(route('login'));
    }

    public function test_paginas_de_sesion_no_se_guardan_en_cache(): void
    {
        $cc = $this->get('/login')->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cc);
    }
}