@extends('layouts.app')

@section('title', 'Pendaftaran Siswa Baru - Sekolah Nuurudzolaam')

@section('content')

<div class="max-w-4xl mx-auto px-4 py-16">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Pendaftaran Siswa Baru</h1>
            <p class="text-gray-600">Mohon isi formulir berikut dengan data yang valid dan lengkap</p>
        </div>

        <form action="{{ route('registrations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-gray-50 p-6 rounded-lg">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Data Pribadi Siswa</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Full Name -->
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                        @error('full_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Birth Date -->
                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir *</label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                        @error('birth_date') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin *</label>
                        <select id="gender" name="gender" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                            <option value="">-- Pilih --</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Grade Apply -->
                    <div>
                        <label for="grade_apply" class="block text-sm font-medium text-gray-700 mb-2">Tingkat yang Didaftar *</label>
                        <select id="grade_apply" name="grade_apply" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                            <option value="">-- Pilih --</option>
                            <option value="Kelas 1" {{ old('grade_apply') == 'Kelas 1' ? 'selected' : '' }}>Kelas 1</option>
                            <option value="Kelas 2" {{ old('grade_apply') == 'Kelas 2' ? 'selected' : '' }}>Kelas 2</option>
                            <option value="Kelas 3" {{ old('grade_apply') == 'Kelas 3' ? 'selected' : '' }}>Kelas 3</option>
                            <option value="Kelas 4" {{ old('grade_apply') == 'Kelas 4' ? 'selected' : '' }}>Kelas 4</option>
                            <option value="Kelas 5" {{ old('grade_apply') == 'Kelas 5' ? 'selected' : '' }}>Kelas 5</option>
                            <option value="Kelas 6" {{ old('grade_apply') == 'Kelas 6' ? 'selected' : '' }}>Kelas 6</option>
                        </select>
                        @error('grade_apply') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                        @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                        @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Address -->
                <div class="mt-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap *</label>
                    <textarea id="address" name="address" rows="3" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                        required>{{ old('address') }}</textarea>
                    @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Parent Data -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Data Orang Tua/Wali</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Parent Name -->
                    <div>
                        <label for="parent_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Orang Tua *</label>
                        <input type="text" id="parent_name" name="parent_name" value="{{ old('parent_name') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                        @error('parent_name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Parent Phone -->
                    <div>
                        <label for="parent_phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon Orang Tua *</label>
                        <input type="tel" id="parent_phone" name="parent_phone" value="{{ old('parent_phone') }}" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                            required>
                        @error('parent_phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Tambahan</h2>
                
                <div>
                    <label for="additional_info" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Tambahan</label>
                    <textarea id="additional_info" name="additional_info" rows="4" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent"
                        placeholder="Tuliskan informasi tambahan atau pertanyaan Anda di sini...">{{ old('additional_info') }}</textarea>
                </div>
            </div>

            <!-- Files -->
            <div class="bg-gray-50 p-6 rounded-lg">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Dokumen Pendukung</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Ijazah -->
                    <div>
                        <label for="file_ijazah" class="block text-sm font-medium text-gray-700 mb-2">Ijazah (PDF/JPG)</label>
                        <input type="file" id="file_ijazah" name="file_ijazah" accept=".pdf,.jpg,.jpeg,.png" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Maks. 5 MB</p>
                        @error('file_ijazah') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Akta -->
                    <div>
                        <label for="file_akta" class="block text-sm font-medium text-gray-700 mb-2">Akta Kelahiran (PDF/JPG)</label>
                        <input type="file" id="file_akta" name="file_akta" accept=".pdf,.jpg,.jpeg,.png" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Maks. 5 MB</p>
                        @error('file_akta') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <!-- Photo -->
                    <div>
                        <label for="file_photo" class="block text-sm font-medium text-gray-700 mb-2">Foto Calon Siswa (JPG)</label>
                        <input type="file" id="file_photo" name="file_photo" accept=".jpg,.jpeg,.png" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Maks. 2 MB, ukuran 4x6</p>
                        @error('file_photo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex flex-col md:flex-row gap-4 justify-center pt-4">
                <a href="{{ route('home') }}" class="px-8 py-3 border-2 border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 transition text-center">
                    Kembali
                </a>
                <button type="submit" class="px-8 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
