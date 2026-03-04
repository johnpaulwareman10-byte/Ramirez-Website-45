<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class GalleryController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the gallery photos.
     */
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
            // Filter for current user's photos
            ->when($request->get('filter') === 'mine' && auth()->check(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('gallery', compact('photos'));
    }

    /**
     * Store a newly created photo in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validation
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'caption' => 'required|string',
            'image'   => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max
        ]);

        // 2. Handle File Upload
        if ($request->hasFile('image')) {
            // Stores in storage/app/public/gallery
            $path = $request->file('image')->store('gallery', 'public');
            $validated['image_url'] = $path;
        }

        // 3. Create the record via the user relationship
        // Assumes User model has a hasMany relationship named 'photos'
        $request->user()->photos()->create($validated);

        return back()->with('success', 'Photo uploaded successfully!');
    }

    /**
     * Remove the specified photo from storage.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        // 1. Authorization: Only the owner can delete
        if ($gallery->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Delete the physical file from storage
        if ($gallery->image_url && Storage::disk('public')->exists($gallery->image_url)) {
            Storage::disk('public')->delete($gallery->image_url);
        }

        // 3. Delete record from database
        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'Photo removed from gallery!');
    }
}