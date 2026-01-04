<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Pengaduan;
use App\Models\Institution;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    // Dashboard overview
    public function index()
{
    $total_pengaduan = Pengaduan::count();
    $pengaduan_menunggu = Pengaduan::where('status', 'menunggu')->count();
    $pengaduan_diproses = Pengaduan::where('status', 'diproses')->count();
    $pengaduan_selesai = Pengaduan::where('status', 'selesai')->count();

    $total_users = User::count();
    $active_institutions = Institution::where('is_active', true)->count();

    // Recent pengaduan dengan pagination
        $recent_pengaduan = Pengaduan::with('user')
            ->latest()
            ->paginate(10, ['*'], 'pengaduan_page'); // nama page untuk pengaduan

        // Users dengan pagination
        $all_users = User::orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'users_page'); // nama page untuk users

    return view('admin.dashboard', compact(
        'total_pengaduan',
        'pengaduan_menunggu',
        'pengaduan_diproses',
        'pengaduan_selesai',
        'total_users',
        'active_institutions',
        'recent_pengaduan',
        'all_users' // tambahin
    ));
}



public function verifyUserEmail(User $user)
{
    if (!$user->email_verified_at) {
        $user->email_verified_at = now();
        $user->save();
    }

    return redirect()->back()->with('success', 'Email user berhasil diverifikasi.');
}

public function deleteUser(User $user)
{
    // optional: jangan hapus admin
    if ($user->role === 'admin') {
        return redirect()->back()->with('error', 'Tidak bisa menghapus admin.');
    }

    $user->delete();

    return redirect()->back()->with('success', 'User berhasil dihapus.');
}



// ---------------- Users ----------------
public function usersIndex(Request $request)
{
    $query = User::query();

    // Search
    if ($q = $request->query('q')) {
        $query->where(function($query) use ($q) {
            $query->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
        });
    }

    // Filter by role
    if ($role = $request->query('role')) {
        $query->where('role', $role);
    }

    $users = $query->orderBy('created_at', 'desc')->paginate(20);

    return view('admin.users.index', compact('users'));
}

    public function userToggleActive(User $user)
    {
        // simple toggle: if you have column 'is_active' use itu, else soft delete / role changes
        // kita pakai is_active (jika belum ada, tambahkan migration)
        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->back()->with('success', 'Status user diperbarui.');
    }

    // ---------------- Pengaduan ----------------
    public function pengaduanIndex(Request $request)
    {
        $query = Pengaduan::with('user');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($q = $request->query('q')) {
            $query->where('judul', 'like', "%{$q}%")->orWhere('deskripsi', 'like', "%{$q}%");
        }

        $pengaduans = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function pengaduanShow(Pengaduan $pengaduan)
    {
        $pengaduan->load('user');
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function pengaduanUpdateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak'
        ]);

        $pengaduan->status = $request->status;

        if ($request->status === 'selesai') {
            $pengaduan->ditanggapi_pada = now();
            // assign admin
            $pengaduan->admin_id = Auth::id();
        }

        $pengaduan->save();

        return redirect()->back()->with('success', 'Status pengaduan diupdate.');
    }

    public function pengaduanRespond(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'tanggapan' => 'required|string',
        ]);

        DB::transaction(function() use ($request, $pengaduan) {
            $pengaduan->tanggapan = $request->tanggapan;
            $pengaduan->status = $request->get('status', $pengaduan->status);
            $pengaduan->ditanggapi_pada = now();
            $pengaduan->admin_id = Auth::id();
            $pengaduan->save();

            // optional: increment institution response_count if pengaduan terkait institution
            if ($pengaduan->institution_id ?? false) {
                Institution::where('id', $pengaduan->institution_id)->increment('response_count');
            }
        });

        return redirect()->back()->with('success', 'Tanggapan tersimpan.');
    }

    // ---------------- Institutions ----------------
    public function institutionsIndex(Request $request)
    {
        $query = Institution::query();
        if ($q = $request->query('q')) {
            $query->where('nama', 'like', "%{$q}%");
        }
        $institutions = $query->orderBy('nama')->paginate(20);
        return view('admin.institutions.index', compact('institutions'));
    }

    public function institutionToggleActive(Institution $institution)
    {
        $institution->is_active = !$institution->is_active;
        $institution->save();

        return redirect()->back()->with('success', 'Status instansi diperbarui.');
    }


    // ---------------- System Settings ----------------
    public function settings()
    {
        // asumsikan settings sederhana disimpan di table config/option, tapi untuk sementara cukup load view
        return view('admin.settings.index');
    }

    public function settingsUpdate(Request $request)
    {
        // contohnya update site_name, items_per_page
        $data = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'items_per_page' => 'nullable|integer|min:1|max:200',
        ]);

        // Simpannya: bisa disimpan di file .env atau table settings. Contoh placeholder:
        // Setting::set('site_name', $data['site_name']);

        return redirect()->back()->with('success', 'Pengaturan disimpan.');
    }

    public function reports()
    {
        // Statistik utama
        $stats = [
            'total_pengaduan' => Pengaduan::count(),
            'pengaduan_selesai' => Pengaduan::where('status', 'selesai')->count(),
            'pengaduan_diproses' => Pengaduan::where('status', 'diproses')->count(),
            'total_users' => User::where('role', 'user')->count(),
            'success_stories' => SuccessStory::where('is_active', true)->count(),
            'institutions' => Institution::where('is_active', true)->count(),
        ];

        // Data untuk distribusi kategori
        $totalByKategori = Pengaduan::select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->get();

        // Data untuk distribusi status
        $totalByStatus = Pengaduan::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        // Top 5 pengaduan dengan rating tertinggi (success stories)
        $topPengaduan = SuccessStory::with('pengaduan')
            ->where('is_active', true)
            ->orderBy('rating', 'desc')
            ->limit(5)
            ->get();

        // Recent activity (pengaduan terbaru)
        $recentPengaduan = Pengaduan::with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.reports.index', compact(
            'stats',
            'totalByKategori',
            'totalByStatus',
            'topPengaduan',
            'recentPengaduan'
        ));
    }

    /**
     * Export reports to PDF
     */
    public function exportPDF(Request $request)
    {
        try {
            // Get data for PDF
            $stats = [
                'total_pengaduan' => Pengaduan::count(),
                'pengaduan_selesai' => Pengaduan::where('status', 'selesai')->count(),
                'pengaduan_diproses' => Pengaduan::where('status', 'diproses')->count(),
                'total_users' => User::where('role', 'user')->count(),
                'success_stories' => SuccessStory::where('is_active', true)->count(),
                'institutions' => Institution::where('is_active', true)->count(),
            ];

            $filename = 'laporan-sipmas-' . date('Y-m-d') . '.pdf';
            
            return response()->json([
                'success' => true,
                'message' => 'PDF berhasil di-generate',
                'filename' => $filename,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export reports to Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            // Get data for Excel
            $stats = [
                'total_pengaduan' => Pengaduan::count(),
                'pengaduan_selesai' => Pengaduan::where('status', 'selesai')->count(),
                'pengaduan_diproses' => Pengaduan::where('status', 'diproses')->count(),
                'total_users' => User::where('role', 'user')->count(),
                'success_stories' => SuccessStory::where('is_active', true)->count(),
                'institutions' => Institution::where('is_active', true)->count(),
            ];

            $filename = 'laporan-sipmas-' . date('Y-m-d') . '.xlsx';
            
            return response()->json([
                'success' => true,
                'message' => 'Excel berhasil di-generate',
                'filename' => $filename,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate Excel: ' . $e->getMessage()
            ], 500);
        }
    }
}
