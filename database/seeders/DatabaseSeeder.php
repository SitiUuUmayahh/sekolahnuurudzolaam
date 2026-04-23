<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Article;
use App\Models\Event;
use App\Models\Announcement;
use App\Models\SchoolInfo;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.ac.id',
            'password' => bcrypt('password123'),
        ]);

        // Create school info
        SchoolInfo::create([
            'school_name' => 'Sekolah Nuurudzolaam',
            'school_description' => 'Sekolah dengan komitmen memberikan pendidikan berkualitas untuk generasi penerus bangsa.',
            'address' => 'Jln. Pendidikan No. 123, Kota Anda',
            'email' => 'info@sekolah.ac.id',
            'phone' => '+62 (123) 456-789',
            'website' => 'https://sekolah.ac.id',
            'principal_name' => 'Dr. H. Nama Kepala Sekolah',
            'established_year' => '2010',
            'total_students' => 500,
            'total_teachers' => 50,
            'vision' => 'Menjadi sekolah yang berdedikasi dalam mengembangkan potensi siswa melalui pendidikan berkualitas, inovatif, dan berorientasi pada nilai-nilai kemanusiaan serta keberlanjutan lingkungan.',
            'mission' => 'Memberikan pendidikan berkualitas yang mengembangkan akademik dan karakter, menciptakan lingkungan belajar yang aman, dan mengembangkan keterampilan abad 21.',
            'values' => 'Integritas, Keunggulan, dan Kolaborasi',
        ]);

        // Create sample articles
        Article::create([
            'title' => 'Program Unggulan Sekolah Nuurudzolaam Tahun 2026',
            'slug' => 'program-unggulan-2026',
            'content' => 'Kami menghadirkan berbagai program unggulan untuk meningkatkan kualitas pembelajaran siswa. Program ini dirancang untuk mengembangkan kompetensi akademik dan keterampilan abad 21.',
            'category' => 'Berita',
            'user_id' => $admin->id,
            'status' => 'published',
        ]);

        Article::create([
            'title' => 'Prestasi Gemilang Siswa Sekolah Nuurudzolaam',
            'slug' => 'prestasi-siswa',
            'content' => 'Siswa-siswa kami telah meraih berbagai penghargaan di tingkat kota, provinsi, bahkan nasional. Prestasi ini membuktikan komitmen kami terhadap keunggulan akademik dan non-akademik.',
            'category' => 'Prestasi',
            'user_id' => $admin->id,
            'status' => 'published',
        ]);

        // Create sample events
        Event::create([
            'title' => 'Upacara Bendera Mingguan',
            'slug' => 'upacara-bendera',
            'description' => 'Upacara bendera diadakan setiap hari Senin untuk membangun karakter dan disiplin siswa.',
            'start_date' => now()->addDays(2)->setTime(7, 0),
            'user_id' => $admin->id,
            'status' => 'upcoming',
            'location' => 'Lapangan Sekolah',
        ]);

        Event::create([
            'title' => 'Festival Pendidikan dan Seni 2026',
            'slug' => 'festival-seni-2026',
            'description' => 'Acara tahunan yang menampilkan berbagai kegiatan edukatif, pertunjukan seni, dan pameran karya siswa.',
            'start_date' => now()->addDays(10)->setTime(9, 0),
            'end_date' => now()->addDays(10)->setTime(16, 0),
            'user_id' => $admin->id,
            'status' => 'upcoming',
            'location' => 'Aula Sekolah',
        ]);

        // Create sample announcements
        Announcement::create([
            'title' => 'Pendaftaran Siswa Baru Dibuka',
            'content' => 'Kami dengan senang hati membuka pendaftaran siswa baru untuk tahun ajaran 2026/2027. Bagi calon siswa yang tertarik, silakan kunjungi halaman pendaftaran kami.',
            'user_id' => $admin->id,
            'is_important' => true,
            'status' => 'published',
        ]);

        Announcement::create([
            'title' => 'Jadwal Libur Semester Gasal',
            'content' => 'Libur semester gasal akan dilaksanakan mulai tanggal 15 Desember 2026 hingga 3 Januari 2027. Semua siswa dan guru diharapkan memanfaatkan waktu ini dengan baik.',
            'user_id' => $admin->id,
            'is_important' => false,
            'expires_at' => now()->addMonths(3),
            'status' => 'published',
        ]);
    }
}
