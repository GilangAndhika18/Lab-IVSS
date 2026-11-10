<?php

use App\Http\Controllers\Admin\MemberController; // Sesuaikan namespace controller Anda
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PublicationsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Public\PublicActivityController;
use App\Http\Controllers\Public\PublicMemberController;
use App\Http\Controllers\Public\PublicPublicationController;
use App\Http\Controllers\Public\PublicGalleryController;
use App\Http\Controllers\Public\HomePageController;
use App\Http\Controllers\Public\ProfileLabController;
use Illuminate\Support\Facades\Route;



// 1. Landing Page / Halaman Utama
Route::get('/', [HomePageController::class, 'index'])->name('home');

Route::get('/members', [PublicMemberController::class, 'index'])->name('member');
Route::get('/members/{member}', [PublicMemberController::class, 'show'])->name('member.show');

Route::get('/kegiatan', [PublicActivityController::class, 'index'])->name('kegiatan');
Route::get('/activities/{slug}', [PublicActivityController::class, 'show'])->name('kegiatan.show');


Route::get('/publikasi', [PublicPublicationController::class, 'index'])
    ->name('publikasi');

Route::get('/publikasi/{publication}', [PublicPublicationController::class, 'show'])
    ->name('publikasi.show');

Route::get('/galleries', [PublicGalleryController::class, 'index'])->name('gallery');
Route::get('/profileLab', [ProfileLabController::class, 'index'])->name('profileLab');

// 2. Group Route Khusus Admin
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Khusus Admin (Menggunakan view 'admin.dashboard')
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Route Resource Member
        Route::resource('members', MemberController::class);
        Route::resource('activities', ActivityController::class); 
        Route::resource('publications', PublicationsController::class);
        Route::resource('galleries', GalleryController::class);


    });

// 3. Route Fitur Profil (Bisa diakses User Biasa maupun Admin setelah Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';