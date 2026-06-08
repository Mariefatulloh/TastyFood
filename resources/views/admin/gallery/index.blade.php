@extends('layouts.admin')

@section('title', 'Management Galeri')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <h1>Management Galeri</h1>
    <a href="{{ route('admin.gallery.create') }}" style="padding:5px 10px;background:#007bff;color:white;text-decoration:none;">+ Gambar</a>
</div>

<hr style="margin-bottom:10px;">

@if(session('success'))<div style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;padding:8px;margin-bottom:10px;">{{ session('success') }}</div>@endif
@if(session('error'))<div style="background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;padding:8px;margin-bottom:10px;">{{ session('error') }}</div>@endif

<div style="overflow-x:auto;">
    <table style="width:100%;border:1px solid #ccc;border-collapse:collapse;font-size:0.9em;">
        <thead style="background:#f2f2f2;">
            <tr>
                <th style="padding:8px;text-align:left;border:1px solid #ccc;">Gambar</th>
                <th style="padding:8px;text-align:left;border:1px solid #ccc;">Judul</th>
                <th style="padding:8px;text-align:left;border:1px solid #ccc;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleries as $item)
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:8px;vertical-align:top;border-right:1px solid #eee;">
                    @if($item->image)
                        <img src="{{ asset('storage/galeri/' . $item->image) }}"
                             alt="{{ $item->title }}"
                             style="width:60px;height:60px;object-fit:cover;border:1px solid #ddd;">
                    @else
                        <div style="width:60px;height:60px;background:#eee;display:flex;align-items:center;justify-content:center;">
                            <span style="color:#666;">No Image</span>
                        </div>
                    @endif
                </td>
                <td style="padding:8px;vertical-align:top;border-right:1px solid #eee;">
                    <strong style="display:block;">{{ $item->title }}</strong>
                    <small style="color:#666;font-size:0.8em;">{{ $item->created_at->format('d/m/Y') }}</small>
                </td>
                <td style="padding:8px;vertical-align:top;">
                    <div style="display:flex;gap:5px;">
                        <a href="{{ route('admin.gallery.edit', $item->id) }}" style="color:blue;text-decoration:none;">Edit</a>
                        <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" style="color:red;background:none;border:none;padding:0;cursor:pointer;" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="padding:15px;text-align:center;color:#666;">
                    Belum ada gambar galeri.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:10px;color:#666;font-size:.8em;">
    <span>Menampilkan {{ $galleries->count() }} gambar</span>
</div>
@endsection
