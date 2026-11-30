<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rute API untuk Flutter App
| Base URL: http://your-domain/api
|
*/

// ============================================
// AUTHENTICATION ROUTES (Public)
// ============================================
Route::prefix('auth')->group(function () {
    // Register
    Route::post('/register', [AuthController::class, 'register']);
    
    // Login
    Route::post('/login', [AuthController::class, 'login']);
});

// ============================================
// PROTECTED ROUTES (Require Bearer Token)
// ============================================
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::prefix('auth')->group(function () {
        Route::get('/user', [AuthController::class, 'getUser']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
    });
});

// ============================================
// BERITA ROUTES (Public)
// ============================================
Route::prefix('berita')->group(function () {
    // Get all berita dengan search & pagination
    Route::get('/', [NewsController::class, 'index']);
    
    // Get latest berita
    Route::get('/latest', [NewsController::class, 'latest']);
    
    // Get detail berita by ID
    Route::get('/{id}', [NewsController::class, 'show']);
});

// ============================================
// GALERI ROUTES (Public)
// ============================================
Route::prefix('galeri')->group(function () {
    // Get all galeri dengan pagination
    Route::get('/', [GalleryController::class, 'index']);
    
    // Get featured galeri
    Route::get('/featured', [GalleryController::class, 'featured']);
    
    // Get detail galeri by ID
    Route::get('/{id}', [GalleryController::class, 'show']);
});

// ============================================
// KONTAK ROUTES (Public)
// ============================================
Route::prefix('kontak')->group(function () {
    // Create kontak (public)
    Route::post('/', [ContactController::class, 'store']);
});

// ============================================
// KONTAK ROUTES (Protected - Admin Only)
// ============================================
Route::middleware('auth:sanctum')->prefix('admin/kontak')->group(function () {
    // Get all kontak
    Route::get('/', [ContactController::class, 'index']);
    
    // Get detail kontak
    Route::get('/{id}', [ContactController::class, 'show']);
    
    // Delete kontak
    Route::delete('/{id}', [ContactController::class, 'destroy']);
});

// ============================================
// ADMIN DASHBOARD ROUTES
// ============================================
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'overview']);
});

// ============================================
// Health Check
// ============================================
Route::get('/health', function () {
    return response()->json([
        'status' => true,
        'message' => 'API is running'
    ]);
});
