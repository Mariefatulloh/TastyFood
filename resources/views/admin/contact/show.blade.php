@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<h1>Detail Pesan</h1>

<hr style="margin:10px 0;">

@if(session('success'))
<div style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;padding:8px;margin-bottom:10px;">{{ session('success') }}</div>
@endif

<div style="border:1px solid #ccc;padding:10px;margin-bottom:15px;display:flex;flex-direction:column;gap:5px;">
    <div style="display:flex;justify-content:space-between;">
        <strong style="font-size:1.1em;">Subjek: {{ $message->subject }}</strong>
        <small style="color:#666;">{{ $message->created_at->format('d/m/Y H:i') }}</small>
    </div>
    <strong>Dari:</strong> {{ $message->name }} ({{ $message->email }})
    @if($message->phone)
    <strong>Telepon:</strong> {{ $message->phone }}
    @endif
</div>

<div style="border:1px solid #ccc;padding:10px;margin-bottom:15px;">
    <strong style="display:block;margin-bottom:5px;">Isi Pesan:</strong>
    <div style="white-space:pre-line;padding:5px;background:#f9f9f9;border:1px solid #eee;">
        {{ $message->message }}
    </div>
</div>

<div style="display:flex;gap:10px;">
    <a href="{{ route('admin.contact') }}" style="padding:5px 15px;background:#6c757d;color:white;text-decoration:none;">
        ← Kembali
    </a>
    <form action="{{ route('admin.contact.destroy', $message->id) }}" method="POST">
        @csrf @method('DELETE')
        <button type="submit" onclick="return confirm('Hapus pesan ini?')"
                style="padding:5px 15px;background:#dc3545;color:white;border:none;cursor:pointer;">
            Hapus
        </button>
    </form>
</div>
@endsection
