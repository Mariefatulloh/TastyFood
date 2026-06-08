<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Admin Header -->
    <header class="bg-blue-600 text-white">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">Admin Panel</a>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="hover:bg-blue-700 px-3 py-1 rounded transition duration-200">Dashboard</a>
                        <a href="{{ route('admin.news') }}" class="hover:bg-blue-700 px-3 py-1 rounded transition duration-200">Berita</a>
                        <a href="{{ route('admin.gallery') }}" class="hover:bg-blue-700 px-3 py-1 rounded transition duration-200">Galeri</a>
                        <a href="{{ route('admin.contact') }}" class="hover:bg-blue-700 px-3 py-1 rounded transition duration-200">Kontak</a>
                        <a href="{{ route('admin.location.edit') }}" class="hover:bg-blue-700 px-3 py-1 rounded transition duration-200">Lokasi</a>
                    </nav>
                </div>

                <div class="flex items-center space-x-4">
                    <span class="hidden md:inline text-blue-100">
                        <i class="fas fa-user mr-1"></i>{{ Auth::user()->name }}
                    </span>

                    <!-- Burger Button for Mobile -->
                    <button id="admin-burger-btn" class="md:hidden hover:bg-blue-700 px-2 py-1 rounded transition duration-200">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    <a href="{{ route('home') }}" class="hidden md:inline hover:bg-blue-700 px-3 py-1 rounded transition duration-200" target="_blank">
                        <i class="fas fa-external-link-alt mr-2"></i>Lihat Website
                    </a>

                    <!-- Logout Form -->
                    <form method="POST" action="{{ route('admin.logout') }}" class="hidden md:inline">
                        @csrf
                        <button type="submit" class="hover:bg-blue-700 px-3 py-1 rounded transition duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div id="admin-mobile-menu" class="md:hidden hidden mt-4 bg-blue-700 rounded-lg shadow-lg overflow-hidden">
                <div class="p-4 space-y-3">
                    <!-- User Info -->
                    <div class="flex items-center px-3 py-2 bg-blue-800 rounded">
                        <i class="fas fa-user-circle mr-3 text-xl"></i>
                        <div>
                            <p class="font-medium">{{ Auth::user()->name }}</p>
                            <p class="text-blue-200 text-sm">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center hover:bg-blue-800 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.news') }}" class="flex items-center hover:bg-blue-800 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-newspaper mr-3"></i>Berita
                    </a>
                    <a href="{{ route('admin.gallery') }}" class="flex items-center hover:bg-blue-800 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-images mr-3"></i>Galeri
                    </a>
                    <a href="{{ route('admin.contact') }}" class="flex items-center hover:bg-blue-800 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-envelope mr-3"></i>Kontak
                    </a>
                    <a href="{{ route('admin.location.edit') }}" class="flex items-center hover:bg-blue-800 px-3 py-2 rounded transition duration-200">
                        <i class="fas fa-map-marker-alt mr-3"></i>Lokasi
                    </a>

                    <!-- Actions -->
                    <div class="pt-3 border-t border-blue-800 space-y-2">
                        <a href="{{ route('home') }}" class="flex items-center hover:bg-blue-800 px-3 py-2 rounded transition duration-200" target="_blank">
                            <i class="fas fa-external-link-alt mr-3"></i>Lihat Website
                        </a>

                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-start hover:bg-blue-800 px-3 py-2 rounded transition duration-200 text-left">
                                <i class="fas fa-sign-out-alt mr-3"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Admin Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-4 text-center">
            <p>&copy; 2025 Admin Panel. All rights reserved.</p>
            <p class="text-gray-400 text-sm mt-1">Logged in as: {{ Auth::user()->name }}</p>
        </div>
    </footer>

    <!-- Mobile Menu Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const burgerBtn = document.getElementById('admin-burger-btn');
            const mobileMenu = document.getElementById('admin-mobile-menu');

            burgerBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');

                // Toggle burger icon
                const icon = burgerBtn.querySelector('i');
                if (mobileMenu.classList.contains('hidden')) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                } else {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                }
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                const isClickInsideMenu = mobileMenu.contains(event.target);
                const isClickOnBurger = burgerBtn.contains(event.target);

                if (!isClickInsideMenu && !isClickOnBurger && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    const icon = burgerBtn.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });

            // Close menu on window resize (if resized to desktop)
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) { // md breakpoint
                    mobileMenu.classList.add('hidden');
                    const icon = burgerBtn.querySelector('i');
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        });
    </script>
</body>
</html>
