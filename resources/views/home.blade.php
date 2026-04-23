@extends('layouts.app')

@section('title', 'Beranda - Sekolah Nuurudzolaam')

@section('content')

<!-- Hero Section -->
<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Selamat Datang di Sekolah Nuurudzolaam</h1>
        <p class="text-xl text-gray-100 mb-8">Membangun generasi cerdas, berkarakter dan berprestasi</p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="{{ route('registrations.create') }}" class="bg-white text-red-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Daftar Sekarang
            </a>
            <a href="{{ route('about') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-red-600 transition">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="bg-red-600 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">{{ $schoolInfo->total_students ?? '500+' }}</div>
                <p class="text-gray-100">Siswa Aktif</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">{{ $schoolInfo->total_teachers ?? '50+' }}</div>
                <p class="text-gray-100">Guru Berpengalaman</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">20+</div>
                <p class="text-gray-100">Program Unggulan</p>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">99.7%</div>
                <p class="text-gray-100">Tingkat Kelulusan</p>
            </div>
        </div>
    </div>
</div>

<!-- Announcements Section -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold mb-8 text-center">Pengumuman Terbaru</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($announcements as $announcement)
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition {{ $announcement->is_important ? 'border-l-4 border-red-600' : '' }}">
                @if($announcement->is_important)
                    <span class="inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-3">
                        <i class="fas fa-star mr-1"></i>PENTING
                    </span>
                @endif
                <h3 class="font-bold text-lg mb-2">{{ $announcement->title }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($announcement->content, 100) }}</p>
                <a href="{{ route('announcements.show', $announcement) }}" class="text-red-600 font-semibold hover:text-red-700">
                    Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        @empty
            <p class="col-span-2 text-gray-500 text-center">Belum ada pengumuman</p>
        @endforelse
    </div>
</div>

<!-- News Section -->
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8 text-center">Berita Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($latestArticles as $article)
                <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center">
                            <i class="fas fa-newspaper text-4xl text-white"></i>
                        </div>
                    @endif
                    <div class="p-6">
                        <span class="text-xs font-semibold text-red-600 uppercase">{{ $article->category }}</span>
                        <h3 class="font-bold text-lg mt-2 mb-3">{{ $article->title }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($article->content, 80) }}</p>
                        <a href="{{ route('articles.show', $article) }}" class="text-red-600 font-semibold hover:text-red-700">
                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-3 text-gray-500 text-center">Belum ada berita</p>
            @endforelse
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('articles.index') }}" class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                Lihat Semua Berita
            </a>
        </div>
    </div>
</div>

<!-- Events Section -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold mb-8 text-center">Acara Mendatang</h2>
    <div class="space-y-4">
        @forelse($upcomingEvents as $event)
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                <div class="flex flex-col md:flex-row gap-6">
                    @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="w-full md:w-48 h-32 object-cover rounded-lg">
                    @else
                        <div class="w-full md:w-48 h-32 bg-gradient-to-br from-red-600 to-red-700 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar text-3xl text-white"></i>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h3 class="font-bold text-xl mb-2">{{ $event->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($event->description, 150) }}</p>
                        <div class="flex flex-col md:flex-row gap-4 text-sm text-gray-500">
                            <span><i class="fas fa-calendar-alt mr-2"></i>{{ $event->start_date->format('d M Y H:i') }}</span>
                            @if($event->location)
                                <span><i class="fas fa-map-marker-alt mr-2"></i>{{ $event->location }}</span>
                            @endif
                        </div>
                        <a href="{{ route('events.show', $event) }}" class="inline-block text-red-600 font-semibold hover:text-red-700 mt-4">
                            Detail Acara <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center">Belum ada acara mendatang</p>
        @endforelse
    </div>
</div>

<!-- Gallery Section -->
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-8 text-center">Galeri Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @forelse($recentGalleries as $gallery)
                <a href="{{ route('galleries.show', $gallery) }}" class="relative overflow-hidden rounded-lg group">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition duration-300 flex items-end">
                        <div class="p-4 text-white opacity-0 group-hover:opacity-100 transition duration-300">
                            <p class="font-semibold text-sm">{{ $gallery->title }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <p class="col-span-6 text-gray-500 text-center">Belum ada galeri</p>
            @endforelse
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('galleries.index') }}" class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                Lihat Semua Galeri
            </a>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Bergabunglah dengan Kami</h2>
        <p class="text-xl text-gray-100 mb-8">Raih masa depan cerah bersama Sekolah Nuurudzolaam</p>
        <a href="{{ route('registrations.create') }}" class="inline-block bg-white text-red-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Daftar Sekarang <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>

@endsection
