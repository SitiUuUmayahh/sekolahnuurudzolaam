@extends('layouts.app')

@section('title', 'Pengumuman - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-bold">Pengumuman Terbaru</h1>
        <p class="text-gray-100 mt-2">Informasi penting dari sekolah untuk Anda</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            @forelse($announcements as $announcement)
                <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                    @if($announcement->is_important)
                        <span class="inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-3">
                            <i class="fas fa-star mr-1"></i>PENTING
                        </span>
                    @endif
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $announcement->title }}</h2>
                    <div class="flex flex-wrap gap-4 text-sm text-gray-500 mb-4">
                        <span><i class="fas fa-calendar mr-2"></i>{{ $announcement->created_at->format('d M Y') }}</span>
                        @if($announcement->expires_at)
                            <span><i class="fas fa-hourglass-end mr-2"></i>Berlaku hingga: {{ $announcement->expires_at->format('d M Y') }}</span>
                        @endif
                    </div>
                    
                    <div class="prose prose-sm max-w-none mb-4">
                        {!! nl2br(e($announcement->content)) !!}
                    </div>

                    @if($announcement->attachment)
                        <a href="{{ asset('storage/' . $announcement->attachment) }}" target="_blank" class="inline-block bg-red-100 text-red-600 px-4 py-2 rounded-lg hover:bg-red-200 transition">
                            <i class="fas fa-download mr-2"></i>Download Lampiran
                        </a>
                    @endif

                    <a href="{{ route('announcements.show', $announcement) }}" class="block text-red-600 font-semibold hover:text-red-700 mt-4">
                        Baca Selengkapnya <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                    <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-500">Belum ada pengumuman</p>
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="mt-8">
                {{ $announcements->links() }}
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="space-y-6">
            <!-- Filter Important -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="font-bold text-lg mb-4">Pengumuman Penting</h3>
                <div class="space-y-2">
                    @php
                        $importantAnnouncements = $announcements->where('is_important', true)->take(5);
                    @endphp
                    @forelse($importantAnnouncements as $important)
                        <a href="{{ route('announcements.show', $important) }}" class="block p-2 hover:bg-red-50 rounded transition">
                            <span class="text-red-600 text-xs font-bold">★</span>
                            <span class="text-sm text-gray-700">{{ Str::limit($important->title, 50) }}</span>
                        </a>
                    @empty
                        <p class="text-gray-500 text-sm">Tidak ada pengumuman penting</p>
                    @endforelse
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-gradient-to-br from-red-600 to-red-700 text-white rounded-lg shadow-lg p-6">
                <h3 class="font-bold text-lg mb-4">Informasi Penting</h3>
                <p class="text-sm mb-4">Ikuti terus pengumuman kami untuk mendapatkan informasi terbaru tentang kegiatan sekolah.</p>
                <a href="{{ route('contact') }}" class="inline-block bg-white text-red-600 px-4 py-2 rounded font-semibold hover:bg-gray-100 transition text-sm">
                    Hubungi Kami
                </a>
            </div>
        </aside>
    </div>
</div>

@endsection
