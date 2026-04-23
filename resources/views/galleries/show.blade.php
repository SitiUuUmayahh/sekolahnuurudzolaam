@extends('layouts.app')

@section('title', $gallery->title . ' - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('galleries.index') }}" class="text-red-600 hover:text-red-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Galeri
        </a>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Main Image -->
    <div class="mb-8">
        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-auto max-h-96 object-cover rounded-lg">
    </div>

    <!-- Header -->
    <div class="mb-8">
        <span class="px-3 py-1 bg-red-100 text-red-600 text-sm font-bold rounded-full">
            {{ $gallery->category }}
        </span>
        
        <h1 class="text-4xl font-bold text-gray-900 mt-4 mb-4">{{ $gallery->title }}</h1>
        
        <div class="flex items-center gap-4 text-gray-600 text-sm">
            <span><i class="fas fa-calendar mr-2"></i>{{ $gallery->created_at->format('d F Y') }}</span>
            @if($gallery->taken_at)
                <span><i class="fas fa-camera mr-2"></i>{{ $gallery->taken_at->format('d F Y') }}</span>
            @endif
            <span><i class="fas fa-user mr-2"></i>{{ $gallery->user->name }}</span>
        </div>
    </div>

    <!-- Description -->
    @if($gallery->description)
    <div class="prose prose-lg max-w-none mb-8 text-gray-700 leading-relaxed">
        {!! nl2br(e($gallery->description)) !!}
    </div>
    @endif

    <!-- Edit/Delete Buttons (if admin) -->
    @if(auth()->check() && auth()->user()->id === $gallery->user_id)
        <div class="flex gap-4 mb-8 border-t pt-4">
            <a href="{{ route('galleries.edit', $gallery) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
    @endif

    <!-- Share Buttons -->
    <div class="flex gap-4 py-8 border-y">
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="flex items-center gap-2 text-gray-600 hover:text-red-600 transition">
            <i class="fab fa-facebook"></i>Share
        </a>
        <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}" target="_blank" class="flex items-center gap-2 text-gray-600 hover:text-red-600 transition">
            <i class="fab fa-twitter"></i>Tweet
        </a>
        <a href="https://wa.me/?text={{ url()->current() }}" target="_blank" class="flex items-center gap-2 text-gray-600 hover:text-red-600 transition">
            <i class="fab fa-whatsapp"></i>WhatsApp
        </a>
    </div>
</div>

@endsection
