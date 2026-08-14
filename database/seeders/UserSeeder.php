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
            'name'       => 'John User',
            'email'      => 'user@example.com',
            'role_id'    => $userRoleId,
        ]);

        // Staff members
        User::factory()->create([
            'matricule' => '200001',
            'name'       => 'John Staff',
            'email'      => 'staff1@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200002',
            'name'       => 'Jane Staff',
            'email'      => 'staff2@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200003',
            'name'       => 'Alice Martin',
            'email'      => 'staff3@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200004',
            'name'       => 'Bob Wilson',
            'email'      => 'staff4@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200005',
            'name'       => 'Charlie Brown',
            'email'      => 'staff5@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200006',
            'name'       => 'Diana Smith',
            'email'      => 'staff6@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200007',
            'name'       => 'Ethan Johnson',
            'email'      => 'staff7@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200008',
            'name'       => 'Fiona Davis',
            'email'      => 'staff8@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200009',
            'name'       => 'George Miller',
            'email'      => 'staff9@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '200010',
            'name'       => 'Hannah Taylor',
            'email'      => 'staff10@example.com',
            'role_id'    => $staffRoleId,
        ]);

        User::factory()->create([
            'matricule' => '300001',
            'name'       => 'John Admin',
            'email'      => 'admin@example.com',
            'role_id'    => $adminRoleId,
        ]);
    }
}