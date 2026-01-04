<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Pengaduan;
use App\Models\Institution;
use App\Models\SiteStatistic;
use Illuminate\Database\Seeder;

class SiteStatisticsSeeder extends Seeder
{
    public function run()
    {
        $stats = [
            'total_laporan' => Pengaduan::count(),
            'laporan_selesai' => Pengaduan::where('status', 'selesai')->count(),
            'total_pengguna' => User::count(),
            'total_instansi' => Institution::where('is_active', 1)->count(),
            'average_response_time' => Pengaduan::whereNotNull('ditanggapi_pada')
                ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, ditanggapi_pada)) as avg_time')
                ->value('avg_time') ?? 0,
            'user_satisfaction' => 0,
            'efficiency_rate' => 0,
            'stat_date' => Carbon::today()
        ];

        SiteStatistic::create($stats);
    }
}