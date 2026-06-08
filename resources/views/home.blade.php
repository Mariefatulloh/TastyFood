@extends('layouts.app')

@section('title', 'Healthy Tasty Food - Makanan Sehat & Lezat')

@section('content')
<section class="relative min-h-[90vh] flex items-center overflow-hidden bg-gray-100">

    {{-- TEXT LEFT --}}
    <div class="container mx-auto px-6 lg:px-12 relative z-10">
        <div class="max-w-xl pt-20 lg:pt-10">
            <div class="w-24 h-1 bg-gray-900 mb-8"></div>

            <h1 class="text-5xl md:text-6xl font-light text-gray-800 leading-tight">HEALTHY</h1>
            <h2 class="text-6xl md:text-7xl font-extrabold text-gray-900 mb-6">TASTY FOOD</h2>

            <p class="text-lg text-gray-600 mb-10">
                Penyedia layanan catering terpercaya dengan berbagai pilihan menu sehat dan lezat
                untuk acara Anda. Kami mengubah cara Anda menikmati makanan sehat.
            </p>

            <a href="{{ route('about') }}"
               class="bg-gray-900 hover:bg-gray-800 text-white font-semibold px-10 py-4 inline-block rounded-lg transition">
               TENTANG KAMI
            </a>
        </div>
    </div>

{{-- IMAGE RIGHT TOP (Menggunakan VW untuk efek menjorok) --}}
<div class="absolute
            -top-20      <!-- 🔼 posisi atas (semakin besar minus = semakin naik) -->
            -right-10    <!-- ➡️ posisi kanan (semakin besar minus = semakin keluar ke kanan) -->
            md:-top-28   <!-- 🔼 versi tablet ke atas -->
            md:-right-16 <!-- ➡️ versi tablet ke atas -->
            lg:-top-32   <!-- 🔼 versi laptop+ -->
            lg:-right-44 <!-- ➡️ versi laptop+ -->
            w-[70vw]     <!-- 🔍 ukuran gambar (semakin besar angka = gambar makin besar) -->
            md:w-[55vw]
            lg:w-[50vw]">
    <img src="{{ asset('img-4.png') }}"
         class="w-full object-contain"
         alt="Food Image">
</div>

</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">TENTANG KAMI</h2>
            <div class="w-20 h-1 bg-primary mx-auto mb-8"></div>
            <p class="text-lg text-gray-600 leading-relaxed">Kami menggabungkan ilmu gizi dengan keahlian kuliner. Setiap hidangan dirancang untuk memberikan energi maksimal sambil memanjakan lidah Anda. Kami hanya menggunakan bahan-bahan segar, bebas bahan pengawet, dan diproses dengan standar kebersihan tertinggi. Kesehatan dan kepuasan Anda adalah prioritas kami.</p>
        </div>
    </div>
</section>

<section class="relative py-16 md:py-48">
    <div class="absolute inset-0">
        <img src="{{ asset('monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>
    <div class="relative container mx-auto px-4 md:px-6">
        @php
            $items = [['img'=>'img-1.png','title'=>'Salad Bowl Tofu Segar','desc'=>'Semangkuk salad warna-warni berisi tofu panggang, jagung manis, edamame, telur, tomat, kubis ungu, dan timun segar dengan taburan daun bawang. Cocok untuk hidangan sehat dan mengenyangkan'],
                    ['img'=>'img-2.png','title'=>'Salmon Quinoa Bowl','desc'=>'Hidangan salmon panggang dengan taburan parsley, disajikan bersama quinoa lembut serta sayuran seperti brokoli, seledri, bawang, dan ubi panggang. Sehat, ringan, dan kaya nutrisi.'],
                    ['img'=>'img-3.png','title'=>'Ramen Udang Telur Lembut','desc'=>'Semangkuk ramen gurih dengan udang, telur setengah matang, kacang polong, dan taburan wijen hitam. Hangat, lezat, dan menggugah selera.'],
                    ['img'=>'img-4.png','title'=>'Mediterranean Charcuterie Platter','desc'=>'Piring cantik berisi keju, telur rebus berbumbu, anggur, ara segar, zaitun, almond, dan irisan daging asap. Cocok sebagai hidangan pembuka penuh rasa dan tekstur.']];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12">
            @foreach ($items as $item)
            <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8 text-center relative pt-24 md:pt-28">

                {{-- Gambar dengan margin top yang lebih besar --}}
                <div class="w-32 h-32 md:w-48 md:h-48 rounded-full absolute -top-8 md:-top-24 left-1/2 -translate-x-1/2 overflow-hidden">
                    <img src="{{ asset($item['img']) }}" class="w-full h-full object-cover" alt="{{ $item['title'] }}">
                </div>

                {{-- Konten Teks yang diperkecil --}}
                <h3 class="mt-8 text-base md:text-lg font-bold text-gray-900">{{ $item['title'] }}</h3>
                <p class="mt-2 text-xs md:text-sm text-gray-600 leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-12">BERITA KAMI</h2>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @if(isset($featuredNews))
            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                <div class="h-[500px] overflow-hidden flex items-center justify-center bg-gray-100">
                    @if(isset($featuredNews->image))
                        <img src="{{ asset('storage/news/' . $featuredNews->image) }}" alt="{{ $featuredNews->title }}" class="w-full h-full object-cover">
                    @else
                        <div class="bg-gradient-to-br from-green-200 to-blue-200 w-full h-full flex items-center justify-center"><span class="text-gray-600">No Image</span></div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $featuredNews->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $featuredNews->excerpt ?? Str::limit(strip_tags($featuredNews->content), 150) }}</p>
                    <a href="{{ route('news.show', $featuredNews->id) }}" class="text-primary font-semibold hover:text-orange-700 transition duration-300">Baca selengkapnya →</a>
                </div>
            </div>
            @endif
            <div class="grid grid-cols-2 gap-4">
                @if(isset($latestNews))
                    @foreach($latestNews as $news)
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition duration-300 overflow-hidden">
                        <div class="h-40 overflow-hidden">
                            @if($news->image)
                                <img src="{{ asset('storage/news/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            @else
                                <div class="bg-gradient-to-br from-gray-200 to-gray-300 w-full h-full flex items-center justify-center"><span class="text-gray-500 text-sm">No Image</span></div>
                            @endif
                        </div>
                        <div class="p-3">
                            <h4 class="font-bold text-gray-900 mb-2 text-sm line-clamp-2">{{ $news->title }}</h4>
                            <p class="text-gray-600 text-xs mb-2 line-clamp-2 leading-relaxed">{{ Str::limit(strip_tags($news->excerpt ?? $news->content), 70) }}</p>
                            <a href="{{ route('news.show', $news->id) }}" class="text-primary text-xs font-semibold hover:text-orange-700 inline-flex items-center">Baca selengkapnya <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-12">GALERI KAMI</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
            @if(isset($galleryImages))
                @foreach($galleryImages as $image)
                <div class="aspect-square rounded-xl overflow-hidden">
                    @if($image->image)
                        <img src="{{ asset('storage/galeri/' . $image->image) }}" alt="{{ $image->image_alt_text ?? 'Gallery Image' }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center"><span class="text-gray-500 text-sm">No Image</span></div>
                    @endif
                </div>
                @endforeach
            @endif
        </div>
        <div class="text-center">
            <a href="{{ route('gallery') }}" class="bg-gray-900 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-300 inline-block">LIHAT LEBIH BANYAK</a>
        </div>
    </div>
</section>
@endsection
