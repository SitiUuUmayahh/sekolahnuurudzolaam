# Dokumentasi Website Sekolah Nuurudzolaam

## 📋 Daftar Isi
1. [Pengenalan](#pengenalan)
2. [Fitur-Fitur Utama](#fitur-fitur-utama)
3. [Panduan Pengguna](#panduan-pengguna)
4. [Admin Panel](#admin-panel)
5. [Troubleshooting](#troubleshooting)

## 🎯 Pengenalan

Website Sekolah Nuurudzolaam adalah platform digital yang dirancang untuk:
- **Menyebarkan informasi** kepada orang tua, guru, dan masyarakat
- **Mengelola dokumentasi** kegiatan sekolah secara terpusat
- **Memudahkan pendaftaran** siswa baru secara online
- **Meningkatkan transparansi** informasi sekolah

## ✨ Fitur-Fitur Utama

### 1. **Halaman Beranda (Homepage)**
- Menampilkan statistik sekolah (jumlah siswa, guru, tingkat kelulusan)
- Pengumuman terbaru dan penting
- Berita/artikel terbaru
- Acara mendatang
- Galeri foto terbaru
- Call-to-action untuk pendaftaran

### 2. **Manajemen Berita & Artikel**
Fitur untuk menampilkan dan mengelola berita sekolah:
- **Buat Artikel**: Guru/admin dapat membuat artikel dengan kategori (Berita, Prestasi, Kegiatan, Edukasi)
- **Upload Gambar**: Setiap artikel dapat dilengkapi dengan gambar
- **Filter Kategori**: Pengunjung dapat menyaring berita berdasarkan kategori
- **Publikasi/Draft**: Artikel dapat disimpan sebagai draft sebelum dipublikasikan

### 3. **Manajemen Acara & Event**
Mengelola jadwal kegiatan dan acara sekolah:
- **Buat Event**: Tambahkan acara dengan tanggal mulai dan berakhir
- **Lokasi Event**: Tentukan lokasi acara
- **Status Event**: Tandai sebagai upcoming, ongoing, atau completed
- **Deskripsi Detail**: Berikan deskripsi lengkap tentang acara

### 4. **Galeri Foto**
Menampilkan dokumentasi visual kegiatan sekolah:
- **Kategorisasi**: Organisir foto berdasarkan kategori (Kegiatan, Prestasi, dll)
- **Filter Kategori**: Pengunjung dapat melihat foto berdasarkan kategori tertentu
- **Galeri Responsif**: Tampilan yang bagus di semua perangkat

### 5. **Pengumuman**
Fitur untuk menyampaikan informasi penting:
- **Pengumuman Penting**: Tandai pengumuman yang kritis dengan badge "PENTING"
- **Lampiran File**: Tambahkan file pendukung (PDF, Word, Excel, PowerPoint)
- **Waktu Berlaku**: Tentukan kapan pengumuman tidak lagi berlaku
- **Notifikasi Visual**: Pengumuman penting ditampilkan di atas

### 6. **Pendaftaran Siswa Baru**
Sistem pendaftaran online yang lengkap:
- **Form Komprehensif**: Mengumpulkan data pribadi, orangtua, dan akademik
- **Upload Dokumen**: Siswa dapat mengunggah dokumen pendukung (Ijazah, Akta, Foto)
- **Verifikasi**: Admin dapat melihat dan menyetujui/menolak pendaftaran
- **Status Real-time**: Calon siswa dapat melihat status pendaftaran mereka

### 7. **Halaman Tentang Sekolah**
Informasi detail tentang sekolah:
- **Visi & Misi**: Tampilkan visi dan misi sekolah
- **Nilai-Nilai**: Jelaskan nilai-nilai inti sekolah
- **Statistik**: Jumlah siswa, guru, tahun berdiri
- **Sambutan Kepala Sekolah**: Pesan dari kepala sekolah

### 8. **Halaman Kontak**
Memudahkan komunikasi dengan sekolah:
- **Form Kontak**: Pengunjung dapat mengirim pesan
- **Informasi Kontak**: Tampilkan alamat, telepon, email
- **Jam Operasional**: Informasi jam buka sekolah
- **Media Sosial**: Link ke akun media sosial sekolah
- **FAQ**: Jawaban untuk pertanyaan umum

## 📖 Panduan Pengguna

### Mengakses Website

**URL Default**: `http://localhost:8000`

### Login Admin

1. Buka halaman login (biasanya di `/login`)
2. Gunakan kredensial:
   - Email: `admin@sekolah.ac.id`
   - Password: `password123`
3. Setelah login, Anda akan melihat menu admin

### Membuat Artikel

1. Klik menu "Berita" di admin panel
2. Klik tombol "Buat Artikel Baru"
3. Isi form:
   - **Judul**: Nama artikel
   - **Kategori**: Pilih dari Berita, Prestasi, Kegiatan, atau Edukasi
   - **Isi Artikel**: Tuliskan konten artikel
   - **Gambar**: Upload gambar (opsional)
   - **Status**: Pilih "Dipublikasikan" atau "Draft"
4. Klik "Simpan Artikel"

### Membuat Event

1. Klik menu "Acara" di admin panel
2. Klik tombol "Buat Event Baru"
3. Isi form dengan:
   - Judul event
   - Deskripsi event
   - Tanggal mulai
   - Tanggal berakhir (opsional)
   - Lokasi
   - Gambar (opsional)
4. Klik "Simpan Event"

### Mengunggah Galeri Foto

1. Klik menu "Galeri" di admin panel
2. Klik tombol "Unggah Foto"
3. Isi:
   - Judul foto
   - Kategori
   - Pilih file gambar
   - Deskripsi (opsional)
4. Klik "Unggah"

### Membuat Pengumuman

1. Klik menu "Pengumuman" di admin panel
2. Klik tombol "Buat Pengumuman"
3. Isi:
   - Judul pengumuman
   - Isi pengumuman
   - Centang "Penting" jika perlu
   - Tanggal berlaku sampai (opsional)
   - Lampiran file (opsional)
4. Klik "Simpan"

### Mengelola Pendaftaran Siswa

1. Klik menu "Pendaftaran" di admin panel
2. Lihat daftar pendaftaran yang masuk
3. Klik detail pendaftaran untuk melihat data lengkap
4. Pilih "Setujui" atau "Tolak" untuk memproses

## 🔒 Admin Panel

### Akses Admin

1. Login dengan akun admin
2. Dari sini Anda bisa mengelola:
   - **Berita/Artikel**: Buat, edit, hapus artikel
   - **Acara**: Tambah, ubah, atau hapus event
   - **Galeri**: Kelola foto dan kategori
   - **Pengumuman**: Posting pengumuman penting
   - **Pendaftaran**: Review pendaftaran siswa baru

### Hak Akses

- **Admin**: Akses penuh ke semua fitur
- **Guru**: Dapat membuat dan mengelola konten (dengan setting tertentu)
- **Pengunjung**: Hanya bisa melihat konten publik dan mengirim pendaftaran

## 🔧 Troubleshooting

### Error "Database Connection Error"

**Solusi**:
1. Pastikan database sudah dibuat
2. Periksa file `.env` untuk konfigurasi database
3. Jalankan `php artisan migrate` untuk membuat tabel

### Gambar Tidak Menampilkan

**Solusi**:
1. Pastikan file sudah diupload ke folder `storage/app/public`
2. Jalankan `php artisan storage:link`
3. Refresh halaman browser

### Pendaftaran Tidak Tersimpan

**Solusi**:
1. Periksa validasi form di browser console
2. Pastikan semua field wajib sudah diisi
3. Pastikan ukuran file tidak melebihi batas

### File Lampiran Tidak Terunduh

**Solusi**:
1. Pastikan file ada di lokasi `storage/app/public/attachments`
2. Periksa permission folder
3. Jalankan `php artisan storage:link` ulang

## 📱 Fitur Mobile-Friendly

Website ini responsif dan dapat diakses dengan baik di:
- Desktop
- Tablet
- Smartphone

## 🔄 Backup & Maintenance

### Backup Database
```bash
php artisan backup:run
```

### Restart Server
```bash
php artisan serve
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

## 📧 Dukungan

Untuk pertanyaan atau masalah teknis, hubungi:
- Email: info@sekolah.ac.id
- Telepon: +62 (123) 456-789

---

**Terakhir diperbarui**: 23 April 2026
**Versi**: 1.0.0
