<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\SuccessStory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuccessStoryController extends Controller
{
    // Tampilkan semua success stories (public)
    public function index()
    {
        $successStories = SuccessStory::with(['pengaduan.user'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        $stats = [
            'total' => SuccessStory::where('is_active', true)->count(),
            'average_rating' => SuccessStory::where('is_active', true)->avg('rating') ?? 0,
            'average_response_time' => SuccessStory::where('is_active', true)->avg('response_time_days') ?? 0,
            'categories_count' => SuccessStory::where('is_active', true)->distinct('kategori')->count('kategori')
        ];

        return view('success-stories.index', compact('successStories', 'stats'));
    }

    // Tampilkan detail success story
    public function show(SuccessStory $successStory)
    {
        if (!$successStory->is_active) {
            abort(404);
        }

        // Di SuccessStoryController.php - update mapping icon
        $mapping = [
            'infrastruktur' => ['icon' => 'fas fa-road', 'color' => 'blue'],
            'lingkungan'    => ['icon' => 'fas fa-tint', 'color' => 'green'],
            'penerangan'    => ['icon' => 'fas fa-lightbulb', 'color' => 'amber'],
            'keamanan'      => ['icon' => 'fas fa-shield-alt', 'color' => 'red'],
            'kesehatan'     => ['icon' => 'fas fa-heartbeat', 'color' => 'pink'],
            'lainnya'       => ['icon' => 'fas fa-star', 'color' => 'purple'],
        ];

        $successStory->load(['pengaduan.user']);
        
        $relatedStories = SuccessStory::where('kategori', $successStory->kategori)
            ->where('id', '!=', $successStory->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('success-stories.show', compact('successStory', 'relatedStories'));
    }

    // tampilkan form tambah success story
    public function create()
    {
        // hanya pengaduan milik user yg sudah selesai
        $pengaduanSelesai = Pengaduan::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->get();

        return view('success-stories.create', compact('pengaduanSelesai'));
    }

    // simpan success story
    public function store(Request $request)
    {
        $request->validate([
            'pengaduan_id' => 'required|exists:pengaduan,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'rating' => 'nullable|numeric|min:1|max:5',
        ]);

        $pengaduan = Pengaduan::findOrFail($request->pengaduan_id);

        // Pastikan pengaduan milik user yang login
        if ($pengaduan->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        // Pastikan status selesai
        if ($pengaduan->status !== 'selesai') {
            return redirect()->back()->with('error', 'Hanya pengaduan yang sudah selesai yang bisa dibuat success story.');
        }

        // hitung response time
        $responseTime = $pengaduan->ditanggapi_pada 
            ? $pengaduan->created_at->diffInDays($pengaduan->ditanggapi_pada)
            : $pengaduan->created_at->diffInDays(now());

        // mapping kategori ke icon + color
        $mapping = [
            'infrastruktur' => ['icon' => 'fas fa-road', 'color' => 'blue'],
            'lingkungan'    => ['icon' => 'fas fa-tint', 'color' => 'green'],
            'penerangan'    => ['icon' => 'fas fa-lightbulb', 'color' => 'amber'],
            'keamanan'      => ['icon' => 'fas fa-shield-alt', 'color' => 'red'],
            'kesehatan'     => ['icon' => 'fas fa-heartbeat', 'color' => 'pink'],
            'lainnya'       => ['icon' => 'fas fa-star', 'color' => 'purple'],
        ];

        $kategori = strtolower($pengaduan->kategori);
        $icon = $mapping[$kategori]['icon'] ?? 'fas fa-star';
        $color = $mapping[$kategori]['color'] ?? 'gray';

        SuccessStory::create([
            'pengaduan_id' => $pengaduan->id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $pengaduan->kategori,
            'lokasi' => $pengaduan->lokasi,
            'response_time_days' => $responseTime,
            'rating' => $request->rating ?? 5.0,
            'icon' => $icon,
            'color' => $color,
            'is_active' => false, // butuh approval admin
        ]);

        return redirect()->route('dashboard')->with('success', 'Success story berhasil dikirim! Menunggu persetujuan admin.');
    }
}