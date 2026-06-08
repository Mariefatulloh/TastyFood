@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
<div style="margin-bottom: 15px;">
    <h2>Edit Berita</h2>
    <p style="color: #666;">Edit berita yang sudah ada</p>
</div>

<div style="border: 1px solid #ccc; padding: 15px;">
    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display: flex; flex-direction: column; gap: 10px;">

            <div>
                <label for="title">Judul Berita *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" required style="width: 100%; padding: 5px; border: 1px solid #999;">
                @error('title')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image">Gambar</label>

                @if($news->image)
                <div style="margin-bottom: 5px;">
                    <img src="{{ asset('storage/news/' . $news->image) }}" alt="{{ $news->title }}" style="width: 60px; height: 60px; object-fit: cover; display: block;">
                    <small style="color: #666;">Gambar saat ini</small>
                </div>
                @endif

                <input type="file" id="image" name="image" style="width: 100%; padding: 5px; border: 1px solid #999; background: #fff;" accept="image/*">
                @error('image')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
                <small style="color: #666;">Biarkan kosong jika tidak ingin mengganti gambar</small>
            </div>

            <div>
                <label for="content">Konten Berita *</label>
                <textarea id="content" name="content" rows="8" required style="width: 100%; padding: 5px; border: 1px solid #999;">{{ old('content', $news->content) }}</textarea>
                @error('content')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                <a href="{{ route('admin.news') }}" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none;">Batal</a>
                <button type="submit" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">Update Berita</button>
            </div>
        </div>
    </form>
</div>
@endsection
