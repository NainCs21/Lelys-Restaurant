<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('LELYS_ADMIN_EMAIL', 'admin@lelys.test')],
            [
                'name' => 'Administrador LELYS',
                'password' => env('LELYS_ADMIN_PASSWORD', 'password'),
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}