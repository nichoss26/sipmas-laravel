<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pengaduan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        // Create admin user jika belum ada
        $admin = User::firstOrCreate(
            ['email' => 'admin@sipmas.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Alamat Administrator',
            ]
        );

        // Create demo users
        $users = User::factory()->count(20)->create();

        // Create demo pengaduan with different statuses
        $statuses = ['menunggu', 'diproses', 'selesai', 'ditolak'];
        $kategories = ['infrastruktur', 'lingkungan', 'keamanan', 'kesehatan', 'lainnya'];

        for ($i = 0; $i < 100; $i++) {
            Pengaduan::create([
                'user_id' => $users->random()->id,
                'judul' => 'Laporan Demo ' . ($i + 1) . ' - ' . Str::random(5),
                'deskripsi' => 'Ini adalah laporan demo untuk testing sistem SIPMAS. ' . 
                             'Laporan ini dibuat secara otomatis untuk mengisi database demo.',
                'kategori' => $kategories[array_rand($kategories)],
                'lokasi' => 'Lokasi Demo ' . ($i + 1) . ', Kota Contoh',
                'status' => $statuses[array_rand($statuses)],
                'created_at' => now()->subDays(rand(0, 90)),
                'updated_at' => now()->subDays(rand(0, 90)),
            ]);
        }

        // Update some pengaduan to have admin responses
        $pengaduanSelesai = Pengaduan::where('status', 'selesai')->get();
        foreach ($pengaduanSelesai as $pengaduan) {
            $pengaduan->update([
                'tanggapan' => 'Laporan telah ditindaklanjuti oleh instansi terkait. Terima kasih atas partisipasi Anda dalam membangun masyarakat yang lebih baik.',
                'ditanggapi_pada' => now()->subDays(rand(1, 30)),
                'admin_id' => $admin->id,
            ]);
        }

        $this->command->info('Demo data berhasil dibuat!');
        $this->command->info('Admin Login: admin@sipmas.test / password123');
        $this->command->info('Total Users: ' . User::count());
        $this->command->info('Total Pengaduan: ' . Pengaduan::count());
    }
}