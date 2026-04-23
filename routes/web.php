<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\StudentRegistrationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-sekolah', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/kontak', [HomeController::class, 'sendContact'])->name('contact.send');

// Articles
Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Events
Route::get('/acara', [EventController::class, 'index'])->name('events.index');
Route::get('/acara/{event}', [EventController::class, 'show'])->name('events.show');

// Galleries
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galeri/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');

// Announcements
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Student Registration
Route::get('/pendaftaran', [StudentRegistrationController::class, 'create'])->name('registrations.create');
Route::post('/pendaftaran', [StudentRegistrationController::class, 'store'])->name('registrations.store');

// Admin Routes (Authenticated)
Route::middleware(['auth'])->group(function () {
    // Articles
    Route::post('/admin/berita', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/admin/berita/buat', [ArticleController::class, 'create'])->name('articles.create');
    Route::get('/admin/berita/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/admin/berita/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/admin/berita/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

    // Events
    Route::post('/admin/acara', [EventController::class, 'store'])->name('events.store');
    Route::get('/admin/acara/buat', [EventController::class, 'create'])->name('events.create');
    Route::get('/admin/acara/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/admin/acara/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/admin/acara/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // Galleries
    Route::post('/admin/galeri', [GalleryController::class, 'store'])->name('galleries.store');
    Route::get('/admin/galeri/buat', [GalleryController::class, 'create'])->name('galleries.create');
    Route::get('/admin/galeri/{gallery}/edit', [GalleryController::class, 'edit'])->name('galleries.edit');
    Route::put('/admin/galeri/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
    Route::delete('/admin/galeri/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

    // Announcements
    Route::post('/admin/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/admin/pengumuman/buat', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::get('/admin/pengumuman/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/admin/pengumuman/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/admin/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Student Registrations
    Route::get('/admin/pendaftaran', [StudentRegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/admin/pendaftaran/{registration}', [StudentRegistrationController::class, 'show'])->name('registrations.show');
    Route::post('/admin/pendaftaran/{registration}/setujui', [StudentRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/admin/pendaftaran/{registration}/tolak', [StudentRegistrationController::class, 'reject'])->name('registrations.reject');
    Route::delete('/admin/pendaftaran/{registration}', [StudentRegistrationController::class, 'destroy'])->name('registrations.destroy');
});
