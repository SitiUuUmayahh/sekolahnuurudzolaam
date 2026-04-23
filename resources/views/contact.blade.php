@extends('layouts.app')

@section('title', 'Hubungi Kami - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-bold">Hubungi Kami</h1>
        <p class="text-gray-100 mt-2">Silakan hubungi kami jika Anda memiliki pertanyaan atau saran</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Contact Info -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <i class="fas fa-map-marker-alt text-3xl text-red-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Alamat</h3>
            <p class="text-gray-600">
                {{ $schoolInfo->address ?? 'Jln. Pendidikan No. 123, Kota' }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <i class="fas fa-phone text-3xl text-red-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Telepon</h3>
            <p class="text-gray-600">
                <a href="tel:{{ $schoolInfo->phone ?? '(+62) 123-456-789' }}" class="hover:text-red-600">
                    {{ $schoolInfo->phone ?? '(+62) 123-456-789' }}
                </a>
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <i class="fas fa-envelope text-3xl text-red-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Email</h3>
            <p class="text-gray-600">
                <a href="mailto:{{ $schoolInfo->email ?? 'info@sekolah.ac.id' }}" class="hover:text-red-600">
                    {{ $schoolInfo->email ?? 'info@sekolah.ac.id' }}
                </a>
            </p>
        </div>
    </div>

    <!-- Contact Form & Map -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Contact Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                        required>
                    @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                        required>
                    @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek *</label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                        required>
                    @error('subject') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan *</label>
                    <textarea id="message" name="message" rows="5" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                        required>{{ old('message') }}</textarea>
                    @error('message') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                </button>
            </form>
        </div>

        <!-- Information -->
        <div class="space-y-6">
            <!-- Business Hours -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-clock text-red-600 mr-2"></i>Jam Operasional
                </h3>
                <div class="space-y-2 text-gray-600">
                    <p><strong>Senin - Jumat:</strong> 07:00 - 16:00</p>
                    <p><strong>Sabtu:</strong> 07:00 - 12:00</p>
                    <p><strong>Minggu & Hari Libur:</strong> Tutup</p>
                </div>
            </div>

            <!-- Media Sosial -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-share-alt text-red-600 mr-2"></i>Ikuti Kami
                </h3>
                <div class="flex space-x-4">
                    <a href="#" class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white hover:bg-red-700 transition">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>

            <!-- FAQ -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-question-circle text-red-600 mr-2"></i>Pertanyaan Umum
                </h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="font-semibold text-gray-900">Bagaimana cara mendaftar?</p>
                        <p class="text-gray-600 text-xs">Klik tombol "Daftar Siswa" di halaman beranda dan isi formulir pendaftaran.</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Berapa biaya pendaftaran?</p>
                        <p class="text-gray-600 text-xs">Silakan hubungi kami untuk informasi detail biaya pendaftaran dan sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
