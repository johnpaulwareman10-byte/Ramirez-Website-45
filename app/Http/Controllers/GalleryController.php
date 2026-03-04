<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
/**
 * Display all photos with search functionality
 */
public function index(Request $request): View
{
    // Start a query on the Gallery model
    $query = \App\Models\Gallery::query();

    // Check if a search term was provided in the URL (?search=...)
    if ($request->filled('search')) {
        $search = $request->get('search');
        
        $query->where(function($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('caption', 'LIKE', "%{$search}%");
        });
    }

    // Get the results, sorted by the most recent upload
    $photos = $query->latest()->get();

    return view('gallery', compact('photos'));
}

    /**
     * Store photo details and handle file upload
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        }

        Gallery::create([
            'title' => $request->title,
            'caption' => $request->caption,
            'image_url' => $imageName, 
        ]);

        return back()->with('success', 'Photo uploaded successfully!');
    }

    /**
     * Delete a photo and its associated file
     */
    public function destroy($id): RedirectResponse
    {
        $photo = Gallery::findOrFail($id);

        $imagePath = public_path('images/' . $photo->image_url);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $photo->delete();

        return redirect('/gallery')->with('success', 'Photo removed from gallery!');
    }
}