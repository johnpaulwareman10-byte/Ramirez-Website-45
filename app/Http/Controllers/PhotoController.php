<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Http\Requests\PhotoRequest; // Custom Form Request
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function index(): View
    {
        // Use paginate() instead of get() to handle large datasets
        return view('photos.index', [
            'photos' => Photo::latest()->paginate(12)
        ]);
    }

    public function store(PhotoRequest $request): RedirectResponse
    {
        // Logic handled in a dedicated Service or via Model attributes
        $request->user()->photos()->create($request->validatedWithImage());

        return redirect()->route('photos.index')->with('success', 'Photo uploaded.');
    }

    public function update(PhotoRequest $request, Photo $photo): RedirectResponse
    {
        $this->authorize('update', $photo);
        
        $photo->updateWithImage($request->validatedWithImage());

        return redirect()->route('photos.show', $photo)->with('success', 'Photo updated.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $this->authorize('delete', $photo);
        
        $photo->deleteWithImage(); // Logic moved to Model

        return redirect()->route('photos.index')->with('success', 'Photo deleted.');
    }
}