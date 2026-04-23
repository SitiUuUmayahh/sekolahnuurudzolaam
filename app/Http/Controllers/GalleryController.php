<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $categories = Gallery::where('status', 'published')
            ->distinct()
            ->pluck('category');
        
        $category = request('category');
        
        $galleries = Gallery::where('status', 'published');
        
        if ($category) {
            $galleries = $galleries->where('category', $category);
        }
        
        $galleries = $galleries->latest()->paginate(12);
        
        return view('galleries.index', compact('galleries', 'categories', 'category'));
    }

    public function show(Gallery $gallery)
    {
        return view('galleries.show', compact('gallery'));
    }

    public function create()
    {
        return view('galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'category' => 'required|string',
            'taken_at' => 'nullable|date',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('galleries', 'public');
            $validated['image'] = $path;
        }

        $validated['user_id'] = auth()->id();
        Gallery::create($validated);

        return redirect()->route('galleries.index')->with('success', 'Galeri berhasil dibuat');
    }

    public function edit(Gallery $gallery)
    {
        return view('galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $this->authorize('update', $gallery);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'category' => 'required|string',
            'taken_at' => 'nullable|date',
            'status' => 'required|in:draft,published',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('galleries', 'public');
            $validated['image'] = $path;
        }

        $gallery->update($validated);

        return redirect()->route('galleries.index')->with('success', 'Galeri berhasil diperbarui');
    }

    public function destroy(Gallery $gallery)
    {
        $this->authorize('delete', $gallery);
        $gallery->delete();

        return redirect()->route('galleries.index')->with('success', 'Galeri berhasil dihapus');
    }
}
