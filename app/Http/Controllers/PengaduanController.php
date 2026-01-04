<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Institution; // Tambah ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::with(['user', 'admin', 'institution']) // Tambah institution
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(3);

        $stats = [
            'total' => Pengaduan::where('user_id', $user->id)->count(),
            'menunggu' => Pengaduan::where('user_id', $user->id)->where('status', 'menunggu')->count(),
            'diproses' => Pengaduan::where('user_id', $user->id)->where('status', 'diproses')->count(),
            'selesai' => Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count(),
            'ditolak' => Pengaduan::where('user_id', $user->id)->where('status', 'ditolak')->count(),
        ];

        return view('pengaduan.index', compact('pengaduan', 'stats'));
    }

    public function create()
    {
        $kategori = [
            'infrastruktur' => '🏗️ Infrastruktur',
            'lingkungan' => '🌳 Lingkungan',
            'keamanan' => '🛡️ Keamanan',
            'kesehatan' => '🏥 Kesehatan',
            'lainnya' => '📋 Lainnya'
        ];

        // Ambil data institusi aktif untuk dropdown
        $institutions = Institution::where('is_active', true)
            ->orderBy('jenis')
            ->orderBy('nama')
            ->get()
            ->groupBy('jenis'); // Group by jenis untuk optgroup

        return view('pengaduan.create', compact('kategori', 'institutions'));
    }

    public function store(Request $request)
    {
        $validator = $this->validatePengaduan($request);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Terjadi kesalahan dalam membuat pengaduan.');
        }

        try {
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                $gambarPath = $this->storeImage($request->file('gambar'));
            }

            $pengaduan = Pengaduan::create([
                'user_id' => Auth::id(),
                'institution_id' => $request->institution_id, // Tambah ini
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'kategori' => $request->kategori,
                'lokasi' => $request->lokasi,
                'gambar' => $gambarPath,
                'status' => 'menunggu',
            ]);

            // Simpan notifikasi atau trigger event di sini nanti

            return redirect()->route('pengaduan.show', $pengaduan->id)
                ->with('success', 'Pengaduan berhasil dibuat! Status: Menunggu verifikasi.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with(['user', 'admin', 'institution']) // Tambah institution
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $timeline = $this->generateTimeline($pengaduan);

        return view('pengaduan.show', compact('pengaduan', 'timeline'));
    }

    private function validatePengaduan(Request $request)
    {
        return validator($request->all(), [
            'judul' => 'required|string|max:255|min:10',
            'deskripsi' => 'required|string|min:20|max:2000',
            'kategori' => 'required|in:infrastruktur,lingkungan,keamanan,kesehatan,lainnya',
            'lokasi' => 'required|string|max:500',
            'institution_id' => 'required|exists:institutions,id', // Validasi institution
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // 5MB
            'gambar.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ], [
            'judul.min' => 'Judul minimal 10 karakter',
            'deskripsi.min' => 'Deskripsi minimal 20 karakter',
            'institution_id.required' => 'Pilih instansi tujuan',
            'institution_id.exists' => 'Instansi yang dipilih tidak valid',
            'gambar.max' => 'Ukuran gambar maksimal 5MB',
        ]);
    }

    private function storeImage($file)
    {
        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('pengaduan', $filename, 'public');
    }

    private function generateTimeline($pengaduan)
    {
        $timeline = [
            [
                'status' => 'Dibuat',
                'description' => 'Pengaduan berhasil dibuat',
                'icon' => 'plus-circle',
                'color' => 'blue',
                'time' => $pengaduan->created_at,
                'completed' => true
            ]
        ];

        if ($pengaduan->status !== 'menunggu') {
            $timeline[] = [
                'status' => 'Terverifikasi',
                'description' => 'Pengaduan diverifikasi dan diteruskan ke ' . ($pengaduan->institution->nama ?? 'instansi terkait'),
                'icon' => 'check-circle',
                'color' => 'green',
                'time' => $pengaduan->updated_at,
                'completed' => true
            ];
        }

        if ($pengaduan->status === 'diproses') {
            $timeline[] = [
                'status' => 'Diproses',
                'description' => 'Sedang dalam penanganan ' . ($pengaduan->institution->nama ?? 'instansi terkait'),
                'icon' => 'sync',
                'color' => 'yellow',
                'time' => null,
                'completed' => true
            ];
        }

        if ($pengaduan->status === 'selesai') {
            $timeline[] = [
                'status' => 'Selesai',
                'description' => 'Pengaduan telah diselesaikan oleh ' . ($pengaduan->institution->nama ?? 'instansi terkait'),
                'icon' => 'check-double',
                'color' => 'green',
                'time' => $pengaduan->ditanggapi_pada,
                'completed' => true
            ];
        }

        if ($pengaduan->status === 'ditolak') {
            $timeline[] = [
                'status' => 'Ditolak',
                'description' => 'Pengaduan tidak dapat diproses oleh ' . ($pengaduan->institution->nama ?? 'instansi terkait'),
                'icon' => 'times-circle',
                'color' => 'red',
                'time' => $pengaduan->ditanggapi_pada,
                'completed' => true
            ];
        }

        return $timeline;
    }
}