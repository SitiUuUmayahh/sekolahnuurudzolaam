<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sekolah Nuurudzolaam')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-red-600 { background-color: #dc2626; }
        .text-red-600 { color: #dc2626; }
        .border-red-600 { border-color: #dc2626; }
        .hover\:bg-red-700:hover { background-color: #b91c1c; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white"></i>
                    </div>
                    <span class="font-bold text-xl text-gray-900">Sekolah Nuurudzolaam</span>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-red-600 transition">Beranda</a>
                    <a href="{{ route('articles.index') }}" class="text-gray-700 hover:text-red-600 transition">Berita</a>
                    <a href="{{ route('events.index') }}" class="text-gray-700 hover:text-red-600 transition">Acara</a>
                    <a href="{{ route('galleries.index') }}" class="text-gray-700 hover:text-red-600 transition">Galeri</a>
                    <a href="{{ route('announcements.index') }}" class="text-gray-700 hover:text-red-600 transition">Pengumuman</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-red-600 transition">Tentang</a>
                </div>

                <!-- CTA Buttons -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('registrations.create') }}" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition hidden md:inline-block">
                        Daftar Siswa
                    </a>
                    @if (auth()->check())
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-red-600">
                                <i class="fas fa-user"></i>
                            </button>
                            <div class="absolute right-0 w-48 bg-white rounded-lg shadow-lg hidden group-hover:block">
                                <a href="/admin/dashboard" class="block px-4 py-2 hover:bg-gray-100">Dashboard Admin</a>
                                <form method="POST" action="/logout" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">Logout</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login" class="text-gray-700 hover:text-red-600">Login</a>
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden" id="mobileMenuBtn">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 border-t">
                <a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Beranda</a>
                <a href="{{ route('articles.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Berita</a>
                <a href="{{ route('events.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Acara</a>
                <a href="{{ route('galleries.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Galeri</a>
                <a href="{{ route('announcements.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Pengumuman</a>
                <a href="{{ route('about') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Tentang</a>
                <a href="{{ route('registrations.create') }}" class="block px-4 py-2 text-red-600 font-semibold">Daftar Siswa</a>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    @if ($message = Session::get('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative m-4" role="alert">
        <span class="block sm:inline">{{ $message }}</span>
    </div>
    @endif

    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative m-4" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16 py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- About -->
                <div>
                    <h3 class="font-bold text-lg mb-4 flex items-center">
                        <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center mr-2">
                            <i class="fas fa-graduation-cap text-sm"></i>
                        </div>
                        Sekolah Nuurudzolaam
                    </h3>
                    <p class="text-gray-400 text-sm">
                        Sekolah dengan komitmen memberikan pendidikan berkualitas untuk generasi penerus bangsa.
                    </p>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-bold mb-4">Menu</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white">Berita</a></li>
                        <li><a href="{{ route('events.index') }}" class="hover:text-white">Acara</a></li>
                        <li><a href="{{ route('galleries.index') }}" class="hover:text-white">Galeri</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h4 class="font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><i class="fas fa-phone mr-2"></i>(+62) 123-456-789</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@sekolah.ac.id</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jln. Pendidikan No. 123</li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="border-gray-700 mb-8">

            <div class="text-center text-gray-400 text-sm">
                <p>&copy; 2026 Sekolah Nuurudzolaam. Semua hak dilindungi. | Dibuat dengan <i class="fas fa-heart text-red-600"></i> untuk Pendidikan</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
