<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('name', 'admin')->first();
        $staff = Role::where('name', 'staff')->first();
        $manager = Role::where('name', 'manager')->first();

        User::firstOrCreate(
            ['email' => 'admin@telkomsel.test'],
            [
                'name' => 'Admin Inventaris',
                'password' => Hash::make('password123'),
                'role_id' => $admin->id,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@telkomsel.test'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password123'),
                'role_id' => $staff->id,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'manager@telkomsel.test'],
            [
                'name' => 'Manager Operasional',
                'password' => Hash::make('password123'),
                'role_id' => $manager->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
