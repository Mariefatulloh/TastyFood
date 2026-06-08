<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    // SESUAIKAN DENGAN TABLE YANG ADA
    protected $fillable = [
        'title',
        'content',
        'image',
        'status',
        'published_at',
        // slug, excerpt, author, is_featured sudah dihapus
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Scope untuk berita yang published
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
