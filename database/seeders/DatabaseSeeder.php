<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,      // Seeder user dulu
            PengaduanSeeder::class, // Baru pengaduan
            InstitutionsSeeder::class,
            SiteStatisticsSeeder::class
        ]);
    }
}