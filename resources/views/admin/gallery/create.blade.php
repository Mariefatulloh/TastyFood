@extends('layouts.admin')

@section('title', 'Tambah Gambar Galeri')

@section('content')
<div style="margin-bottom: 15px;">
    <h2>Tambah Gambar Galeri</h2>
    <p style="color: #666;">Tambah gambar baru ke galeri website</p>
</div>

<div style="border: 1px solid #ccc; padding: 15px;">
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display: flex; flex-direction: column; gap: 10px;">

            <div>
                <label for="title">Judul Gambar *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required style="width: 100%; padding: 5px; border: 1px solid #999;">
                @error('title')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="image">Gambar *</label>
                <input type="file" id="image" name="image" required style="width: 100%; padding: 5px; border: 1px solid #999; background: #fff;" accept="image/*">
                @error('image')<p style="color: red; font-size: 0.9em;">{{ $message }}</p>@enderror
                <small style="color: #666;">Format: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 10px; border-top: 1px solid #eee;">
                <a href="{{ route('admin.gallery') }}" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none;">Batal</a>
                <button type="submit" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">Simpan Gambar</button>
            </div>
        </div>
    </form>
</div>
@endsection
