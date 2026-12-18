<?php

use App\Http\Controllers\AdminContactController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Form kontak
Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| Authentication & Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard bawaan Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')
      ->name('dashboard');

    // Pengaturan profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| Praktikum Routes
|--------------------------------------------------------------------------
*/

Route::prefix('post')
    ->middleware('auth')
    ->group(function () {

        // Dashboard praktikum khusus admin
        Route::get('dashboard', [DashboardController::class, 'index'])
            ->middleware('admin')
            ->name('post.dashboard');

        // Profil saya
        Route::get('profile-saya', function () {
            return view('post.profile-saya');
        })->name('post.profile-saya');


        /*
        |--------------------------------------------------------------------------
        | Admin Routes
        |--------------------------------------------------------------------------
        */

        Route::middleware('admin')->group(function () {

            // Dashboard - Clear Cache
            Route::post(
                'dashboard/clear-cache',
                [DashboardController::class, 'clearCache']
            )->name('post.dashboard.clear-cache');


            // Project - CRUD
            Route::resource('projects', ProjectController::class);


            // Project - Trash
            Route::get(
                'projects-trash',
                [ProjectController::class, 'trash']
            )->name('projects.trash');


            // Project - Restore
            Route::patch(
                'projects/{id}/restore',
                [ProjectController::class, 'restore']
            )->name('projects.restore');


            // Project - Permanent Delete
            Route::delete(
                'projects/{id}/force-delete',
                [ProjectController::class, 'forceDelete']
            )->name('projects.forceDelete');


            // Project - Upload Gallery
            Route::post(
                'projects/{project}/gallery',
                [ProjectGalleryController::class, 'store']
            )->name('projects.gallery.store');


            // Project - Delete Gallery
            Route::delete(
                'projects/{project}/gallery/{image}',
                [ProjectGalleryController::class, 'destroy']
            )->name('projects.gallery.destroy');


            // Pesan masuk
            Route::get(
                'contacts',
                [AdminContactController::class, 'index']
            )->name('contacts.index');

        });

    });


/*
|--------------------------------------------------------------------------
| Breeze Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';