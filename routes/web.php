<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Even2tController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\TiketController;
use App\Http\Controllers\Admin\HistoriesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/events/{event}', [Event2Controller::class, 'show'])
    ->name('events.show');
    
Route::get('/home', [HomeController::class, 'index'])->middleware(['auth', 'verified'])->name('home');

// Route::get('/dashboard', function () {
//     return view('pages.admin.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route Manajemen Kategori (Admin)
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Simpan Kategori Baru
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    
    // Simpan Kategori Baru
    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    // Update Kategori (ID dikirim via URL sesuai JS Anda)
    Route::put('/categories/{id}', [CategoryController::class, 'update'])
        ->name('categories.update');

    // Hapus Kategori
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

    Route::resource('events', EventController::class);  
    Route::resource('tickets', TiketController::class);  
    Route::get('/histories', [HistoriesController::class, 'index'])->name('histories.index');
    Route::get('/histories/{id}', [HistoriesController::class, 'show'])->name('histories.show');
        
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
