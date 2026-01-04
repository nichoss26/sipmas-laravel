<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuccessStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengaduan_id',
        'judul',
        'deskripsi',
        'kategori',
        'lokasi',
        'response_time_days',
        'rating',
        'icon',
        'color',
        'is_active'
    ];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function getBackgroundColorAttribute()
    {
        return match($this->color) {
            'blue' => 'bg-blue-500',
            'green' => 'bg-green-500',
            'purple' => 'bg-purple-500',
            'amber' => 'bg-amber-500',
            default => 'bg-blue-500'
        };
    }

    public function getIconClassAttribute()
    {
        return "fas fa-{$this->icon}";
    }
}