<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Announcement;
use App\Models\SchoolInfo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $schoolInfo = SchoolInfo::first();
        $latestArticles = Article::where('status', 'published')->latest()->limit(6)->get();
        $upcomingEvents = Event::where('status', 'upcoming')->latest('start_date')->limit(3)->get();
        $recentGalleries = Gallery::where('status', 'published')->latest()->limit(6)->get();
        $announcements = Announcement::where('status', 'published')
            ->where(function($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now()->toDateString());
            })
            ->orderBy('is_important', 'desc')
            ->latest()
            ->limit(5)
            ->get();

        return view('home', compact('schoolInfo', 'latestArticles', 'upcomingEvents', 'recentGalleries', 'announcements'));
    }

    public function about()
    {
        $schoolInfo = SchoolInfo::first();
        return view('about', compact('schoolInfo'));
    }

    public function contact()
    {
        $schoolInfo = SchoolInfo::first();
        return view('contact', compact('schoolInfo'));
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Bisa dikirim ke email atau disimpan ke database
        // Untuk sekarang, cukup redirect dengan pesan sukses
        
        return back()->with('success', 'Pesan Anda telah dikirim. Terima kasih telah menghubungi kami.');
    }
}
