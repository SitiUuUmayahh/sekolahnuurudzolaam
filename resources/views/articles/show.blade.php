@extends('layouts.app')

@section('title', $article->title . ' - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('articles.index') }}" class="text-red-600 hover:text-red-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Berita
        </a>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    <article>
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-start mb-4">
                <span class="px-3 py-1 bg-red-100 text-red-600 text-sm font-bold rounded-full">
                    {{ $article->category }}
                </span>
                <span class="text-gray-500 text-sm">
                    <i class="fas fa-eye mr-1"></i>{{ $article->views }} views
                </span>
            </div>
            
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>
            
            <div class="flex items-center gap-4 text-gray-600 text-sm">
                <span><i class="fas fa-calendar mr-2"></i>{{ $article->created_at->format('d F Y') }}</span>
                <span><i class="fas fa-user mr-2"></i>{{ $article->user->name }}</span>
            </div>
        </div>

        <!-- Featured Image -->
        @if($article->image)
            <div class="mb-8">
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-96 object-cover rounded-lg">
            </div>
        @endif

        <!-- Content -->
        <div class="prose prose-lg max-w-none mb-12 text-gray-700 leading-relaxed">
            {!! nl2br(e($article->content)) !!}
        </div>

        <!-- Edit/Delete Buttons (if admin) -->
        @if(auth()->check() && auth()->user()->id === $article->user_id)
            <div class="flex gap-4 mb-12 border-t pt-4">
                <a href="{{ route('articles.edit', $article) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        <i class="fas fa-trash mr-2"></i>Hapus
                    </button>
                </form>
            </div>
        @endif

        <!-- Related Articles -->
        @if($related->count() > 0)
        <div class="border-t pt-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Artikel Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($related as $rel)
                    <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        @if($rel->image)
                            <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->title }}" class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center">
                                <i class="fas fa-newspaper text-3xl text-white"></i>
                            </div>
                        @endif
                        <div class="p-4">
                            <span class="text-xs font-semibold text-red-600">{{ $rel->category }}</span>
                            <h3 class="font-bold text-sm mt-2 mb-2">{{ Str::limit($rel->title, 50) }}</h3>
                            <a href="{{ route('articles.show', $rel) }}" class="text-red-600 text-sm font-semibold hover:text-red-700">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
        @endif
    </article>
</div>

@endsection
