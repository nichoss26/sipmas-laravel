<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_laporan',
        'laporan_selesai',
        'total_pengguna',
        'total_instansi',
        'average_response_time',
        'user_satisfaction',
        'efficiency_rate',
        'stat_date'
    ];

    protected $casts = [
        'stat_date' => 'date'
    ];

    public static function getLatestStats()
    {
        return static::orderBy('stat_date', 'desc')->first() ?? new static([
            'total_laporan' => 0,
            'laporan_selesai' => 0,
            'total_pengguna' => 0,
            'total_instansi' => 0,
            'average_response_time' => 0,
            'user_satisfaction' => 0,
            'efficiency_rate' => 0
        ]);
    }
}