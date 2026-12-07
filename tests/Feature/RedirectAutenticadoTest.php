<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectAutenticadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_autenticado_en_login_no_da_error(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/login')->assertRedirect(url('/admin'));
    }

    public function test_cliente_autenticado_en_login_va_al_inicio(): void
    {
        $user = User::create([
            'name' => 'Ana',
            'email' => 'ana@test.com',
            'password' => 'password123',
            'role' => 'client',
        ]);

        $this->actingAs($user)->get('/login')->assertRedirect(route('locations.index'));
    }
}