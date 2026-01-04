<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminInstitutionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $institutions = Institution::latest()->paginate(10);

        $stats = [
            'total' => Institution::count(),
            'active' => Institution::where('is_active', true)->count(),
            'inactive' => Institution::where('is_active', false)->count(),
            'total_responses' => Institution::sum('response_count'),
            'total_active_monthly' => Institution::sum('active_monthly'),
        ];

        return view('admin.institutions.index', compact('institutions', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisOptions = [
            'kementerian' => 'Kementerian',
            'lembaga' => 'Lembaga',
            'pemkab' => 'Pemerintah Kabupaten',
            'pemprov' => 'Pemerintah Provinsi',
        ];

        return view('admin.institutions.create', compact('jenisOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:kementerian,lembaga,pemkab,pemprov',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'response_count' => 'required|integer|min:0',
            'active_monthly' => 'required|integer|min:0',
            'total_instances' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('institutions', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        Institution::create($validated);

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Institusi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Institution $institution)
    {
        // Cek apakah sudah ada admin untuk institusi ini
        $hasAdmin = User::where('role', $institution->nama)->exists();
        $adminUser = $hasAdmin ? User::where('role', $institution->nama)->first() : null;

        return view('admin.institutions.show', compact('institution', 'hasAdmin', 'adminUser'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Institution $institution)
    {
        $jenisOptions = [
            'kementerian' => 'Kementerian',
            'lembaga' => 'Lembaga',
            'pemkab' => 'Pemerintah Kabupaten',
            'pemprov' => 'Pemerintah Provinsi',
        ];

        return view('admin.institutions.edit', compact('institution', 'jenisOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Institution $institution)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:kementerian,lembaga,pemkab,pemprov',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'response_count' => 'required|integer|min:0',
            'active_monthly' => 'required|integer|min:0',
            'total_instances' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($institution->logo) {
                Storage::disk('public')->delete($institution->logo);
            }
            $validated['logo'] = $request->file('logo')->store('institutions', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $institution->update($validated);

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Institusi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Institution $institution)
    {
        // Delete logo if exists
        if ($institution->logo) {
            Storage::disk('public')->delete($institution->logo);
        }

        $institution->delete();

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Institusi berhasil dihapus!');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(Institution $institution)
    {
        $institution->update([
            'is_active' => !$institution->is_active
        ]);

        $status = $institution->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return back()->with('success', "Institusi berhasil $status!");
    }

    /**
     * Buat akun admin untuk institusi
     */
    public function createAdminAccount(Institution $institution)
    {
        // Cek apakah sudah ada admin untuk institusi ini
        if (User::where('role', $institution->nama)->exists()) {
            return back()->with('error', 'Akun admin untuk institusi ini sudah ada!');
        }

        // Generate email berdasarkan nama institusi
        $email = $this->generateInstitutionEmail($institution->nama);
        $password = Str::random(10); // Password acak 10 karakter
        
        // Buat user admin institusi
        $user = User::create([
            'name' => 'Admin ' . $institution->nama,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $institution->nama, // Role = nama institusi
            'email_verified_at' => now(),
        ]);

        // Simpan credentials untuk ditampilkan
        session()->flash('admin_credentials', [
            'email' => $email,
            'password' => $password,
            'institution' => $institution->nama
        ]);

        return back()->with('success', 'Akun admin berhasil dibuat!');
    }

    /**
     * Reset password admin institusi
     */
    public function resetAdminPassword(Institution $institution)
    {
        $admin = User::where('role', $institution->nama)->first();
        
        if (!$admin) {
            return back()->with('error', 'Akun admin tidak ditemukan!');
        }

        $newPassword = Str::random(10);
        $admin->password = Hash::make($newPassword);
        $admin->save();

        session()->flash('admin_credentials', [
            'email' => $admin->email,
            'password' => $newPassword,
            'institution' => $institution->nama
        ]);

        return back()->with('success', 'Password berhasil direset!');
    }

    /**
     * Hapus akun admin institusi
     */
    public function deleteAdminAccount(Institution $institution)
    {
        $admin = User::where('role', $institution->nama)->first();
        
        if (!$admin) {
            return back()->with('error', 'Akun admin tidak ditemukan!');
        }

        $admin->delete();

        return back()->with('success', 'Akun admin berhasil dihapus!');
    }

    /**
     * Generate email untuk institusi
     */
    private function generateInstitutionEmail($institutionName)
    {
        // Buat slug dari nama institusi
        $slug = strtolower(preg_replace('/[^A-Za-z0-9]/', '-', $institutionName));
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Coba beberapa format
        $formats = [
            "admin@{$slug}.go.id",
            "administrator@{$slug}.go.id",
            "admin@{$slug}.com",
            "admin@{$slug}.id",
        ];
        
        foreach ($formats as $email) {
            if (!User::where('email', $email)->exists()) {
                return $email;
            }
        }
        
        // Jika semua sudah ada, tambahkan angka
        $counter = 1;
        while ($counter < 100) {
            $email = "admin{$counter}@{$slug}.go.id";
            if (!User::where('email', $email)->exists()) {
                return $email;
            }
            $counter++;
        }
        
        // Fallback dengan timestamp
        return "admin-" . time() . "@{$slug}.go.id";
    }
}