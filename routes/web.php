<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;

use App\Http\Middleware\NoCache;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home')->middleware(NoCache::class);

Route::middleware(['auth', 'verified', NoCache::class])->group(function () {
    Route::get('/checkout/{id}', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{id}', [OrderController::class, 'submit'])->name('checkout.submit');
});

use App\Http\Controllers\DashboardController;

// Dashboard
// Route::get('/dashboard', [DashboardController::class, 'index'])
//     ->middleware(['auth', 'verified', NoCache::class])->name('dashboard');

use App\Http\Middleware\EnsureUserIsAdmin;

use App\Http\Controllers\Public\MyServiceController;

// My Services
Route::get('/my-services', [MyServiceController::class, 'index'])
    ->middleware(['auth', 'verified', NoCache::class])->name('my-services');

// Admin Routes
Route::middleware(['auth', 'verified', NoCache::class, EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
    Route::resource('orders', AdminOrderController::class)->only(['index', 'update']);
});

Route::middleware(['auth', NoCache::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
