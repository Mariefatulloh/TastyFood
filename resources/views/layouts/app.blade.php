<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Healthy Tasty Food')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { 'inter': ['Inter', 'sans-serif'], }, colors: { 'primary': '#FF6B35', 'secondary': '#2D3748', } } } }
    </script>
    <style>
        .maps-container { position: relative; width: 100%; height: 0; padding-bottom: 56.25%; }
        .maps-container iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
        .social-icon { transition: all 0.3s ease; }
        .social-icon:hover { transform: scale(1.1); opacity: 0.8; }
    </style>
</head>
<body class="font-inter bg-white">

    <header class="fixed w-full bg-transparent z-50 transition-all duration-300" id="navbar">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center" id="nav-container">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-900 transition-colors duration-300 logo-text">TASTY FOOD</a>

                <div class="hidden md:flex space-x-8" id="desktop-menu-links">
                    <a href="{{ route('home') }}" class="text-gray-900 hover:text-gray-700 font-medium transition duration-300 nav-link">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-900 hover:text-gray-700 font-medium transition duration-300 nav-link">Tentang</a>
                    <a href="{{ route('news') }}" class="text-gray-900 hover:text-gray-700 font-medium transition duration-300 nav-link">Berita</a>
                    <a href="{{ route('gallery') }}" class="text-gray-900 hover:text-gray-700 font-medium transition duration-300 nav-link">Galeri</a>
                    <a href="{{ route('contact') }}" class="text-gray-900 hover:text-gray-700 font-medium transition duration-300 nav-link">Kontak</a>
                </div>

                <div class="md:hidden" id="mobile-menu-wrapper">
                    <button id="mobile-menu-button" class="text-gray-900 transition-colors duration-300"><i class="fas fa-bars text-xl"></i></button>
                </div>
            </div>

            <div id="mobile-menu" class="md:hidden hidden mt-4 space-y-4 pb-4 bg-white shadow-lg rounded-lg p-4">
                <a href="{{ route('home') }}" class="block text-gray-900 hover:text-gray-700 font-medium mobile-link">Home</a>
                <a href="{{ route('about') }}" class="block text-gray-900 hover:text-gray-700 font-medium mobile-link">Tentang</a>
                <a href="{{ route('news') }}" class="block text-gray-900 hover:text-gray-700 font-medium mobile-link">Berita</a>
                <a href="{{ route('gallery') }}" class="block text-gray-900 hover:text-gray-700 font-medium mobile-link">Galeri</a>
                <a href="{{ route('contact') }}" class="block text-gray-900 hover:text-gray-700 font-medium mobile-link">Kontak</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-black text-white pt-12 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">Tasty Food</h3>
                    <p class="text-gray-400 mb-4">Kami menyediakan layanan catering premium dengan fokus pada kesehatan dan rasa. Pilihan sempurna untuk diet harian dan acara spesial Anda.</p>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/cyberlabsofficial?locale=id_ID" target="_blank" rel="noopener noreferrer" class="social-icon">
                            <img src="{{ asset('001-facebook.png') }}" alt="Facebook" class="w-6 h-6" onerror="this.src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/svgs/brands/facebook-f.svg'">
                        </a>
                        <a href="https://x.com/cyber_labs" target="_blank" rel="noopener noreferrer" class="social-icon">
                            <img src="{{ asset('002-twitter.png') }}" alt="Twitter" class="w-6 h-6" onerror="this.src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/svgs/brands/twitter.svg'">
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Akses Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Blog Terbaru</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Menu Catering</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Galeri Foto</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Testimonial</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Informasi</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Karir</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition duration-300">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Kebijakan Privasi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Layanan Kami</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start"><i class="fas fa-envelope text-gray-400 mt-1 mr-3"></i><span class="text-gray-400">info@tastyfood.com</span></li>
                        <li class="flex items-start"><i class="fas fa-phone text-gray-400 mt-1 mr-3"></i><span class="text-gray-400">+62 123 4567 890</span></li>
                        <li class="flex items-start"><i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3"></i><span class="text-gray-400">Kota Bandung, Jawa Barat</span></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 text-center">
                <p class="text-gray-400 text-sm">© 2025 Tasty Food. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Universal Navbar Scroll Logic
        window.onload = initializeNavbar;
        window.addEventListener('scroll', initializeNavbar);

        function initializeNavbar() {
            const navbar = document.getElementById('navbar');
            const logo = navbar.querySelector('.logo-text');
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const navContainer = document.getElementById('nav-container');
            const mobileWrapper = document.getElementById('mobile-menu-wrapper');

            const desktopLinks = navbar.querySelectorAll('.nav-link');
            const mobileLinks = mobileMenu.querySelectorAll('.mobile-link');

            const isHomePage = window.location.pathname === '/' ||
                              window.location.pathname === '{{ route('home') }}' ||
                              window.location.pathname.includes('home');
            const isScrolled = window.scrollY > 100;

            // 1. LOGIKA TATA LETAK POSISI
            if (isHomePage) {
                // Home: Posisi menu di sebelah logo (Rata Kiri)
                if (navContainer) {
                    navContainer.classList.remove('justify-between');
                    navContainer.classList.add('gap-8');
                }
                if (mobileWrapper) {
                    mobileWrapper.classList.add('ml-auto');
                }
            } else {
                // Halaman Lain: Posisi menu di ujung kanan (Rata Kanan)
                if (navContainer) {
                    navContainer.classList.remove('gap-8');
                    navContainer.classList.add('justify-between');
                }
                if (mobileWrapper) {
                    mobileWrapper.classList.remove('ml-auto');
                }
            }

            // 2. LOGIKA WARNA NAVBAR
            if (isScrolled) {
                // SCROLL KE BAWAH: Semua halaman background putih solid
                navbar.classList.remove('bg-transparent');
                navbar.classList.add('bg-white', 'shadow-sm');

                logo.classList.remove('text-white');
                logo.classList.add('text-gray-900');

                menuButton.classList.remove('text-white');
                menuButton.classList.add('text-gray-900');

                // Menu links hitam
                desktopLinks.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-gray-200');
                    link.classList.add('text-gray-900', 'hover:text-gray-700');
                });

                // Mobile menu background putih
                mobileMenu.classList.remove('bg-gray-900/80');
                mobileMenu.classList.add('bg-white', 'shadow-lg');

                // Mobile links hitam
                mobileLinks.forEach(link => {
                    link.classList.remove('text-white', 'hover:text-gray-200');
                    link.classList.add('text-gray-900', 'hover:text-gray-700');
                });

            } else {
                // PALING ATAS (BELUM SCROLL)
                navbar.classList.remove('bg-white', 'shadow-sm');
                navbar.classList.add('bg-transparent');

                if (isHomePage) {
                    // HOME PAGE: Logo hitam, tombol burger hitam, menu hitam
                    logo.classList.remove('text-white');
                    logo.classList.add('text-gray-900');

                    menuButton.classList.remove('text-white');
                    menuButton.classList.add('text-gray-900');

                    // Desktop links hitam
                    desktopLinks.forEach(link => {
                        link.classList.remove('text-white', 'hover:text-gray-200');
                        link.classList.add('text-gray-900', 'hover:text-gray-700');
                    });

                    // Mobile menu background putih
                    mobileMenu.classList.remove('bg-gray-900/80');
                    mobileMenu.classList.add('bg-white', 'shadow-lg');

                    // Mobile links hitam
                    mobileLinks.forEach(link => {
                        link.classList.remove('text-white', 'hover:text-gray-200');
                        link.classList.add('text-gray-900', 'hover:text-gray-700');
                    });

                } else {
                    // Halaman Lain: Semua putih transparan
                    logo.classList.remove('text-gray-900');
                    logo.classList.add('text-white');

                    menuButton.classList.remove('text-gray-900');
                    menuButton.classList.add('text-white');

                    // Desktop links putih
                    desktopLinks.forEach(link => {
                        link.classList.remove('text-gray-900', 'hover:text-gray-700');
                        link.classList.add('text-white', 'hover:text-gray-200');
                    });

                    // Mobile menu background gelap transparan
                    mobileMenu.classList.remove('bg-white', 'shadow-lg');
                    mobileMenu.classList.add('bg-gray-900/80');

                    // Mobile links putih
                    mobileLinks.forEach(link => {
                        link.classList.remove('text-gray-900', 'hover:text-gray-700');
                        link.classList.add('text-white', 'hover:text-gray-200');
                    });
                }
            }
        }
    </script>
</body>
</html>
