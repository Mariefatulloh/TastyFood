@extends('layouts.app')

@section('title', $news->title . ' - Healthy Tasty Food')

@section('content')
<main class="pt-24 pb-16">
    <div class="container mx-auto px-4 max-w-4xl">
        <article class="bg-white rounded-2xl shadow-md overflow-hidden">
            @if($news->image)
            <div class="relative w-full" style="padding-bottom: 56.25%; height: 0;">
                <img
                    src="{{ asset('storage/news/' . $news->image) }}"
                    alt="{{ $news->title }}"
                    class="absolute top-0 left-0 w-full h-full object-contain bg-gray-100"
                    loading="lazy"
                >
            </div>
            @else
            <div class="h-64 bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                <span class="text-gray-500 text-lg">No Image Available</span>
            </div>
            @endif

            <div class="p-8">
                <div class="flex items-center text-sm text-gray-600 mb-4">
                    <span class="bg-primary text-white px-3 py-1 rounded-full font-semibold text-xs">
                        {{ $news->published_at ? $news->published_at->format('d M Y') : $news->created_at->format('d M Y') }}
                    </span>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">{{ $news->title }}</h1>

                <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
                    {!! nl2br(e($news->content)) !!}
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('news') }}" class="inline-flex items-center text-primary font-semibold hover:text-yellow-600 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Berita
                    </a>
                </div>
            </div>
        </article>
    </div>
</main>
@endsection
