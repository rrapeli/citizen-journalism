<?php

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\NewsSubmissionController;
use App\Http\Controllers\User\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/berita/{categorySlug?}', [HomeController::class, 'news'])->name('news.index');
Route::get('/baca/{newsSubmission:slug}', [HomeController::class, 'showNews'])->name('news.show');

// Authentication Routes
Auth::routes(['verify' => true]);

// Redirect after login based on role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// User Routes (Protected)
Route::middleware(['auth', 'verified', 'role:user'])->name('user.')->group(function () {
    Route::get('/user/dashboard', [HomeController::class, 'index'])->name('dashboard');
    
    // News Submission Routes
    Route::prefix('laporan')->name('submissions.')->group(function () {
        Route::get('/', [NewsSubmissionController::class, 'index'])->name('index');
        Route::get('/buat', [NewsSubmissionController::class, 'create'])->name('create');
        Route::post('/buat', [NewsSubmissionController::class, 'store'])
            ->middleware('throttle:news-submission')
            ->name('store');
        Route::get('/{newsSubmission}', [NewsSubmissionController::class, 'show'])->name('show');
        Route::get('/{newsSubmission}/edit', [NewsSubmissionController::class, 'edit'])->name('edit');
        Route::put('/{newsSubmission}', [NewsSubmissionController::class, 'update'])->name('update');
        Route::delete('/{newsSubmission}/media', [NewsSubmissionController::class, 'deleteMedia'])->name('delete-media');
    });

    // Profile Routes
    Route::prefix('profil')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::post('/avatar', [ProfileController::class, 'updateAvatar'])->name('update-avatar');
    });
});