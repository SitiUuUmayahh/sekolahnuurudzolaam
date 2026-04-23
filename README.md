# Website Sekolah Nuurudzolaam

Platform digital sekolah yang komprehensif untuk mengelola informasi, pendaftaran siswa, dan dokumentasi kegiatan sekolah.

## 🚀 Fitur Utama

### 1. **Manajemen Konten**
- ✅ Berita & Artikel dengan kategori
- ✅ Acara & Event dengan jadwal
- ✅ Galeri foto terorganisir
- ✅ Pengumuman penting dengan lampiran

### 2. **Pendaftaran Siswa Online**
- ✅ Form pendaftaran lengkap
- ✅ Upload dokumen pendukung
- ✅ Verifikasi dan persetujuan online
- ✅ Email notifikasi otomatis

### 3. **Manajemen Admin**
- ✅ Dashboard admin
- ✅ Kelola semua konten
- ✅ Kelola pendaftaran siswa
- ✅ Lihat statistik sekolah

### 4. **Website Responsif**
- ✅ Mobile-friendly design
- ✅ Fast loading
- ✅ SEO optimized

## 🛠️ Instalasi & Setup

### Prerequisites
- PHP 8.1+
- Composer
- MySQL/MariaDB
- Node.js (untuk assets)

### Langkah Instalasi

1. **Clone Repository**
```bash
cd d:\sekolahnuurudzolaam
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sekolah_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan Migrasi**
```bash
php artisan migrate
php artisan db:seed
```

6. **Link Storage**
```bash
php artisan storage:link
```

7. **Build Assets**
```bash
npm run dev
```

8. **Jalankan Server**
```bash
php artisan serve
```

Akses website di: `http://localhost:8000`

## 👤 Akun Default

**Admin:**
- Email: `admin@sekolah.ac.id`
- Password: `password123`

## 📁 Struktur Folder

```
sekolahnuurudzolaam/
├── app/
│   ├── Models/              # Database models
│   └── Http/
│       └── Controllers/     # Controllers
├── database/
│   ├── migrations/          # Migrasi database
│   └── seeders/             # Data seeder
├── resources/
│   └── views/              # Blade templates
├── routes/                 # Web routes
└── storage/
    └── app/
        └── public/         # Uploaded files
```

## 🎨 Customization

### Mengubah Warna Tema
Edit di `resources/views/layouts/app.blade.php`:
```html
<!-- Ubah warna red-600 ke warna lain -->
<div class="bg-red-600">...</div>
```

### Menambah Menu
Edit di `resources/views/layouts/app.blade.php`:
```html
<a href="{{ route('menu-baru') }}">Menu Baru</a>
```

### Menambah Kategori Artikel
Edit di `resources/views/articles/create.blade.php`:
```html
<option value="Kategori Baru">Kategori Baru</option>
```

## 🔐 Security

- ✅ Password hashing dengan bcrypt
- ✅ CSRF protection
- ✅ SQL injection prevention
- ✅ XSS protection

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000] [2006] MySQL server has gone away"
```bash
# Periksa koneksi database di .env
php artisan tinker
DB::connection()->getPdo();
```

### Error: "Call to undefined function storage_path()"
```bash
php artisan storage:link
```

### Error: "Route [home] not defined"
```bash
php artisan route:clear
php artisan route:cache
```

## 📝 Changelog

### Version 1.0.0 (2026-04-23)
- ✅ Initial release
- ✅ Semua fitur dasar selesai
- ✅ Responsive design
- ✅ Admin panel

## 📧 Support

Untuk pertanyaan atau bantuan:
- Email: info@sekolah.ac.id
- Telepon: +62 (123) 456-789

## 📄 License

Developed for Sekolah Nuurudzolaam

---

**Dibuat dengan ❤️ untuk Pendidikan**
**Last Updated: 23 April 2026**
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
