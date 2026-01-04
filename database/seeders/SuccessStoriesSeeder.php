<?php

namespace Database\Seeders;

use App\Models\SuccessStory;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuccessStoriesSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama
        DB::table('success_stories')->truncate();

        // Cari atau buat pengaduan untuk success story
        $pengaduanIds = [];
        
        // Cari admin user
        $adminUser = User::where('role', 'admin')->first();
        
        // Cari regular user
        $regularUser = User::where('role', 'user')->first();
        if (!$regularUser) {
            $regularUser = User::create([
                'name' => 'User Dummy',
                'email' => 'user@dummy.com',
                'password' => bcrypt('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        // Buat 4 pengaduan dummy yang selesai
        for ($i = 1; $i <= 4; $i++) {
            $pengaduan = Pengaduan::create([
                'user_id' => $regularUser->id,
                'judul' => 'Pengaduan Success ' . $i,
                'deskripsi' => 'Ini adalah pengaduan dummy untuk success story ke-' . $i,
                'kategori' => $i % 2 == 0 ? 'lingkungan' : 'infrastruktur',
                'lokasi' => 'Lokasi ' . $i,
                'status' => 'selesai',
                'tanggapan' => 'Telah ditangani dengan baik',
                'ditanggapi_pada' => now(),
                'institution_id' => 2,
                'admin_id' => $adminUser ? $adminUser->id : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $pengaduanIds[] = $pengaduan->id;
        }

        // Insert success stories
        DB::table('success_stories')->insert([
            [
                'pengaduan_id' => $pengaduanIds[0],
                'judul' => 'Perbaikan Jalan Rusak',
                'deskripsi' => 'Laporan jalan rusak di depan komplek perumahan kami akhirnya diperbaiki. Terima kasih SIPMAS! Prosesnya cepat dan transparan.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'Kecamatan Sukajadi, Bandung',
                'response_time_days' => 3,
                'rating' => 4.7,
                'icon' => 'road',
                'color' => 'blue',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pengaduan_id' => $pengaduanIds[1],
                'judul' => 'Penanganan Masalah Sanitasi',
                'deskripsi' => 'Keluhan air keruh yang berlangsung seminggu langsung ditanggapi dan diperbaiki dalam 3 hari oleh PDAM setempat.',
                'kategori' => 'lingkungan',
                'lokasi' => 'Kelurahan Menteng, Jakarta',
                'response_time_days' => 2,
                'rating' => 4.9,
                'icon' => 'tint',
                'color' => 'green',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pengaduan_id' => $pengaduanIds[2],
                'judul' => 'Penerangan Jalan Umum',
                'deskripsi' => 'Lampu jalan yang mati selama 2 minggu akhirnya menyala lagi. Warga merasa lebih aman beraktivitas malam hari.',
                'kategori' => 'infrastruktur',
                'lokasi' => 'Kota Surabaya',
                'response_time_days' => 4,
                'rating' => 4.5,
                'icon' => 'lightbulb',
                'color' => 'amber',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pengaduan_id' => $pengaduanIds[3],
                'judul' => 'Pengelolaan Sampah',
                'deskripsi' => 'Tumpukan sampah di RT 05 yang mengganggu sudah dibersihkan. Lingkungan menjadi lebih sehat dan nyaman.',
                'kategori' => 'lingkungan',
                'lokasi' => 'Kecamatan Lowokwaru, Malang',
                'response_time_days' => 2,
                'rating' => 4.8,
                'icon' => 'trash',
                'color' => 'green',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->command->info('✅ Success Stories seeded successfully!');
        $this->command->info('📊 Total: ' . DB::table('success_stories')->count() . ' success stories');
    }
}