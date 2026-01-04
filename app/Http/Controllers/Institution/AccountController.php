<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    /**
     * Get institution based on user's role
     */
    private function getInstitution()
    {
        $user = Auth::user();
        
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
     * Show account settings page
     */
    public function settings()
    {
        $institution = $this->getInstitution();
        $user = Auth::user();
        
        return view('institution.account.settings', compact('institution', 'user'));
    }

    /**
     * Update account information
     */
    /**
 * Update account information
 */
public function updateAccount(Request $request)
{
    $user = Auth::user();
    $institution = $this->getInstitution();
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        'current_password' => ['nullable', 'required_with:password', function ($attribute, $value, $fail) use ($user) {
            if ($value && !Hash::check($value, $user->password)) {
                $fail('Password saat ini tidak valid.');
            }
        }],
        'password' => 'nullable|min:8|confirmed|different:current_password',
    ], [
        'password.different' => 'Password baru harus berbeda dengan password saat ini.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);
    
    $user->name = $request->name;
    $user->email = $request->email;
    
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    
    $user->save();
    
    return redirect()->route('institution.account.settings')
        ->with('success', 'Informasi akun berhasil diperbarui.');
}

    /**
     * Update institution information
     */
    public function updateInstitution(Request $request)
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
            // Delete old logo if exists
            if ($institution->logo && Storage::disk('public')->exists($institution->logo)) {
                Storage::disk('public')->delete($institution->logo);
            }
            
            $path = $request->file('logo')->store('institutions', 'public');
            $institution->logo = $path;
        } elseif ($request->has('remove_logo')) {
            // Remove existing logo
            if ($institution->logo && Storage::disk('public')->exists($institution->logo)) {
                Storage::disk('public')->delete($institution->logo);
            }
            $institution->logo = null;
        }
        
        // Update institution fields
        $institution->nama = $request->nama;
        $institution->jenis = $request->jenis;
        $institution->is_active = $request->has('is_active');
        $institution->deskripsi = $request->deskripsi;
        $institution->email = $request->email;
        $institution->telepon = $request->telepon;
        $institution->alamat = $request->alamat;
        
        $institution->save();
        
        return redirect()->route('institution.account.settings')
            ->with('success', 'Informasi institusi berhasil diperbarui.');
    }

    /**
     * Show security settings
     */
    public function security()
    {
        $institution = $this->getInstitution();
        $user = Auth::user();
        
        return view('institution.account.security', compact('institution', 'user'));
    }

    /**
     * Update security settings (change password)
     */
    /**
 * Update security settings (change password)
 */
public function updateSecurity(Request $request)
{
    $user = Auth::user();
    
    $request->validate([
        'current_password' => ['required', function ($attribute, $value, $fail) use ($user) {
            if (!Hash::check($value, $user->password)) {
                $fail('Password saat ini tidak valid.');
            }
        }],
        'password' => 'required|min:8|confirmed|different:current_password',
    ], [
        'password.different' => 'Password baru harus berbeda dengan password saat ini.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);
    
    $user->password = Hash::make($request->password);
    $user->save();
    
    // Optionally logout other devices
    if ($request->has('logout_others')) {
        Auth::logoutOtherDevices($request->password);
    }
    
    return redirect()->route('institution.account.security')
        ->with('success', 'Password berhasil diperbarui.');
}
}