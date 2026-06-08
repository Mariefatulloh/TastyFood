@extends('layouts.app')

@section('title', 'Berita Kami - Healthy Tasty Food')

@section('content')
<section class="relative h-[70vh] w-full flex items-center">
    <div class="absolute inset-0">
        <img 
            src="{{ asset('monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}"
            alt="Berita Kami"
            class="w-full h-full object-cover"
        >
        <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <div class="relative z-10 container mx-auto px-12">
        <h1 class="text-white text-5xl md:text-6xl lg:text-7xl font-bold uppercase">
            BERITA KAMI
        </h1>
    </div>
</section>


@if($featuredNews)
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- GAMBAR --}}
            <div class="rounded-2xl overflow-hidden shadow-lg">
                <img 
                    src="{{ asset('storage/news/' . $featuredNews->image) }}"
                    alt="{{ $featuredNews->title }}"
                    class="w-full h-full object-cover"
                >
            </div>

            {{-- KONTEN --}}
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 uppercase">
                    {{ $featuredNews->title }}
                </h2>

                <p class="text-gray-600 leading-relaxed mb-8">
                    {{ $featuredNews->excerpt ?? Str::limit(strip_tags($featuredNews->content), 250) }}
                </p>

                <a href="{{ route('news.show', $featuredNews->id) }}"
                   class="inline-block bg-black text-white px-8 py-4 font-semibold uppercase hover:bg-gray-800 transition">
                    Baca Selengkapnya
                </a>
            </div>

        </div>
    </div>
</section>
@endif

<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">

        <h2 class="text-3xl font-bold text-gray-900 mb-12 uppercase">
            BERITA LAINNYA
        </h2>

        @if($news->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            @foreach($news as $item)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">

                <div class="h-48 overflow-hidden">
                    <img 
                        src="{{ asset('storage/news/' . $item->image) }}"
                        alt="{{ $item->title }}"
                        class="w-full h-full object-cover hover:scale-105 transition"
                    >
                </div>

                <div class="p-5">
                    <h3 class="font-bold text-gray-900 mb-2 uppercase">
                        {{ $item->title }}
                    </h3>

                    <p class="text-sm text-gray-600 mb-4">
                        {{ Str::limit(strip_tags($item->content), 90) }}
                    </p>

                    <a href="{{ route('news.show', $item->id) }}"
                       class="text-yellow-500 font-semibold text-sm hover:underline">
                        Baca selengkapnya
                    </a>
                </div>

            </div>
            @endforeach

        </div>

        <div class="mt-12">
            {{ $news->links() }}
        </div>
        @else
            <p class="text-gray-600">Belum ada berita.</p>
        @endif

    </div>
</section>
@endsection
