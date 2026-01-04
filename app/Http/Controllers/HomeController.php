<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pengaduan;
use App\Models\SuccessStory;
use App\Models\Institution;
use App\Models\SiteStatistic;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function welcome()
    {
        // Hitung stats real-time dari database
        $realTimeStats = [
            'total_laporan' => Pengaduan::count(),
            'laporan_selesai' => Pengaduan::where('status', 'selesai')->count(),
            'laporan_diproses' => Pengaduan::where('status', 'diproses')->count(),
            'total_pengguna' => User::count(),
            'persentase_selesai' => Pengaduan::count() > 0 
                ? round((Pengaduan::where('status', 'selesai')->count() / Pengaduan::count()) * 100)
                : 0,
        ];

        // Ambil data dari site statistics (untuk trending data)
        $siteStats = SiteStatistic::getLatestStats();

        // Success Stories - jika tidak ada data, buat default
         $successStories = \App\Models\SuccessStory::with(['pengaduan.user'])
        ->where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->get();

        // Jika tidak ada success stories, buat data default
        if ($successStories->isEmpty()) {
            $successStories = collect([
                (object) [
                    'judul' => 'Infrastruktur Publik',
                    'deskripsi' => 'Laporan jalan rusak, lampu jalan mati, dan fasilitas publik lainnya menjadi prioritas penanganan melalui SIPMAS.',
                    'response_time_days' => 3.2,
                    'rating' => 4.7,
                    'icon' => 'road',
                    'color' => 'blue',
                    'backgroundColor' => 'bg-blue-500',
                    'iconClass' => 'fas fa-road'
                ],
                (object) [
                    'judul' => 'Lingkungan & Kesehatan',
                    'deskripsi' => 'Pengaduan masalah sanitasi, sampah, dan polusi ditangani secara cepat oleh dinas terkait.',
                    'response_time_days' => 2.8,
                    'rating' => 4.9,
                    'icon' => 'tint',
                    'color' => 'green',
                    'backgroundColor' => 'bg-green-500',
                    'iconClass' => 'fas fa-tint'
                ]
            ]);
        }

        // Institutions data
        $institutions = Institution::where('is_active', true)->get();
        
        // Default values jika tidak ada data institutions
        $institutionStats = [
            'kementerian' => $institutions->where('jenis', 'kementerian')->sum('total_instances') ?: 34,
            'lembaga' => $institutions->where('jenis', 'lembaga')->sum('total_instances') ?: 100,
            'pemkab' => $institutions->where('jenis', 'pemkab')->sum('total_instances') ?: 396,
            'pemprov' => $institutions->where('jenis', 'pemprov')->sum('total_instances') ?: 34,
            'total' => $institutions->sum('total_instances') ?: 564
        ];

        // Active institutions this month
        $activeStats = [
            'kementerian_active' => $institutions->where('jenis', 'kementerian')->sum('active_monthly') ?: 28,
            'lembaga_active' => $institutions->where('jenis', 'lembaga')->sum('active_monthly') ?: 87,
            'kementerian_total' => $institutions->where('jenis', 'kementerian')->sum('total_instances') ?: 34,
            'lembaga_total' => $institutions->where('jenis', 'lembaga')->sum('total_instances') ?: 100,
        ];

        return view('welcome', compact(
            'realTimeStats', 
            'siteStats', 
            'successStories', 
            'institutionStats',
            'activeStats'
        ));
    }
}