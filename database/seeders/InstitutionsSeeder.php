<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionsSeeder extends Seeder
{
    public function run()
    {
        $institutions = [
            // Kementerian
            [
                'nama' => 'Kementerian Pekerjaan Umum dan Perumahan Rakyat',
                'jenis' => 'kementerian',
                'active_monthly' => 28,
                'total_instances' => 34,
                'response_count' => 1250
            ],
            [
                'nama' => 'Kementerian Lingkungan Hidup dan Kehutanan',
                'jenis' => 'kementerian',
                'active_monthly' => 25,
                'total_instances' => 34,
                'response_count' => 890
            ],
            // Lembaga
            [
                'nama' => 'Badan Pengawas Obat dan Makanan',
                'jenis' => 'lembaga',
                'active_monthly' => 87,
                'total_instances' => 100,
                'response_count' => 567
            ],
            [
                'nama' => 'Badan Meteorologi, Klimatologi, dan Geofisika',
                'jenis' => 'lembaga',
                'active_monthly' => 92,
                'total_instances' => 100,
                'response_count' => 432
            ],
            // Pemkab
            [
                'nama' => 'Pemerintah Kabupaten Bandung',
                'jenis' => 'pemkab',
                'active_monthly' => 45,
                'total_instances' => 396,
                'response_count' => 2345
            ],
            // Pemprov
            [
                'nama' => 'Pemerintah Provinsi Jawa Barat',
                'jenis' => 'pemprov',
                'active_monthly' => 30,
                'total_instances' => 34,
                'response_count' => 1789
            ]
        ];

        foreach ($institutions as $institution) {
            Institution::create(array_merge($institution, ['is_active' => true]));
        }
    }
}