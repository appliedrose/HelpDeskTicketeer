<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'  => 'Test User',
            'email' => 'user@example.com',
            'role'  => 'user',
        ]);

        User::factory()->create([
            'name'  => 'Test Staff',
            'email' => 'staff@example.com',
            'role'  => 'staff',
        ]);

        User::factory()->create([
            'name'  => 'Test Admin',
            'email' => 'admin@example.com',
            'role'  => 'admin',
        ]);
    }
}