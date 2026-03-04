<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $photos = Gallery::query()
            ->with('user') // Eager load to prevent N+1 queries
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('caption', 'LIKE', "%{$search}%");
                });
            })
            // Filter for current user's photos if they click "My Photos"
            ->when($request->get('filter') === 'mine' && auth()->check(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(12)
            ->withQueryString(); 

        return view('gallery', compact('photos'));
    }

    public function store(Request $request): RedirectResponse
{
    // 1. Validation: Ensure it's an image and not too large
    $validated = $request->validate([
        'title'   => 'required|string|max:255',
        'caption' => 'required|string',
        'image'   => 'required|image|mimes:jpeg,png,jpg|max:2048', // 2MB Max
    ]);

    // 2. Handle File Upload
    if ($request->hasFile('image')) {
        // This stores the file in: storage/app/public/gallery/
        $path = $request->file('image')->store('gallery', 'public');
        
        // Save the path to the database
        $validated['image_url'] = $path;
    }

    // 3. Associate with User and Save
    $request->user()->photos()->create($validated);

    return back()->with('success', 'Photo uploaded successfully!');
}

    public function destroy(Gallery $gallery): RedirectResponse
    {
        // Authorization check
        if ($gallery->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'Photo removed!');
    }
}