<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Pengaduan;
use App\Models\Institution;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $userStats = $this->getUserStats($user);
        $systemStats = $this->getSystemStats();
        $chartData = $this->getChartData($user);
        $notifications = $this->getNotifications($user);
        $recentActivities = $this->getRecentActivities($user);
        $recentPengaduan = $this->getRecentPengaduan($user);

        return view('dashboard', compact(
            'userStats',
            'systemStats',
            'chartData',
            'notifications',
            'recentActivities',
            'recentPengaduan'
        ));
    }

    private function getUserStats($user)
    {
        $stats = [
            'total_pengaduan' => Pengaduan::where('user_id', $user->id)->count(),
            'pengaduan_selesai' => Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'pengaduan_diproses' => Pengaduan::where('user_id', $user->id)->where('status', 'diproses')->count(),
            'pengaduan_menunggu' => Pengaduan::where('user_id', $user->id)->where('status', 'menunggu')->count(),
            'pengaduan_ditolak' => Pengaduan::where('user_id', $user->id)->where('status', 'ditolak')->count(),
        ];

        // rata-rata waktu tanggapan (hari)
        $avgResponse = Pengaduan::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->whereNotNull('ditanggapi_pada')
            ->selectRaw('AVG(TIMESTAMPDIFF(DAY, created_at, ditanggapi_pada)) as avg_days')
            ->first();

        $stats['avg_response_time'] = $avgResponse && $avgResponse->avg_days
            ? round($avgResponse->avg_days, 1)
            : null;

        // skor impact
        $total = $stats['total_pengaduan'];
        $completed = $stats['pengaduan_selesai'];

        if ($total > 0) {
            $completionRate = ($completed / $total) * 50;
            $activityScore = min($total * 2, 30); // max 30
            $efficiencyBonus = $stats['avg_response_time']
                ? max(0, 20 - ($stats['avg_response_time'] - 2))
                : 10;
            $stats['impact_score'] = min(100, round($completionRate + $activityScore + $efficiencyBonus));
        } else {
            $stats['impact_score'] = 0;
        }

        $stats['impact_level'] = match(true) {
            $stats['impact_score'] >= 80 => 'Sangat Tinggi',
            $stats['impact_score'] >= 60 => 'Tinggi',
            $stats['impact_score'] >= 40 => 'Sedang',
            default => 'Mulai'
        };

        return $stats;
    }

    private function getSystemStats()
    {
        return [
            'avg_response_time' => Pengaduan::where('status', 'selesai')
                ->whereNotNull('ditanggapi_pada')
                ->avg(DB::raw('TIMESTAMPDIFF(HOUR, created_at, ditanggapi_pada)')) ?? null,
            'active_institutions' => Institution::where('is_active', true)->count(),
            'total_institutions' => Institution::count(),
        ];
    }

    private function getChartData($user)
    {
        // progress 30 hari terakhir
        $dates = [];
        $progress = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dates[] = $date->format('d M');
            $progress[] = Pengaduan::where('user_id', $user->id)
                ->whereDate('created_at', $date)
                ->count();
        }

        // distribusi kategori
        $categories = Pengaduan::where('user_id', $user->id)
            ->select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();

        return [
            'progress' => $progress,
            'dates' => $dates,
            'categories' => [
                'data' => $categories->pluck('total')->toArray(),
                'labels' => $categories->pluck('kategori')->toArray(),
            ]
        ];
    }

   private function getNotifications($user)
{
    return Pengaduan::where('user_id', $user->id)
        ->orderBy('updated_at', 'desc')
        ->take(5)
        ->get()
        ->map(function ($p) {
            return (object) [
                'title' => 'Update Pengaduan',
                'message' => "Pengaduan '{$p->judul}' statusnya: {$p->status}",
                'created_at' => $p->updated_at,
            ];
        });
}


    private function getRecentActivities($user)
    {
        $activities = Pengaduan::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($pengaduan) {
                return [
                    'icon' => match($pengaduan->status) {
                        'selesai' => 'check',
                        'diproses' => 'sync',
                        'menunggu' => 'clock',
                        'ditolak' => 'times',
                        default => 'question'
                    },
                    'color' => match($pengaduan->status) {
                        'selesai' => 'green',
                        'diproses' => 'blue',
                        'menunggu' => 'yellow',
                        'ditolak' => 'red',
                        default => 'gray'
                    },
                    'title' => 'Status: ' . ucfirst($pengaduan->status),
                    'description' => Str::limit($pengaduan->judul, 40),
                    'time' => $pengaduan->created_at->diffForHumans()
                ];
            });

        return $activities->isEmpty()
            ? [[
                'icon' => 'info',
                'color' => 'gray',
                'title' => 'Belum Ada Aktivitas',
                'description' => 'Mulai dengan membuat pengaduan pertama',
                'time' => 'Sekarang'
            ]]
            : $activities->toArray();
    }

    private function getRecentPengaduan($user)
    {
        return Pengaduan::where('user_id', $user->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($pengaduan) {
                $pengaduan->status_color = match($pengaduan->status) {
                    'selesai' => 'green',
                    'diproses' => 'blue',
                    'menunggu' => 'yellow',
                    'ditolak' => 'red',
                    default => 'gray'
                };
                $pengaduan->status_icon = match($pengaduan->status) {
                    'selesai' => 'check',
                    'diproses' => 'sync',
                    'menunggu' => 'clock',
                    'ditolak' => 'times',
                    default => 'question'
                };
                return $pengaduan;
            });
    }
}
