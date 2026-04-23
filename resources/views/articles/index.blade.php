@extends('layouts.app')

@section('title', 'Berita - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-bold">Berita & Artikel</h1>
        <p class="text-gray-100 mt-2">Informasi seputar kegiatan dan prestasi sekolah</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <!-- Filter -->
    <div class="mb-8 flex flex-col md:flex-row gap-4">
        <form method="GET" class="flex gap-4 w-full">
            <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600">
                <option value="">Semua Kategori</option>
                <option value="Berita">Berita</option>
                <option value="Prestasi">Prestasi</option>
                <option value="Kegiatan">Kegiatan</option>
                <option value="Edukasi">Edukasi</option>
            </select>
        </form>
    </div>

    <!-- Articles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($articles as $article)
            <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center">
                        <i class="fas fa-newspaper text-4xl text-white"></i>
                    </div>
                @endif
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <span class="text-xs font-semibold text-red-600 uppercase">{{ $article->category }}</span>
                        <span class="text-xs text-gray-500"><i class="fas fa-eye mr-1"></i>{{ $article->views }}</span>
                    </div>
                    <h3 class="font-bold text-lg mb-2">{{ $article->title }}</h3>
                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($article->content, 100) }}</p>
                    <div class="text-xs text-gray-500 mb-4">{{ $article->created_at->format('d M Y') }}</div>
                    <a href="{{ route('articles.show', $article) }}" class="text-red-600 font-semibold hover:text-red-700">
                        Baca Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-3 bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-newspaper text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Belum ada berita</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $articles->links() }}
    </div>
</div>

@endsection
