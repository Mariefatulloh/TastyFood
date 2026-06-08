@extends('layouts.app')

@section('title', 'Kontak Kami - Healthy Tasty Food')

@section('content')
<section class="relative h-[70vh] flex items-center justify-center">
    <div class="absolute inset-0">
        <img src="{{ asset('monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="Tasty Food Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white">
        <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold uppercase tracking-wide">KONTAK KAMI</h1>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">

        <div class="max-w-6xl mx-auto mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-8 text-center">KIRIM PESAN</h2>

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                {{-- WADAH UTAMA FORM: Menggunakan Flexbox untuk kontrol tinggi yang lebih baik --}}
                <div class="flex flex-col lg:flex-row gap-6">

                    <div class="flex-1 space-y-6">

                        {{-- Subject --}}
                        <div class="border border-black rounded-lg p-3">
                            <label for="subject" class="text-sm font-medium text-gray-400">Subject</label>
                            <input type="text" id="subject" name="subject" required class="w-full text-gray-900 border-none focus:ring-0 p-0 mt-1" value="{{ old('subject') }}" placeholder="Subject">
                            @error('subject')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Name --}}
                        <div class="border border-black rounded-lg p-3">
                            <label for="name" class="text-sm font-medium text-gray-400">Name</label>
                            <input type="text" id="name" name="name" required class="w-full text-gray-900 border-none focus:ring-0 p-0 mt-1" value="{{ old('name') }}" placeholder="Name">
                            @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Email --}}
                        <div class="border border-black rounded-lg p-3">
                            <label for="email" class="text-sm font-medium text-gray-400">Email</label>
                            <input type="email" id="email" name="email" required class="w-full text-gray-900 border-none focus:ring-0 p-0 mt-1" value="{{ old('email') }}" placeholder="Email">
                            @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Phone - Dihapus/disembunyikan sesuai desain --}}
                        <input type="hidden" name="phone" value="">
                    </div>

                    {{-- flex-1 untuk membuat lebar sama dengan kolom kiri --}}
                    <div class="flex-1">
                        <div class="border border-black rounded-lg p-3 h-full flex flex-col">
                            <label for="message" class="text-sm font-medium text-gray-400">Message</label>
                            {{-- h-full dan resize-none untuk mengisi sisa tinggi dan mencegah resize --}}
                            <textarea id="message" name="message" rows="10" required
                                class="w-full text-gray-900 border-none focus:ring-0 p-0 mt-1 flex-grow resize-none"
                                placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-black text-white py-4 mt-6 rounded-lg font-semibold hover:bg-gray-800 transition duration-300 uppercase">
                    KIRIM
                </button>
            </form>
        </div>

        <div class="mt-20 max-w-4xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

                <div class="space-y-3">
                    <div class="w-20 h-20 bg-black rounded-full mx-auto flex items-center justify-center mb-4">
                        <i class="fas fa-envelope text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 uppercase">EMAIL</h3>
                    <p class="text-gray-600">tastyfood@gmail.com</p>
                </div>

                <div class="space-y-3">
                    <div class="w-20 h-20 bg-black rounded-full mx-auto flex items-center justify-center mb-4">
                        <i class="fas fa-phone text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 uppercase">PHONE</h3>
                    <p class="text-gray-600">+62 812 3456 7890</p>
                </div>

                <div class="space-y-3">
                    <div class="w-20 h-20 bg-black rounded-full mx-auto flex items-center justify-center mb-4">
                        <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-900 uppercase">LOCATION</h3>
                    <p class="text-gray-600">Kota Bandung, Jawa Barat</p>
                </div>
            </div>
        </div>

    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Lokasi Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kunjungi kantor kami untuk bertemu langsung dengan tim kami. Kami siap membantu Anda dengan layanan terbaik.</p>
        </div>

        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                @if($location && $location->google_maps_embed)
                <div class="maps-wrapper">
                    {!! $location->google_maps_embed !!}
                </div>
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                        <div class="text-center text-gray-500">
                            <i class="fas fa-map-marker-alt text-6xl mb-4"></i>
                            <p class="text-xl font-semibold">Peta Lokasi</p>
                            <p class="mt-2">Peta akan ditampilkan di sini setelah dikonfigurasi</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="text-center mt-8">
            <div class="inline-flex items-center bg-white rounded-full px-6 py-3 shadow-lg">
                <i class="fas fa-map-marker-alt text-primary text-xl mr-3"></i>
                <p class="text-gray-700 font-medium text-lg">Jl. Terusan Mars Utara III No.8D, Manjahlega, Kec. Bandung Kidul, Kota Bandung, Jawa Barat 40267</p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    </section>
@endsection
<style>
.maps-wrapper {
    width: 100%;
    height: 450px;          /* tinggi ideal desktop */
    position: relative;
}

.maps-wrapper iframe {
    width: 100% !important;
    height: 100% !important;
    border: 0;
}
</style>
<style>
.maps-wrapper {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%; /* 16:9 */
    height: 0;
    overflow: hidden;
}

.maps-wrapper iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100% !important;
    height: 100% !important;
    border: 0;
}
</style>
