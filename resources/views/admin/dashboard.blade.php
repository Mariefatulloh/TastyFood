@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2>Dashboard</h2>

<!-- Stats -->
<div style="border:1px solid #ccc;margin-bottom:10px;">
    <table style="width:100%;">
        <tr>
            <td style="padding:5px;text-align:center;"><strong>{{ $stats['total_news'] }}</strong><br>Berita</td>
            <td style="padding:5px;text-align:center;"><strong>{{ $stats['total_galleries'] }}</strong><br>Galeri</td>
            <td style="padding:5px;text-align:center;"><strong>{{ $stats['total_contacts'] }}</strong><br>Pesan</td>
            <td style="padding:5px;text-align:center;"><strong>{{ $stats['total_users'] }}</strong><br>User</td>
        </tr>
    </table>
</div>

<!-- Content -->
<div style="display:flex;gap:8px;margin-bottom:10px;">
    <div style="flex:1;border:1px solid #ccc;padding:5px;">
        <strong>Berita Terbaru</strong>
        @foreach($latestNews as $news)
        <div style="border-bottom:1px solid #ccc;padding:3px 0;font-size:.9em;">
            <div>{{ Str::limit($news->title, 25) }}</div>
            <div style="color:#666;font-size:.8em;">{{ $news->created_at->format('d/m') }}</div>
        </div>
        @endforeach
    </div>

    <div style="flex:1;border:1px solid #ccc;padding:5px;">
        <strong>Pesan Terbaru</strong>
        @foreach($latestMessages as $message)
        <div style="border-bottom:1px solid #ccc;padding:3px 0;font-size:.9em;">
            <div>{{ $message->name }}</div>
            <div style="color:#666;font-size:.8em;">{{ Str::limit($message->subject, 20) }}</div>
        </div>
        @endforeach
    </div>
</div>

<!-- Actions -->
<div style="border:1px solid #ccc;padding:5px;">
    <strong>Menu</strong>
    <div style="display:flex;gap:5px;margin-top:3px;">
        <a href="{{ route('admin.news.create') }}" style="background:blue;color:white;padding:4px 8px;text-decoration:none;font-size:.8em;">+ Berita</a>
        <a href="{{ route('admin.gallery.create') }}" style="background:green;color:white;padding:4px 8px;text-decoration:none;font-size:.8em;">+ Galeri</a>
        <a href="{{ route('admin.news') }}" style="background:purple;color:white;padding:4px 8px;text-decoration:none;font-size:.8em;">Berita</a>
        <a href="{{ route('admin.contact') }}" style="background:yellow;color:black;padding:4px 8px;text-decoration:none;font-size:.8em;">Pesan</a>
    </div>
</div>
@endsection
