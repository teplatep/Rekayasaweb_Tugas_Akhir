<?php
// routes/api.php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\PelangganController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require Sanctum token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Produk routes
    Route::post('/produk/create', [ProdukController::class, 'create']);
    Route::get('/produk/read', [ProdukController::class, 'read']);
    Route::put('/produk/update', [ProdukController::class, 'update']);
    Route::delete('/produk/delete', [ProdukController::class, 'delete']);
    
    // Kategori routes
    Route::post('/kategori/create', [KategoriController::class, 'create']);
    Route::get('/kategori/read', [KategoriController::class, 'read']);
    Route::put('/kategori/update', [KategoriController::class, 'update']);
    Route::delete('/kategori/delete', [KategoriController::class, 'delete']);
    
    // Pelanggan routes
    Route::post('/pelanggan/create', [PelangganController::class, 'create']);
    Route::get('/pelanggan/read', [PelangganController::class, 'read']);
    Route::put('/pelanggan/update', [PelangganController::class, 'update']);
    Route::delete('/pelanggan/delete', [PelangganController::class, 'delete']);
});