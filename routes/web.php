<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PhotoController; // Added this
use App\Models\User;
use App\Models\Gallery;
use Illuminate\Support\Facades\Route;

Route::post('/galleries', [GalleryController::class, 'store'])->name('galleries.store');

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Gallery Index remains public
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

// Photo routes - index is public
Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
Route::get('/photos/{photo}', [PhotoController::class, 'show'])->name('photos.show');

/*
|--------------------------------------------------------------------------
| Authenticated & Verified Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard with Stats
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'users' => User::all(),
            'photoCount' => Gallery::count(),
        ]);
    })->name('dashboard');

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Gallery Actions (Create/Delete)
    Route::controller(GalleryController::class)->group(function () {
        Route::post('/gallery', 'store')->name('gallery.store');
        Route::delete('/gallery/{gallery}', 'destroy')->name('gallery.destroy');
    });

    // Photo Actions (Create/Edit/Update/Delete)
    Route::controller(PhotoController::class)->group(function () {
        Route::get('/photos/create', 'create')->name('photos.create');
        Route::post('/photos', 'store')->name('photos.store');
        Route::get('/photos/{photo}/edit', 'edit')->name('photos.edit');
        Route::patch('/photos/{photo}', 'update')->name('photos.update');
        Route::delete('/photos/{photo}', 'destroy')->name('photos.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Login, Register, Logout, etc.)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';