<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // Tentukan nama tabel secara eksplisit
    protected $table = 'pengaduan';

    protected $fillable = [
        'user_id',
        'judul',
        'institution_id', // Tambah ini
        'deskripsi',
        'kategori',
        'lokasi',
        'gambar',
        'status',
        'tanggapan',
        'ditanggapi_pada',
        'admin_id',
    ];

    protected $casts = [
        'ditanggapi_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

     public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    // app/Models/Pengaduan.php
public function successStory()
{
    return $this->hasOne(SuccessStory::class);
}

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'menunggu' => 'yellow',
            'diproses' => 'blue',
            'selesai' => 'green',
            'ditolak' => 'red',
            default => 'gray'
        };
    }
}