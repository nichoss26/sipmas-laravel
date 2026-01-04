<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sipmas.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Alamat Administrator',
        ]);

        // User biasa untuk testing
        User::create([
            'name' => 'User Demo',
            'email' => 'user@sipmas.test',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '081234567891',
            'address' => 'Alamat User Demo',
        ]);
        User::factory(100)->create();
    }
}