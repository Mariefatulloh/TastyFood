<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        // Ambil gambar untuk carousel (5 gambar terbaru yang aktif)
        $carouselImages = Gallery::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        // Ambil semua gambar aktif untuk gallery grid
        $galleryImages = Gallery::where('is_active', true)
            ->latest()
            ->get();

        return view('gallery.index', compact('carouselImages', 'galleryImages'));
    }
}
