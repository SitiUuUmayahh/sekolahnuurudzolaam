@extends('layouts.app')

@section('title', 'Galeri - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-bold">Galeri Sekolah</h1>
        <p class="text-gray-100 mt-2">Dokumentasi kegiatan dan momen berharga di sekolah kami</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <!-- Category Filter -->
    <div class="mb-8 flex flex-wrap gap-2">
        <a href="{{ route('galleries.index') }}" class="px-4 py-2 rounded-lg {{ !$category ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-red-600 hover:text-white transition">
            Semua
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('galleries.index', ['category' => $cat]) }}" class="px-4 py-2 rounded-lg {{ $category == $cat ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-red-600 hover:text-white transition">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
        @forelse($galleries as $gallery)
            <a href="{{ route('galleries.show', $gallery) }}" class="relative overflow-hidden rounded-lg group h-48">
                <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition duration-300 flex flex-col items-end justify-end p-4">
                    <div class="text-white opacity-0 group-hover:opacity-100 transition duration-300 w-full">
                        <p class="font-semibold text-sm line-clamp-2">{{ $gallery->title }}</p>
                        <p class="text-xs text-gray-300">{{ $gallery->category }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-images text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500 text-lg">Belum ada galeri</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $galleries->links() }}
    </div>
</div>

@endsection
