@extends('layouts.app')

@section('title', $announcement->title . ' - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('announcements.index') }}" class="text-red-600 hover:text-red-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Pengumuman
        </a>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Header -->
    <div class="mb-8">
        @if($announcement->is_important)
            <span class="px-3 py-1 bg-red-600 text-white text-sm font-bold rounded-full">
                <i class="fas fa-star mr-1"></i>PENTING
            </span>
        @endif
        
        <h1 class="text-4xl font-bold text-gray-900 mt-4 mb-4">{{ $announcement->title }}</h1>
        
        <div class="flex flex-col gap-2 text-gray-600 text-sm">
            <span><i class="fas fa-calendar mr-2"></i>Dipublikasikan: {{ $announcement->created_at->format('d F Y H:i') }}</span>
            @if($announcement->expires_at)
                <span><i class="fas fa-hourglass-end mr-2"></i>Berlaku hingga: {{ $announcement->expires_at->format('d F Y') }}</span>
            @endif
            <span><i class="fas fa-user mr-2"></i>Oleh: {{ $announcement->user->name }}</span>
        </div>
    </div>

    <!-- Content -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($announcement->content)) !!}
        </div>
    </div>

    <!-- Attachment -->
    @if($announcement->attachment)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <p class="text-sm font-semibold text-gray-700 mb-3">
                <i class="fas fa-paperclip mr-2"></i>File Lampiran
            </p>
            <a href="{{ asset('storage/' . $announcement->attachment) }}" download target="_blank" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-download mr-2"></i>Download Lampiran
            </a>
        </div>
    @endif

    <!-- Edit/Delete Buttons (if admin) -->
    @if(auth()->check() && auth()->user()->id === $announcement->user_id)
        <div class="flex gap-4 mb-8 border-t pt-4">
            <a href="{{ route('announcements.edit', $announcement) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
    @endif

    <!-- CTA -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg p-8 text-center">
        <h2 class="text-2xl font-bold mb-4">Ada Pertanyaan?</h2>
        <p class="mb-6">Hubungi kami untuk informasi lebih lanjut tentang pengumuman ini.</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-red-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Hubungi Kami <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>

@endsection
