<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminSuccessStoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $successStories = SuccessStory::with('pengaduan.user')
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => SuccessStory::count(),
            'active' => SuccessStory::where('is_active', true)->count(),
            'inactive' => SuccessStory::where('is_active', false)->count(),
            'average_rating' => SuccessStory::where('is_active', true)->avg('rating') ?? 0,
        ];

        return view('admin.success-stories.index', compact('successStories', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pengaduans = Pengaduan::where('status', 'selesai')
            ->whereDoesntHave('successStory')
            ->with('user')
            ->get();
        
        $colors = [
            'blue' => 'Biru',
            'green' => 'Hijau', 
            'yellow' => 'Kuning',
            'red' => 'Merah',
            'purple' => 'Ungu',
            'indigo' => 'Indigo',
        ];

        $icons = [
            'fa-road' => 'Jalan',
            'fa-tint' => 'Air',
            'fa-shield-alt' => 'Keamanan',
            'fa-heart' => 'Kesehatan',
            'fa-tree' => 'Lingkungan',
            'fa-building' => 'Infrastruktur',
            'fa-star' => 'Bintang',
            'fa-trophy' => 'Piala',
            'fa-medal' => 'Medali',
            'fa-award' => 'Penghargaan',
        ];

        return view('admin.success-stories.create', compact('pengaduans', 'colors', 'icons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengaduan_id' => 'required|exists:pengaduan,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'response_time_days' => 'required|integer|min:1',
            'rating' => 'required|numeric|min:1|max:5',
            'icon' => 'required|string',
            'color' => 'required|string',
            'is_active' => 'sometimes|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        SuccessStory::create($validated);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuccessStory $successStory)
    {
        $successStory->load('pengaduan.user');
        
        return view('admin.success-stories.show', compact('successStory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuccessStory $successStory)
    {
        $pengaduans = Pengaduan::where('status', 'selesai')
            ->where(function($query) use ($successStory) {
                $query->whereDoesntHave('successStory')
                      ->orWhere('id', $successStory->pengaduan_id);
            })
            ->with('user')
            ->get();
        
        $colors = [
            'blue' => 'Biru',
            'green' => 'Hijau',
            'yellow' => 'Kuning', 
            'red' => 'Merah',
            'purple' => 'Ungu',
            'indigo' => 'Indigo',
        ];

        $icons = [
            'fa-road' => 'Jalan',
            'fa-tint' => 'Air',
            'fa-shield-alt' => 'Keamanan',
            'fa-heart' => 'Kesehatan',
            'fa-tree' => 'Lingkungan',
            'fa-building' => 'Infrastruktur',
            'fa-star' => 'Bintang',
            'fa-trophy' => 'Piala',
            'fa-medal' => 'Medali',
            'fa-award' => 'Penghargaan',
        ];

        return view('admin.success-stories.edit', compact('successStory', 'pengaduans', 'colors', 'icons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuccessStory $successStory)
    {
        $validated = $request->validate([
            'pengaduan_id' => 'required|exists:pengaduan,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'response_time_days' => 'required|integer|min:1',
            'rating' => 'required|numeric|min:1|max:5',
            'icon' => 'required|string',
            'color' => 'required|string',
            'is_active' => 'sometimes|boolean'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $successStory->update($validated);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuccessStory $successStory)
    {
        $successStory->delete();

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story berhasil dihapus!');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(SuccessStory $successStory)
    {
        $successStory->update([
            'is_active' => !$successStory->is_active
        ]);

        $status = $successStory->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return back()->with('success', "Success story berhasil $status!");
    }
}