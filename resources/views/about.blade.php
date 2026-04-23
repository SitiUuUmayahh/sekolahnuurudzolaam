@extends('layouts.app')

@section('title', 'Tentang Kami - Sekolah Nuurudzolaam')

@section('content')

<div class="bg-gradient-to-r from-red-600 to-red-700 text-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-4xl font-bold">Tentang Sekolah Kami</h1>
        <p class="text-gray-100 mt-2">Mengenal lebih jauh tentang visi dan misi kami</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <!-- School Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <i class="fas fa-graduation-cap text-4xl text-red-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Siswa Aktif</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $schoolInfo->total_students ?? '500+' }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <i class="fas fa-chalkboard-user text-4xl text-red-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Guru Profesional</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $schoolInfo->total_teachers ?? '50+' }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
            <i class="fas fa-calendar text-4xl text-red-600 mb-4"></i>
            <h3 class="font-bold text-lg mb-2">Tahun Berdiri</h3>
            <p class="text-3xl font-bold text-gray-900">{{ $schoolInfo->established_year ?? '2010' }}</p>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <!-- Vision -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-binoculars text-red-600 mr-3"></i>Visi Kami
            </h2>
            <p class="text-gray-600 leading-relaxed">
                {{ $schoolInfo->vision ?? 'Menjadi sekolah yang berdedikasi dalam mengembangkan potensi siswa melalui pendidikan berkualitas, inovatif, dan berorientasi pada nilai-nilai kemanusiaan serta keberlanjutan lingkungan.' }}
            </p>
        </div>

        <!-- Mission -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-target text-red-600 mr-3"></i>Misi Kami
            </h2>
            <ul class="text-gray-600 space-y-2">
                <li class="flex">
                    <i class="fas fa-check text-red-600 mr-3 mt-1"></i>
                    <span>Memberikan pendidikan berkualitas yang mengembangkan akademik dan karakter</span>
                </li>
                <li class="flex">
                    <i class="fas fa-check text-red-600 mr-3 mt-1"></i>
                    <span>Menciptakan lingkungan belajar yang aman, nyaman dan mendukung</span>
                </li>
                <li class="flex">
                    <i class="fas fa-check text-red-600 mr-3 mt-1"></i>
                    <span>Mengembangkan keterampilan abad 21 pada setiap siswa</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Values -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-heart text-red-600 mr-3"></i>Nilai-Nilai Kami
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h3 class="font-bold text-lg text-red-600 mb-2">Integritas</h3>
                <p class="text-gray-600">Kami percaya pada kejujuran, transparansi, dan kehormatan dalam setiap tindakan.</p>
            </div>
            <div>
                <h3 class="font-bold text-lg text-red-600 mb-2">Keunggulan</h3>
                <p class="text-gray-600">Kami berkomitmen untuk memberikan yang terbaik dalam setiap aspek pendidikan.</p>
            </div>
            <div>
                <h3 class="font-bold text-lg text-red-600 mb-2">Kolaborasi</h3>
                <p class="text-gray-600">Kami bekerja sama dengan siswa, orang tua, dan masyarakat untuk kesuksesan bersama.</p>
            </div>
        </div>
    </div>

    <!-- Principal Message -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg shadow-lg p-8">
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="md:w-32 flex-shrink-0">
                <div class="w-32 h-40 bg-white rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tie text-4xl text-red-600"></i>
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-bold mb-2">Sambutan Kepala Sekolah</h3>
                <p class="text-gray-100 mb-4">
                    Selamat datang di Sekolah Nuurudzolaam. Kami adalah institusi pendidikan yang berkomitmen untuk mengembangkan setiap siswa menjadi individu yang berpengetahuan, berketerampilan, dan berkarakter mulia. 
                </p>
                <p class="text-gray-100">
                    Dengan dukungan dari guru-guru profesional, fasilitas modern, dan kurikulum yang relevan, kami yakin dapat memberikan pendidikan terbaik untuk generasi penerus bangsa.
                </p>
                <p class="text-gray-100 mt-4 font-semibold">
                    - {{ $schoolInfo->principal_name ?? 'Kepala Sekolah' }}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
