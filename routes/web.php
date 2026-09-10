<?php

use App\Http\Controllers\Admin\MemberController; // Sesuaikan namespace controller Anda
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Public\PublicMemberController;
use App\Models\Activity;
use Illuminate\Support\Facades\Route;

// 1. Landing Page / Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Page Member
Route::get('/members', [PublicMemberController::class, 'index'])->name('member');
Route::get('/members/{member}', [PublicMemberController::class, 'show'])->name('member.show');

Route::get('/kegiatan', function () {
    return view('kegiatan', [
        'activities' => Activity::query()->latest('event_date')->get(),
    ]);
})->name('kegiatan');

// 2. Group Route Khusus Admin
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Khusus Admin (Menggunakan view 'admin.dashboard')
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        // Route Resource Member
        Route::resource('members', MemberController::class);
        Route::resource('activities', ActivityController::class);

    });

// 3. Route Fitur Profil (Bisa diakses User Biasa maupun Admin setelah Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';