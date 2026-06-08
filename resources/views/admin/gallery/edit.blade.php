@extends('layouts.admin')

@section('title', 'Edit Gambar Galeri')

@section('content')
<div style="margin-bottom: 15px;">
    <h2>Edit Gambar Galeri</h2>
    <p style="color: #666;">Edit gambar yang sudah ada di galeri</p>
</div>

<div style="border: 1px solid #ccc; padding: 15px;">
    <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div style="display: flex; flex-direction: column; gap: 10px;">

            <div>
                <label for="title">Judul Gambar *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}" required style="width: 100%; padding: 5px; border: 1px solid #999;">
                @error('title')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image">Gambar</label>

                @if($gallery->image)
                <div style="margin-bottom: 5px;">
                    <img src="{{ asset('storage/galeri/' . $gallery->image) }}" alt="{{ $gallery->title }}" style="width: 60px; height: 60px; object-fit: cover; display: block;">
                    <small style="color: #666;">Gambar saat ini</small>
                </div>
                @endif

                <input type="file" id="image" name="image" style="width: 100%; padding: 5px; border: 1px solid #999; background: #fff;" accept="image/*">
                @error('image')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
                <small style="color: #666;">Format: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
            </div>

            <!-- HAPUS BAGIAN INI -->
            {{-- <div style="display: flex; align-items: center; gap: 5px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ $gallery->is_active ? 'checked' : '' }}>
                <label for="is_active">Aktif (tampilkan di galeri publik)</label>
            </div> --}}

            <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                <a href="{{ route('admin.gallery') }}" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none;">Batal</a>
                <button type="submit" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">Update Gambar</button>
            </div>
        </div>
    </form>
</div>
@endsection
