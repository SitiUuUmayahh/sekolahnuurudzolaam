@extends('layouts.app')

@section('title', $event->title . ' - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gray-100 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <a href="{{ route('events.index') }}" class="text-red-600 hover:text-red-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Acara
        </a>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-12">
    <!-- Featured Image -->
    @if($event->image)
        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="w-full h-96 object-cover rounded-lg mb-8">
    @else
        <div class="w-full h-96 bg-gradient-to-br from-red-600 to-red-700 rounded-lg flex items-center justify-center mb-8">
            <i class="fas fa-calendar-alt text-6xl text-white"></i>
        </div>
    @endif

    <!-- Header -->
    <div class="mb-8">
        <span class="px-3 py-1 bg-red-100 text-red-600 text-sm font-bold rounded-full">
            {{ $event->status }}
        </span>
        
        <h1 class="text-4xl font-bold text-gray-900 mt-4 mb-4">{{ $event->title }}</h1>
        
        <!-- Event Details -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-2">Tanggal Mulai</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $event->start_date->format('d F Y') }}
                    </p>
                    <p class="text-gray-600">{{ $event->start_date->format('H:i') }}</p>
                </div>
                @if($event->end_date)
                <div>
                    <p class="text-gray-600 text-sm font-semibold mb-2">Tanggal Berakhir</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $event->end_date->format('d F Y') }}
                    </p>
                    <p class="text-gray-600">{{ $event->end_date->format('H:i') }}</p>
                </div>
                @endif
            </div>

            @if($event->location)
            <div class="mt-6 pt-6 border-t">
                <p class="text-gray-600 text-sm font-semibold mb-2">Lokasi</p>
                <p class="text-lg text-gray-900">
                    <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>{{ $event->location }}
                </p>
            </div>
            @endif
        </div>
    </div>

    <!-- Content -->
    <div class="prose prose-lg max-w-none mb-12 text-gray-700 leading-relaxed">
        {!! nl2br(e($event->description)) !!}
    </div>

    <!-- Edit/Delete Buttons (if admin) -->
    @if(auth()->check() && auth()->user()->id === $event->user_id)
        <div class="flex gap-4 mb-12 border-t pt-4">
            <a href="{{ route('events.edit', $event) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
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
        <h2 class="text-2xl font-bold mb-4">Tertarik Mengikuti Event Ini?</h2>
        <p class="mb-6">Hubungi kami untuk informasi lebih lanjut tentang cara mengikuti acara ini.</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-red-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Hubungi Kami
        </a>
    </div>
</div>

@endsection
