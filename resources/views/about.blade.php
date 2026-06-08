@extends('layouts.app')

@section('title', 'Tentang Kami - Healthy Tasty Food')

@section('content')
<section class="relative h-[70vh] flex items-center justify-center">
    <div class="absolute inset-0">
        <img src="{{ asset('monika-grabkowska-P1aohbiT-EY-unsplash.jpg') }}" alt="Tasty Food Background" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/50"></div>
    </div>
    <div class="relative z-10 text-center text-white">
        <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold uppercase tracking-wide">TENTANG KAMI</h1>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">TASTY FOOD</h2>
                <div class="space-y-6">
                    <p class="text-gray-600 leading-relaxed">Tasty Food didirikan dengan satu misi sederhana: menyediakan makanan sehat yang tidak mengorbankan rasa. Kami percaya bahwa diet bergizi seharusnya lezat, mudah diakses, dan menyenangkan. Sejak hari pertama, kami berfokus pada penggunaan bahan-bahan lokal terbaik dan proses memasak yang menjaga integritas nutrisi.</p>
                    <p class="text-gray-600 leading-relaxed">Tim kami terdiri dari koki profesional dan ahli gizi yang bekerja sama untuk menciptakan menu inovatif. Dari catering harian hingga acara khusus, Tasty Food berkomitmen untuk memberikan pengalaman kuliner terbaik yang mendukung gaya hidup sehat Anda.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="aspect-square rounded-2xl shadow-md overflow-hidden"><img src="{{ asset('brooke-lark-oaz0raysASk-unsplash.jpg') }}" alt="Food Image 1" class="w-full h-full object-cover hover:scale-105 transition duration-300"></div>
                <div class="aspect-square rounded-2xl shadow-md overflow-hidden"><img src="{{ asset('gambartentangkami1.png') }}" alt="Food Image 2" class="w-full h-full object-cover hover:scale-105 transition duration-300"></div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="grid grid-cols-2 gap-4">
                <div class="aspect-square rounded-2xl shadow-md overflow-hidden"><img src="{{ asset('fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" alt="Food Image 3" class="w-full h-full object-cover hover:scale-105 transition duration-300"></div>
                <div class="aspect-square rounded-2xl shadow-md overflow-hidden"><img src="{{ asset('michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" alt="Food Image 4" class="w-full h-full object-cover hover:scale-105 transition duration-300"></div>
            </div>
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">VISI</h2>
                <div class="space-y-4">
                    <p class="text-gray-600 leading-relaxed">Menjadi penyedia layanan makanan sehat dan catering terkemuka di Indonesia, dikenal karena kualitas bahan baku, inovasi menu, dan komitmen berkelanjutan terhadap kesehatan pelanggan dan lingkungan.</p>
                    <p class="text-gray-600 leading-relaxed">Kami bercita-cita untuk mengubah persepsi masyarakat tentang makanan sehat, membuktikan bahwa makanan yang baik untuk tubuh juga dapat menjadi pengalaman kuliner yang paling memuaskan.</p>
                    <p class="text-gray-600 leading-relaxed">Memperluas jangkauan layanan kami ke seluruh kota besar, sambil tetap mempertahankan standar layanan personal dan kualitas produk yang tinggi, adalah inti dari visi jangka panjang kami.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">MISI</h2>
                <div class="space-y-4">
                    <p class="text-gray-600 leading-relaxed">1. Menyajikan menu harian dan catering dengan fokus pada keseimbangan nutrisi dan rasa otentik, menggunakan bahan-bahan segar dan berkualitas tinggi.</p>
                    <p class="text-gray-600 leading-relaxed">2. Menerapkan praktik operasional yang ramah lingkungan dan berkelanjutan, mulai dari pengadaan bahan hingga proses pengemasan.</p>
                    <p class="text-gray-600 leading-relaxed">3. Terus berinovasi dalam pengembangan menu untuk memenuhi beragam kebutuhan diet dan selera pelanggan yang terus berkembang.</p>
                </div>
            </div>
            <div>
                <div class="aspect-[4/3] rounded-2xl shadow-lg overflow-hidden">
                    <img src="{{ asset('sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" alt="Featured Food Image" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
