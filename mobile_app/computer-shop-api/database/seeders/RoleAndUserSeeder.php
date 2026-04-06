<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
    // បង្កើត Role
    $adminRole = \App\Models\Role::create(['name' => 'admin']);

    // បង្កើត Admin User
    \App\Models\User::create([
        'username' => 'narak_admin',
        'email' => 'narak@example.com',
        'password' => bcrypt('password123'),
        'role_id' => $adminRole->id,
    ]);
}
}
