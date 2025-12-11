<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PersonalTrainerController;
use App\Http\Controllers\AlatGymController;
use App\Http\Controllers\KelasOlahragaController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\RiwayatPemesananController;
use App\Http\Controllers\BerlanggananController;
use App\Http\Controllers\PembayaranController;

// Pelanggan routes
Route::prefix('pelanggan')->group(function () {
    Route::get('/', [PelangganController::class, 'index']);
    Route::post('/', [PelangganController::class, 'store']);
    Route::get('/{id}', [PelangganController::class, 'show']);
    Route::put('/{id}', [PelangganController::class, 'update']);
    Route::delete('/{id}', [PelangganController::class, 'destroy']);
    Route::get('/search/query', [PelangganController::class, 'search']);    
});

// Layanan routes
Route::prefix('layanan')->group(function () {
    Route::get('/', [LayananController::class, 'index']);
    Route::post('/', [LayananController::class, 'store']);
    Route::get('/{id}', [LayananController::class, 'show']);
    Route::put('/{id}', [LayananController::class, 'update']);
    Route::delete('/{id}', [LayananController::class, 'destroy']);
    Route::get('/search/query', [LayananController::class, 'search']);
});

// Personal Trainer routes
Route::prefix('trainer')->group(function () {
    Route::get('/', [PersonalTrainerController::class, 'index']);
    Route::post('/', [PersonalTrainerController::class, 'store']);
    Route::get('/{id}', [PersonalTrainerController::class, 'show']);
    Route::put('/{id}', [PersonalTrainerController::class, 'update']);
    Route::delete('/{id}', [PersonalTrainerController::class, 'destroy']);
    Route::get('/search/query', [PersonalTrainerController::class, 'search']);
    Route::put('/{id}/rating', [PersonalTrainerController::class, 'updateRating']);
    Route::get('/rating/{minRating}', [PersonalTrainerController::class, 'getByRating']);
});

// Alat Gym routes
Route::prefix('alat_gym')->group(function () {
    Route::get('/', [AlatGymController::class, 'index']);
    Route::post('/', [AlatGymController::class, 'store']);
    Route::get('/{id}', [AlatGymController::class, 'show']);
    Route::put('/{id}', [AlatGymController::class, 'update']);
    Route::delete('/{id}', [AlatGymController::class, 'destroy']);
    Route::get('/search/query', [AlatGymController::class, 'search']);
});


// Kelas Olahraga routes
Route::prefix('kelas')->group(function () {
    Route::get('/', [KelasOlahragaController::class, 'index']);
    Route::post('/', [KelasOlahragaController::class, 'store']);
    Route::get('/{id}', [KelasOlahragaController::class, 'show']);
    Route::put('/{id}', [KelasOlahragaController::class, 'update']);
    Route::delete('/{id}', [KelasOlahragaController::class, 'destroy']);
    Route::get('/search', [KelasOlahragaController::class, 'search']);
    Route::post('/{id}/complete', [KelasOlahragaController::class, 'complete']); // Tambahkan ini
    Route::get('/history/{userId}', [KelasOlahragaController::class, 'history']); // Tambahkan ini
});

// Review routes
Route::prefix('review')->group(function () {
    Route::get('/', [ReviewController::class, 'index']);
    Route::post('/', [ReviewController::class, 'store']);
    Route::get('/{id}', [ReviewController::class, 'show']);
    Route::put('/{id}', [ReviewController::class, 'update']);
    Route::delete('/{id}', [ReviewController::class, 'destroy']);
    Route::get('/search/query', [ReviewController::class, 'search']);
    Route::get('/layanan/{layananId}', [ReviewController::class, 'getByLayanan']);
    Route::get('/pelanggan/{pelangganId}', [ReviewController::class, 'getByPelanggan']);
});


// Riwayat Pemesanan routes
Route::prefix('pemesanan')->group(function () {
    Route::get('/', [RiwayatPemesananController::class, 'index']);
    Route::post('/', [RiwayatPemesananController::class, 'store']);
    Route::get('/{id}', [RiwayatPemesananController::class, 'show']);
    Route::put('/{id}', [RiwayatPemesananController::class, 'update']);
    Route::delete('/{id}', [RiwayatPemesananController::class, 'destroy']);
    Route::get('/search/query', [RiwayatPemesananController::class, 'search']);
    Route::get('/pelanggan/{pelangganId}', [RiwayatPemesananController::class, 'getByPelanggan']);
    Route::get('/status/{status}', [RiwayatPemesananController::class, 'getByStatus']);
});


// Di routes/api.php
Route::prefix('berlangganan')->group(function () {
    Route::get('/', [BerlanggananController::class, 'index']);
    Route::post('/', [BerlanggananController::class, 'store']);
    Route::get('/{id}', [BerlanggananController::class, 'show']);
    Route::put('/{id}', [BerlanggananController::class, 'update']);
    Route::delete('/{id}', [BerlanggananController::class, 'destroy']);
    Route::get('/search/query', [BerlanggananController::class, 'search']);
    Route::get('/pelanggan/{id_pelanggan}', [BerlanggananController::class, 'getByPelanggan']);
    Route::post('/subscribe', [BerlanggananController::class, 'subscribe']);
    Route::get('/status/{pelangganId}', [BerlanggananController::class, 'checkMembershipStatus']);
    Route::post('/renew/{id}', [BerlanggananController::class, 'renewMembership']);
});

// Pembayaran routes
Route::prefix('pembayaran')->group(function () {
    Route::get('/', [PembayaranController::class, 'index']);
    Route::post('/', [PembayaranController::class, 'store']);
    Route::get('/{id}', [PembayaranController::class, 'show']);
    Route::put('/{id}', [PembayaranController::class, 'update']);
    Route::delete('/{id}', [PembayaranController::class, 'destroy']);
    Route::get('/search/query', [PembayaranController::class, 'search']);
    Route::get('/pemesanan/{pemesananId}', [PembayaranController::class, 'getByPemesanan']);
});

Route::post('/register', [PelangganController::class, 'register']);
Route::post('/login', [PelangganController::class, 'login']);
Route::get('/kelas/history/{userId}', [KelasOlahragaController::class, 'history']);