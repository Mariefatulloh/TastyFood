@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <h1>Pesan Masuk</h1>
    <a href="{{ route('admin.location.edit') }}" style="padding:5px 10px;background:#ff6600;color:white;text-decoration:none;">Edit Lokasi</a>
</div>

<hr style="margin-bottom:10px;">

@if(session('success'))
<div style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;padding:8px;margin-bottom:10px;">{{ session('success') }}</div>
@endif

@if($messages->count() > 0)
<div style="overflow-x:auto;margin-bottom:10px;">
    <table style="width:100%;border:1px solid #ccc;border-collapse:collapse;font-size:0.9em;">
        <thead style="background:#f2f2f2;">
            <tr>
                <th style="padding:8px;text-align:left;border-bottom:1px solid #ccc;">Pengirim</th>
                <th style="padding:8px;text-align:left;border-bottom:1px solid #ccc;">Subjek & Isi</th>
                <th style="padding:8px;text-align:left;border-bottom:1px solid #ccc;">Tanggal</th>
                <th style="padding:8px;text-align:left;border-bottom:1px solid #ccc;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($messages as $message)
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:8px;vertical-align:top;border-right:1px solid #eee;">
                    <strong style="display:block;">{{ $message->name }}</strong>
                    <small style="color:#666;">{{ $message->email }}</small>
                </td>
                <td style="padding:8px;vertical-align:top;border-right:1px solid #eee;">
                    <strong style="display:block;">{{ $message->subject }}</strong>
                    <small style="color:#666;">{{ Str::limit($message->message, 40) }}</small>
                </td>
                <td style="padding:8px;vertical-align:top;border-right:1px solid #eee;">
                    <small style="color:#666;">{{ $message->created_at->format('d/m H:i') }}</small>
                </td>
                <td style="padding:8px;vertical-align:top;">
                    <div style="display:flex;gap:5px;">
                        <a href="{{ route('admin.contact.show', $message->id) }}" style="color:blue;text-decoration:none;">Lihat</a>
                        <form action="{{ route('admin.contact.destroy', $message->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" style="color:red;background:none;border:none;padding:0;cursor:pointer;" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@else
<div style="border:1px solid #ccc;padding:15px;text-align:center;background:#fff;">
    <h3 style="margin-bottom:5px;">Tidak ada pesan</h3>
    <p style="color:#666;">Belum ada pesan yang masuk dari pengunjung.</p>
</div>
@endif
@endsection
