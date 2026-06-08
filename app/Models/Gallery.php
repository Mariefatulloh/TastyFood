<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    // SESUAIKAN DENGAN KOLOM YANG ADA DI DATABASE ANDA
    protected $fillable = [
        'title',
        'image',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope untuk galeri yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
