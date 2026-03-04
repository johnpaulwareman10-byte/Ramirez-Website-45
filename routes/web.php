<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GalleryController;
use App\Models\User;
use App\Models\Gallery;
use Illuminate\Support\Facades\Route;

// 1. Home Page - The public landing page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. Gallery Index - Publicly viewable by everyone
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

// 3. Dashboard - Entry point for authenticated users
// Updated to include user list and gallery count
Route::get('/dashboard', function () {
    $users = User::all(); 
    $photoCount = Gallery::count(); 
    
    return view('dashboard', compact('users', 'photoCount'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 4. Authenticated Routes Group
Route::middleware('auth')->group(function () {
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gallery Actions (Private: Only for logged-in users)
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
});

require __DIR__.'/auth.php';
