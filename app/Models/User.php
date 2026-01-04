<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'avatar',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    

    /**
     * Cek apakah user adalah admin institusi
     * Role bukan 'admin' dan bukan 'user' berarti institusi
     */
    public function isInstitutionAdmin()
    {
        return !in_array($this->role, ['admin', 'user']);
    }

    /**
     * Get institution name dari role
     */
    public function getInstitutionNameAttribute()
    {
        if ($this->isInstitutionAdmin()) {
            return $this->role;
        }
        return null;
    }

    /**
     * Generate email untuk institusi
     */
    public static function generateInstitutionEmail($institutionName)
    {
        // Buat slug dari nama institusi
        $slug = strtolower(preg_replace('/[^A-Za-z0-9]/', '-', $institutionName));
        $slug = preg_replace('/-+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Coba format standar
        $email = "admin@{$slug}.go.id";
        
        // Cek apakah email sudah ada
        $counter = 1;
        $baseEmail = $email;
        
        while (self::where('email', $email)->exists()) {
            $email = "admin{$counter}@{$slug}.go.id";
            $counter++;
            
            if ($counter > 50) {
                // Fallback dengan timestamp
                $email = "admin-" . time() . "@{$slug}.go.id";
                break;
            }
        }
        
        return $email;
    }

    /**
     * Cek apakah sudah ada admin untuk institusi tertentu
     */
    public static function hasAdminForInstitution($institutionName)
    {
        return self::where('role', $institutionName)->exists();
    }

    /**
     * Get admin untuk institusi tertentu
     */
    public static function getAdminForInstitution($institutionName)
    {
        return self::where('role', $institutionName)->first();
    }

    /**
     * Get semua admin institusi
     */
    public static function getAllInstitutionAdmins()
    {
        return self::whereNotIn('role', ['admin', 'user'])->get();
    }

    /**
     * Scope untuk admin institusi
     */
    public function scopeInstitutionAdmins($query)
    {
        return $query->whereNotIn('role', ['admin', 'user']);
    }
}