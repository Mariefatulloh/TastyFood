<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        Log::info('=== NEWS STORE START ===');
        Log::info('Request Data:', $request->all());

        // Validasi SEDERHANA
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Upload gambar
            $imageName = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = 'news_' . time() . '.' . $image->getClientOriginalExtension();

                // Simpan di public/storage/news
                $uploadPath = public_path('storage/news');

                // Pastikan folder ada
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                    Log::info('Created directory: ' . $uploadPath);
                }

                // Pindahkan file
                $image->move($uploadPath, $imageName);
                Log::info('Image saved: ' . $imageName);
            }

            // Create news - HANYA KOLOM YANG ADA
            News::create([
                'title' => $request->title,
                'content' => $request->content,
                'image' => $imageName,
                'status' => 'published',
                'published_at' => now(),
                // slug, excerpt, author TIDAK DIMASUKKAN
            ]);

            Log::info('News created successfully');

            return redirect()->route('admin.news')->with('success', 'Berita berhasil ditambahkan!');

        } catch (\Exception $e) {
            Log::error('ERROR in store: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());

            return back()
                ->withInput()
                ->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        Log::info('=== NEWS UPDATE START ===');
        Log::info('News ID: ' . $id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $news = News::findOrFail($id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($news->image && file_exists(public_path('storage/news/' . $news->image))) {
                    unlink(public_path('storage/news/' . $news->image));
                }

                $image = $request->file('image');
                $imageName = 'news_' . time() . '.' . $image->getClientOriginalExtension();

                // Simpan gambar baru
                $image->move(public_path('storage/news'), $imageName);
                $news->image = $imageName;
            }

            // Update data - HANYA KOLOM YANG ADA
            $news->title = $request->title;
            $news->content = $request->content;
            $news->save();

            Log::info('News updated successfully');

            return redirect()->route('admin.news')->with('success', 'Berita berhasil diperbarui!');

        } catch (\Exception $e) {
            Log::error('ERROR in update: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $news = News::findOrFail($id);

            // Hapus gambar jika ada
            if ($news->image && file_exists(public_path('storage/news/' . $news->image))) {
                unlink(public_path('storage/news/' . $news->image));
            }

            $news->delete();

            return redirect()->route('admin.news')->with('success', 'Berita berhasil dihapus!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}
