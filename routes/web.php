<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Public storefront
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin Dashboard & Management
Route::middleware(['auth'])->group(function () {
    // Products
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/dashboard/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/dashboard/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/dashboard/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/dashboard/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::post('/dashboard/products/{product}/toggle-stock', [ProductController::class, 'toggleStock'])->name('admin.products.toggle-stock');

    // Categories CRUD
    Route::get('/dashboard/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/dashboard/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/dashboard/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/dashboard/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::put('/dashboard/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/dashboard/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    Route::post('/dashboard/categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('admin.categories.toggle-status');

    // Seasonal & Store Settings
    Route::post('/dashboard/settings/toggle-christmas', [SettingController::class, 'toggleChristmas'])->name('admin.settings.toggle-christmas');

    // Settings
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
