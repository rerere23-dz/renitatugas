<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Inventaris',
            'email' => 'admin@inventaris.com',
            'password' => Hash::make('12345'),
            'role' => 'admin',
            'division_id' => 2, // Admin
        ]);

        User::create([
            'name' => 'Kepala Gudang',
            'email' => 'gudang@inventaris.com',
            'password' => Hash::make('password'),
            'role' => 'head',
            'division_id' => 5, // Gudang
        ]);
    }
}
