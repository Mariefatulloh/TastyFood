@extends('layouts.app')

@section('title', 'Galeri - Tasty Food')

@section('content')

{{-- ================= HERO SECTION ================= --}}
<section class="relative h-[70vh] flex items-center">
    <div class="absolute inset-0">
        <img src="{{ asset('monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <div class="relative z-10 container mx-auto px-6">
        <h1 class="text-white text-5xl md:text-6xl lg:text-7xl font-bold uppercase">
            GALERI KAMI
        </h1>
    </div>
</section>

{{-- ================= CAROUSEL BESAR ================= --}}
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="relative max-w-6xl mx-auto">

            <div class="overflow-hidden rounded-3xl">
                <div id="carousel-track"
                     class="flex transition-transform duration-700 ease-in-out">
                    @foreach($carouselImages as $image)
                        <div class="w-full flex-shrink-0">
                            <img src="{{ asset('storage/galeri/' . $image->image) }}"
                                 class="w-full h-[420px] md:h-[480px] object-cover">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Button --}}
            <button id="prev-btn"
                class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12
                       bg-white rounded-full shadow flex items-center justify-center">
                ❮
            </button>

            <button id="next-btn"
                class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12
                       bg-white rounded-full shadow flex items-center justify-center">
                ❯
            </button>

        </div>
    </div>
</section>

{{-- ================= GRID GALERI ================= --}}
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse($galleryImages as $image)
            <div class="overflow-hidden rounded-2xl shadow hover:shadow-xl transition">
                <img src="{{ asset('storage/galeri/' . $image->image) }}"
                     class="w-full h-64 object-cover hover:scale-110 transition duration-500">
            </div>
            @empty
                <p class="col-span-4 text-center text-gray-500">
                    Belum ada gambar di galeri
                </p>
            @endforelse

        </div>
    </div>
</section>

{{-- ================= SCRIPT CAROUSEL ================= --}}
<script>
(() => {
    const track = document.getElementById('carousel-track');
    const slides = track.children;
    const next = document.getElementById('next-btn');
    const prev = document.getElementById('prev-btn');
    let index = 0;

    function move() {
        track.style.transform = `translateX(-${index * 100}%)`;
    }

    next.onclick = () => {
        index = (index + 1) % slides.length;
        move();
    };

    prev.onclick = () => {
        index = (index - 1 + slides.length) % slides.length;
        move();
    };

    setInterval(() => {
        index = (index + 1) % slides.length;
        move();
    }, 5000);
})();
</script>

@endsection
