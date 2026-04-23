@extends('layouts.app')

@section('title', 'Acara & Event - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-bold">Acara & Event</h1>
        <p class="text-gray-100 mt-2">Jadwal kegiatan dan acara sekolah</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="space-y-6">
        @forelse($events as $event)
            <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
                <div class="md:flex">
                    @if($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="w-full md:w-64 h-64 object-cover">
                    @else
                        <div class="w-full md:w-64 h-64 bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-5xl text-white"></i>
                        </div>
                    @endif
                    
                    <div class="flex-1 p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="px-3 py-1 bg-red-100 text-red-600 text-xs font-bold rounded-full">
                                {{ $event->status }}
                            </span>
                        </div>

                        <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ $event->title }}</h2>
                        <p class="text-gray-600 mb-4">{{ Str::limit($event->description, 200) }}</p>

                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <p><i class="fas fa-calendar text-red-600 mr-3"></i>{{ $event->start_date->format('d F Y - H:i') }}
                                @if($event->end_date)
                                    s/d {{ $event->end_date->format('d F Y - H:i') }}
                                @endif
                            </p>
                            @if($event->location)
                                <p><i class="fas fa-map-marker-alt text-red-600 mr-3"></i>{{ $event->location }}</p>
                            @endif
                        </div>

                        <a href="{{ route('events.show', $event) }}" class="inline-block bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                            Detail Event <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-calendar text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500 text-lg">Belum ada acara yang dijadwalkan</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $events->links() }}
    </div>
</div>

@endsection
