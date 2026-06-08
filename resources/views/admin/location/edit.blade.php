@extends('layouts.admin')

@section('title', 'Edit Lokasi Toko')

@section('content')

<div style="margin-bottom:15px;">
    <h2>Edit Lokasi Toko</h2>
    <p style="color:#666;">Kelola informasi lokasi dan kontak toko</p>
</div>

<hr style="margin-bottom:15px;">

@if(session('success'))
<div style="background:#d4edda;color:#155724;border:1px solid #c3e6cb;padding:10px;margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

<div style="border:1px solid #ccc;background:#fff;">
<form action="{{ route('admin.location.update') }}" method="POST">
@csrf
@method('PUT')

<div style="padding:15px;display:flex;flex-direction:column;gap:15px;">

    <div>
        <h3 style="font-size:1.1em;font-weight:bold;margin-bottom:10px;">Google Maps</h3>

        <label for="google_maps_embed" style="font-weight:bold;">
            Kode Embed Google Maps *
        </label>

        <textarea
            id="google_maps_embed"
            name="google_maps_embed"
            rows="6"
            required
            style="width:100%;padding:8px;border:1px solid #ccc;font-family:monospace;"
            placeholder="Tempelkan kode iframe Google Maps di sini"
        >{{ old('google_maps_embed', $location->google_maps_embed ?? '') }}
            <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5588068405114!2d107.66141237475725!3d-6.943211393056892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7c381e3c323%3A0x5f5160f6c9796e4b!2sCYBERLABS%20-%20Jasa%20Digital%20Marketing%20%7C%20Jasa%20Pembuatan%20Website%20%7C%20Jasa%20Pembuatan%20Aplikasi!5e0!3m2!1sid!2sid!4v1768326038840!5m2!1sid!2sid"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </textarea>
    </div>

    {{-- PREVIEW MAP --}}
    @if(!empty($location->google_maps_embed))
    <div>
        <h4 style="font-weight:bold;margin-bottom:10px;">Preview Lokasi:</h4>
        <div class="maps-wrapper">
            {!! $location->google_maps_embed !!}
        </div>
    </div>
    @endif

</div>

<div style="background:#f8f8f8;padding:15px;border-top:1px solid #eee;text-align:right;">
    <a href="{{ route('admin.dashboard') }}"
       style="padding:8px 15px;background:#6c757d;color:white;text-decoration:none;">
       Batal
    </a>

    <button type="submit"
        style="padding:8px 15px;background:#ff6600;color:white;border:none;cursor:pointer;">
        Simpan Perubahan
    </button>
</div>

</form>
</div>

<style>
.maps-wrapper {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%;
    height: 0;
}
.maps-wrapper iframe {
    position: absolute;
    width: 100%;
    height: 100%;
    border: 0;
}
</style>

@endsection
