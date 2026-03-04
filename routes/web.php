<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GalleryController;
use App\Models\User;
use App\Models\Gallery;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Gallery Index remains public so family can view without logging in
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');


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
        Route::delete('/gallery/{photo}', 'destroy')->name('gallery.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Login, Register, Logout, etc.)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';