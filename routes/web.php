<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GalleryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

// The Gallery landing page (visible to everyone)
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');


/*
|--------------------------------------------------------------------------
| Authenticated Routes (Requires Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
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
        Route::delete('/gallery/{photo}', 'destroy')->name('gallery.destroy');
    });

});

require __DIR__.'/auth.php';