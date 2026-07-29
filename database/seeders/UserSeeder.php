<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRoleId = Role::where('name', 'admin')->value('id');
        $userRoleId  = Role::where('name', 'user')->value('id');
        $staffRoleId = Role::where('name', 'staff')->value('id');

        User::factory()->create([
            'matricule' => '100001',
            'name'      => 'Test User',
            'email'     => 'user@example.com',
            'role_id'      => $userRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200001',
            'name'      => 'Test Staff',
            'email'     => 'staff@example.com',
            'role_id'      => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '300001',
            'name'      => 'Test Admin',
            'email'     => 'admin@example.com',
            'role_id'      => $adminRoleId,
        ]);
    }
}