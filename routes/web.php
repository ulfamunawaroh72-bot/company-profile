<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// 1. RUTE PUBLIK
Route::get('/', [PublicController::class, 'index'])
    ->name('home');

Route::post('/contact', [PublicController::class, 'storeMessage'])
    ->name('contact.store');

// 2. RUTE LOGIN (GUEST)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

});

// 3. RUTE DASHBOARD ADMIN DAN CRUD
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD KATEGORI
    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->middleware('role:admin');

    // CRUD LAYANAN
    Route::resource('services', ServiceController::class)
        ->except(['show']);

    // CRUD PORTOFOLIO
    Route::resource('portfolios', PortfolioController::class)
        ->except(['show']);

    // KOTAK MASUK KLIEN
    Route::get('/messages', [MessageController::class, 'index'])
        ->name('messages.index');

    Route::get('/messages/{message}', [MessageController::class, 'show'])
        ->name('messages.show');

    Route::patch('/messages/{message}/read', [MessageController::class, 'markAsRead'])
        ->name('messages.read');

    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])
        ->name('messages.destroy');

    // PENGATURAN SITUS
    Route::get('/settings', [AdminSettingController::class, 'edit'])
        ->name('settings.edit');

    Route::put('/settings', [AdminSettingController::class, 'update'])
        ->name('settings.update');

});

// 4. RUTE LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
