<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\GalleryController;

// --- HALAMAN PUBLIK ---
Route::get('/', [HomeController::class, 'index'])->name('user.home');
Route::get('/tentang', fn() => view('tentang.index'))->name('tentang');
Route::get('/berita', [HomeController::class, 'berita'])->name('berita');
Route::get('/berita/{id}', [HomeController::class, 'detailBerita'])->name('berita.detail');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');

// Perbaikan rute kontak: GET jang nembongkeun, POST jang ngirim
Route::get('/kontak', fn() => view('kontak.index'))->name('kontak');
Route::post('/kontak', [HomeController::class, 'storeContact'])->name('kontak.store');

// --- AUTHENTICATION ---
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

// --- ADMIN AREA (Wajib Login & Role Admin) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('news', NewsController::class);
    Route::resource('gallery', GalleryController::class);

    // Kelola Kontak
    Route::get('/contacts', [DashboardController::class, 'contactsIndex'])->name('admin.contacts.index');
    Route::delete('/contacts/{id}', [DashboardController::class, 'contactsDelete'])->name('admin.contacts.destroy');
});
use App\Http\Controllers\GoogleController;

// Pastikan ada ->name('google.login') di sini
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');

// Route untuk menerima data balik dari Google
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);