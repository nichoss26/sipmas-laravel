<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class PengaduanFactory extends Factory
{
    public function definition(): array
    {
        $kategori = ['infrastruktur', 'lingkungan', 'keamanan', 'kesehatan', 'lainnya'];
        $status = ['menunggu', 'diproses', 'selesai', 'ditolak'];
        
        $createdAt = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return [
            'user_id' => $this->faker->numberBetween(2, 4),
            'judul' => $this->faker->sentence(4),
            'deskripsi' => $this->faker->paragraph(3),
            'kategori' => $this->faker->randomElement($kategori),
            'lokasi' => $this->faker->address(),
            'gambar' => null,
            'status' => $this->faker->randomElement($status),
            'tanggapan' => $this->faker->optional(0.7)->paragraph(2),
            'ditanggapi_pada' => function (array $attributes) use ($createdAt) {
                if ($attributes['status'] !== 'menunggu' && $attributes['tanggapan']) {
                    return Carbon::parse($createdAt)->addDays($this->faker->numberBetween(1, 30));
                }
                return null;
            },
            'admin_id' => function (array $attributes) {
                return $attributes['status'] !== 'menunggu' ? 1 : null;
            },
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    // State methods...
    public function menunggu(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'menunggu',
            'tanggapan' => null,
            'ditanggapi_pada' => null,
            'admin_id' => null,
        ]);
    }

    public function diproses(): static { /* ... */ }
    public function selesai(): static { /* ... */ }
    public function ditolak(): static { /* ... */ }
    public function infrastruktur(): static { /* ... */ }
    public function lingkungan(): static { /* ... */ }
    public function keamanan(): static { /* ... */ }
}