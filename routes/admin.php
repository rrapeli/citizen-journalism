<?php
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

// News Management
Route::prefix('berita')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{newsSubmission}', [NewsController::class, 'show'])->name('show');
    Route::post('/{newsSubmission}/approve', [NewsController::class, 'approve'])->name('approve');
    Route::post('/{newsSubmission}/reject', [NewsController::class, 'reject'])->name('reject');
    Route::post('/{newsSubmission}/publish', [NewsController::class, 'publish'])->name('publish');
    Route::post('/bulk-action', [NewsController::class, 'bulkAction'])->name('bulk-action');
});

// User Management
Route::prefix('pengguna')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/{user}', [UserController::class, 'show'])->name('show');
    Route::post('/{user}/adjust-points', [UserController::class, 'adjustPoints'])->name('adjust-points');
    Route::post('/{user}/suspend', [UserController::class, 'suspend'])->name('suspend');
});

// Category Management
Route::prefix('kategori')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/create', [CategoryController::class, 'create'])->name('create');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
    Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    Route::post('/reorder', [CategoryController::class, 'reorder'])->name('reorder');
});

// Analytics & Reports
Route::prefix('laporan')->name('reports.')->group(function () {
    Route::get('/statistik', [AdminController::class, 'statistics'])->name('statistics');
    Route::get('/ekspor', [AdminController::class, 'export'])->name('export');
});

// Settings
Route::prefix('pengaturan')->name('settings.')->group(function () {
    Route::get('/', [AdminController::class, 'settings'])->name('index');
    Route::post('/', [AdminController::class, 'updateSettings'])->name('update');
});

