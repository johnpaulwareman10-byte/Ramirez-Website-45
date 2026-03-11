<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Http\Requests\StoreGalleryRequest; // This is the correct import for your store method
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // This is the correct import for the trait

class GalleryController extends Controller
{
    use AuthorizesRequests; // Add this trait

    /**
     * Display a listing of the gallery photos.
     */
    public function index(Request $request): View
    {
        $photos = Gallery::query()
            ->with('user')
            ->filter($request->only(['search', 'filter']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('gallery', compact('photos'));
    }

    /**
     * Store a newly created photo.
     */
    public function store(StoreGalleryRequest $request): RedirectResponse
    {
        $request->user()->galleries()->create($request->validatedDataWithImage());

        return back()->with('success', 'Photo uploaded successfully!');
    }

    /**
     * Remove the photo.
     */
    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->authorize('delete', $gallery);

        $gallery->delete();

        return redirect()->route('gallery.index')->with('success', 'Photo removed!');
    }
}