<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Pengaduan::with('user');

        // Search
        if ($q = $request->query('q')) {
            $query->where(function($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                      ->orWhere('deskripsi', 'like', "%{$q}%")
                      ->orWhere('lokasi', 'like', "%{$q}%");
            });
        }

        // Filter by status
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        // Filter by kategori
        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        $pengaduans = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total' => Pengaduan::count(),
            'menunggu' => Pengaduan::where('status', 'menunggu')->count(),
            'diproses' => Pengaduan::where('status', 'diproses')->count(),
            'selesai' => Pengaduan::where('status', 'selesai')->count(),
            'ditolak' => Pengaduan::where('status', 'ditolak')->count(),
        ];

        return view('admin.pengaduan.index', compact('pengaduans', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Untuk admin biasanya tidak membuat pengaduan, tapi bisa ditambahkan jika perlu
        return redirect()->route('admin.pengaduan.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Untuk admin biasanya tidak membuat pengaduan
        return redirect()->route('admin.pengaduan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengaduan $pengaduan)
    {
        $pengaduan->load('user', 'admin');
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengaduan $pengaduan)
    {
        $pengaduan->load('user');
        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori' => 'required|in:infrastruktur,lingkungan,keamanan,kesehatan,lainnya',
            'lokasi' => 'required|string|max:255',
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
        ]);

        $pengaduan->update($request->all());

        return redirect()->route('admin.pengaduan.show', $pengaduan)
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengaduan $pengaduan)
    {
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    /**
     * Update status pengaduan
     */
    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak'
        ]);

        $pengaduan->status = $request->status;

        if ($request->status === 'selesai') {
            $pengaduan->ditanggapi_pada = now();
            $pengaduan->admin_id = Auth::id();
        }

        $pengaduan->save();

        return redirect()->back()->with('success', 'Status pengaduan berhasil diupdate.');
    }

    public function markComplete(Pengaduan $pengaduan)
{
    $pengaduan->update([
        'status' => 'selesai',
        'ditanggapi_pada' => now(),
        'admin_id' => Auth::id()
    ]);

    return redirect()->back()->with('success', 'Pengaduan berhasil ditandai selesai.');
}


    /**
     * Berikan tanggapan pada pengaduan
     */
    public function respond(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'tanggapan' => 'required|string',
        ]);

        $pengaduan->update([
    'tanggapan' => $request->tanggapan,
    'ditanggapi_pada' => now(),
    'admin_id' => Auth::id(),
]);


        return redirect()->back()->with('success', 'Tanggapan berhasil disimpan.');
    }
}