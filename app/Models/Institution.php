<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis',
        'logo',
        'is_active',
        'response_count',
        'active_monthly',
        'total_instances'
    ];

    public function getJenisLabelAttribute()
    {
        return match($this->jenis) {
            'kementerian' => 'Kementerian',
            'lembaga' => 'Lembaga',
            'pemkab' => 'Pemkab',
            'pemprov' => 'Pemprov',
            default => $this->jenis
        };
    }

    public function getSubtitleAttribute()
    {
        return match($this->jenis) {
            'kementerian' => 'Terhubung',
            'lembaga' => 'Badan Negara',
            'pemkab' => 'Kabupaten',
            'pemprov' => 'Provinsi',
            default => ''
        };
    }
}