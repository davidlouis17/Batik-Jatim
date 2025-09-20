<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BatikController;

Route::get('/', function () {
    return view('homepage');
});

// Public routes
Route::get('/batik', [BatikController::class, 'index'])->name('batik.index');
Route::get('/batik/{batik:slug}', [BatikController::class, 'show'])->name('batik.show');
Route::get('/kategori/{category:slug}', [BatikController::class, 'category'])->name('batik.category');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return redirect('/admin/dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
    
    // Admin Batik Routes
    Route::resource('admin/batik', \App\Http\Controllers\Admin\BatikController::class)->names([
        'index' => 'admin.batik.index',
        'create' => 'admin.batik.create',
        'store' => 'admin.batik.store',
        'show' => 'admin.batik.show',
        'edit' => 'admin.batik.edit',
        'update' => 'admin.batik.update',
        'destroy' => 'admin.batik.destroy',
    ]);
    
    // Admin Category Routes
    Route::resource('admin/category', \App\Http\Controllers\Admin\CategoryController::class)->names([
        'index' => 'admin.category.index',
        'create' => 'admin.category.create',
        'store' => 'admin.category.store',
        'show' => 'admin.category.show',
        'edit' => 'admin.category.edit',
        'update' => 'admin.category.update',
        'destroy' => 'admin.category.destroy',
    ]);
});
