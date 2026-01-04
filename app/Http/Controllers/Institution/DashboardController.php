<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
    }

    /**
     * Get institution based on user's role
     */
    private function getInstitution()
    {
        $user = Auth::user();
        
        // Jika role bukan admin dan bukan user, berarti nama institusi
        if ($user->role !== 'admin' && $user->role !== 'user') {
            $institution = Institution::where('nama', $user->role)->first();
            
            if (!$institution) {
                abort(403, 'Institusi tidak ditemukan');
            }
            
            return $institution;
        }
        
        abort(403, 'Anda bukan admin institusi');
    }

    /**
     * Dashboard utama institusi
     */
    public function index()
    {
        $institution = $this->getInstitution();
        
        // Hitung statistik
        $stats = [
            'total' => Pengaduan::where('institution_id', $institution->id)->count(),
            'menunggu' => Pengaduan::where('institution_id', $institution->id)->where('status', 'menunggu')->count(),
            'diproses' => Pengaduan::where('institution_id', $institution->id)->where('status', 'diproses')->count(),
            'selesai' => Pengaduan::where('institution_id', $institution->id)->where('status', 'selesai')->count(),
            'ditolak' => Pengaduan::where('institution_id', $institution->id)->where('status', 'ditolak')->count(),
        ];

        // Chart data (pengaduan per bulan)
        $chartData = Pengaduan::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('institution_id', $institution->id)
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month');

        // Pengaduan terbaru
        $recentPengaduan = Pengaduan::with('user')
            ->where('institution_id', $institution->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('institution.dashboard', compact(
            'institution',
            'stats',
            'chartData',
            'recentPengaduan'
        ));
    }

    /**
     * Daftar semua pengaduan untuk institusi ini
     */
    public function pengaduanIndex(Request $request)
{
    $institution = $this->getInstitution();
    
    $query = Pengaduan::with(['user'])
        ->where('institution_id', $institution->id);

    // Filter status
    if ($request->has('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    // Search
    if ($request->has('search')) {
        $query->where(function($q) use ($request) {
            $q->where('judul', 'like', '%' . $request->search . '%')
              ->orWhere('deskripsi', 'like', '%' . $request->search . '%')
              ->orWhere('lokasi', 'like', '%' . $request->search . '%')
              ->orWhereHas('user', function($q) use ($request) {
                  $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
              });
        });
    }

    // Filter kategori
    if ($request->has('kategori') && $request->kategori !== 'all') {
        $query->where('kategori', $request->kategori);
    }

    // Filter tanggal
    if ($request->has('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    
    if ($request->has('end_date')) {
        $query->whereDate('created_at', '<=', $request->end_date);
    }

    // Order
    $sortBy = $request->get('sort_by', 'created_at');
    $sortOrder = $request->get('sort_order', 'desc');
    $query->orderBy($sortBy, $sortOrder);

    $perPage = $request->get('per_page', 15);
    $pengaduan = $query->paginate($perPage)->withQueryString();

    return view('institution.pengaduan.index', compact(
        'institution',
        'pengaduan'
    ));
}

    /**
     * Detail pengaduan
     */
    public function pengaduanShow($id)
    {
        $institution = $this->getInstitution();
        
        $pengaduan = Pengaduan::with(['user', 'admin'])
            ->where('id', $id)
            ->where('institution_id', $institution->id)
            ->firstOrFail();

        // Timeline
        $timeline = [
            [
                'status' => 'Dibuat',
                'description' => 'Pengaduan dibuat oleh ' . $pengaduan->user->name,
                'icon' => 'plus-circle',
                'color' => 'blue',
                'time' => $pengaduan->created_at,
                'completed' => true
            ]
        ];

        if ($pengaduan->status !== 'menunggu') {
            $timeline[] = [
                'status' => 'Ditugaskan',
                'description' => 'Pengaduan ditugaskan ke ' . $institution->nama,
                'icon' => 'arrow-right',
                'color' => 'green',
                'time' => $pengaduan->updated_at,
                'completed' => true
            ];
        }

        if ($pengaduan->status === 'diproses') {
            $timeline[] = [
                'status' => 'Diproses',
                'description' => 'Sedang dalam penanganan',
                'icon' => 'sync',
                'color' => 'yellow',
                'time' => null,
                'completed' => true
            ];
        }

        if ($pengaduan->status === 'selesai' || $pengaduan->status === 'ditolak') {
            $timeline[] = [
                'status' => ucfirst($pengaduan->status),
                'description' => 'Pengaduan telah ' . $pengaduan->status,
                'icon' => $pengaduan->status === 'selesai' ? 'check-double' : 'times-circle',
                'color' => $pengaduan->status === 'selesai' ? 'green' : 'red',
                'time' => $pengaduan->ditanggapi_pada,
                'completed' => true
            ];
        }

        return view('institution.pengaduan.show', compact(
            'institution',
            'pengaduan',
            'timeline'
        ));
    }

    /**
     * Update status pengaduan
     */
    public function updateStatus(Request $request, $id)
{
    $institution = $this->getInstitution();
    
    $request->validate([
        'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        'tanggapan' => 'required_if:status,selesai,ditolak|string|max:2000',
    ]);

    $pengaduan = Pengaduan::where('id', $id)
        ->where('institution_id', $institution->id)
        ->firstOrFail();

    $oldStatus = $pengaduan->status;
    $pengaduan->status = $request->status;
    $pengaduan->tanggapan = $request->tanggapan;
    
    if ($request->status === 'selesai' || $request->status === 'ditolak') {
        $pengaduan->ditanggapi_pada = now();
        $pengaduan->admin_id = Auth::id();
    }

    $pengaduan->save();

    // Update institution stats jika status berubah menjadi selesai
    if ($oldStatus !== 'selesai' && $request->status === 'selesai') {
        $institution->increment('response_count');
        $institution->increment('active_monthly');
    }

    return redirect()->route('institution.pengaduan.show', $pengaduan->id)
        ->with('success', 'Status pengaduan berhasil diperbarui.');
}

    /**
     * Export pengaduan (PDF/Excel)
     */
    public function export(Request $request)
    {
        $institution = $this->getInstitution();
        
        $pengaduan = Pengaduan::with('user')
            ->where('institution_id', $institution->id)
            ->whereBetween('created_at', [
                $request->start_date ?? now()->subMonth(),
                $request->end_date ?? now()
            ])
            ->get();

        // Untuk implementasi export, bisa pakai package seperti Maatwebsite/Excel
        // atau DomPDF untuk PDF
        
        return response()->json([
            'success' => true,
            'data' => $pengaduan,
            'institution' => $institution->nama,
            'period' => [
                'start' => $request->start_date,
                'end' => $request->end_date
            ]
        ]);
    }

    /**
     * Profil institusi
     */
    public function profile()
    {
        $institution = $this->getInstitution();
        
        return view('institution.profile', compact('institution'));
    }

    /**
     * Update profil institusi
     */
    /**
 * Update profil institusi
 */
public function updateProfile(Request $request)
{
    $institution = $this->getInstitution();
    
    $request->validate([
        'nama' => 'required|string|max:255',
        'jenis' => 'required|in:kementerian,lembaga,pemprov,pemkab',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'is_active' => 'boolean',
        'deskripsi' => 'nullable|string|max:1000',
        'email' => 'nullable|email|max:255',
        'telepon' => 'nullable|string|max:20',
        'alamat' => 'nullable|string|max:500',
    ]);

    // Handle logo upload
    if ($request->hasFile('logo')) {
        $path = $request->file('logo')->store('institutions', 'public');
        $institution->logo = $path;
    } elseif ($request->has('remove_logo')) {
        // Remove existing logo
        if ($institution->logo && Storage::disk('public')->exists($institution->logo)) {
            Storage::disk('public')->delete($institution->logo);
        }
        $institution->logo = null;
    }

    // Update other fields
    $institution->nama = $request->nama;
    $institution->jenis = $request->jenis;
    $institution->is_active = $request->has('is_active');
    $institution->deskripsi = $request->deskripsi;
    $institution->email = $request->email;
    $institution->telepon = $request->telepon;
    $institution->alamat = $request->alamat;

    $institution->save();

    return redirect()->route('institution.profile')
        ->with('success', 'Profil institusi berhasil diperbarui.');
}
}