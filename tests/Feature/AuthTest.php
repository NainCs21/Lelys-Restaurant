<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_pantallas_de_ingreso_y_registro_cargan(): void
    {
        $this->get('/login')->assertOk()->assertSee('Ingresar');
        $this->get('/registro')->assertOk()->assertSee('Crear cuenta');
    }

    public function test_un_cliente_puede_ingresar_y_va_a_la_pantalla_de_localidades(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('locations.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_un_administrador_ingresa_y_va_al_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(url('/admin'));
    }

    public function test_una_contrasena_incorrecta_no_inicia_sesion(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_el_registro_crea_un_cliente_y_abre_sesion(): void
    {
        $this->post('/registro', [
            'name' => 'Ana Lopez',
            'email' => 'ana@example.com',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ])->assertRedirect(route('locations.index'));

        $user = User::where('email', 'ana@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_CLIENT, $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_no_se_puede_registrar_un_correo_repetido(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $this->post('/registro', [
            'name' => 'Otra Ana',
            'email' => 'ana@example.com',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ])->assertSessionHasErrors('email');
    }

    public function test_la_confirmacion_de_contrasena_debe_coincidir(): void
    {
        $this->post('/registro', [
            'name' => 'Ana Lopez',
            'email' => 'ana@example.com',
            'password' => 'secreto123',
            'password_confirmation' => 'distinta123',
        ])->assertSessionHasErrors('password');
    }

    public function test_el_registro_no_permite_elegirse_como_administrador(): void
    {
        $this->post('/registro', [
            'name' => 'Intruso',
            'email' => 'intruso@example.com',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
            'role' => 'admin',
        ]);

        $this->assertSame(User::ROLE_CLIENT, User::where('email', 'intruso@example.com')->first()->role);
    }

    public function test_cerrar_sesion(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('locations.index'));

        $this->assertGuest();
    }
}