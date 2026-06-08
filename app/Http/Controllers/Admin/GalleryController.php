<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Judul gambar wajib diisi',
            'image.required' => 'Gambar wajib diunggah',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        try {
            if ($request->hasFile('image')) {
                $image = $request->file('image');

                // Generate unique filename
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                // Path untuk menyimpan di public/storage/galeri
                $destinationPath = public_path('storage/galeri');

                // Pastikan folder ada
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                // Pindahkan file ke public/storage/galeri
                $image->move($destinationPath, $imageName);

                // Create gallery
                $gallery = Gallery::create([
                    'title' => $validated['title'],
                    'image' => $imageName,
                    'is_active' => true
                ]);

                return redirect()->route('admin.gallery')->with('success', 'Gambar galeri berhasil ditambahkan!');

            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal mengunggah gambar. Silakan coba lagi.');
            }

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $gallery = Gallery::findOrFail($id);
            $gallery->title = $validated['title'];

            if ($request->hasFile('image')) {
                // Delete old image if exists
                $oldImagePath = public_path('storage/galeri/' . $gallery->image);
                if ($gallery->image && File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }

                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                // Path untuk menyimpan di public/storage/galeri
                $destinationPath = public_path('storage/galeri');

                // Pindahkan file ke public/storage/galeri
                $image->move($destinationPath, $imageName);
                $gallery->image = $imageName;
            }

            $gallery->save();

            return redirect()->route('admin.gallery')->with('success', 'Gambar galeri berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);

            // Delete image if exists
            $imagePath = public_path('storage/galeri/' . $gallery->image);
            if ($gallery->image && File::exists($imagePath)) {
                File::delete($imagePath);
            }

            $gallery->delete();

            return redirect()->route('admin.gallery')->with('success', 'Gambar galeri berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
