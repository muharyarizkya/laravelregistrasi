<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PaketWifiController;
use App\Http\Controllers\TiketGangguanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ChatController;

// Public Auth & Dropdowns
Route::post('/login', [AuthController::class, 'login']);

Route::prefix('wilayah')->group(function () {
    Route::get('/provinsi',               [WilayahController::class, 'provinsi']);
    Route::get('/kabupaten/{provinsi_id}',  [WilayahController::class, 'kabupaten']);
    Route::get('/kecamatan/{kabupaten_id}', [WilayahController::class, 'kecamatan']);
    Route::get('/kelurahan/{kecamatan_id}', [WilayahController::class, 'kelurahan']);
});

// Public Registrasi Actions
Route::post('/registrasi', [RegistrasiController::class, 'store']);
Route::post('/registrasi/verify', [RegistrasiController::class, 'verify']);
Route::post('/registrasi/resend-otp', [RegistrasiController::class, 'resendOtp']);
Route::get('/registrasi/nik/{nik}', [RegistrasiController::class, 'cekNik']);
Route::get('/registrasi', [RegistrasiController::class, 'index']);
Route::delete('/registrasi/{id}', [RegistrasiController::class, 'destroy']);

// Public Katalog Paket WiFi (Bisa diakses publik / calon pelanggan)
Route::get('/paket-wifi', [PaketWifiController::class, 'index']);

// Public Pengumuman (Bisa diakses publik)
Route::get('/pengumuman', [PengumumanController::class, 'index']);
Route::get('/pengumuman/{id}', [PengumumanController::class, 'show']);

// ===== TEST ENDPOINT: Perbandingan tiga metode MIME type (PUBLIC, tanpa JWT) =====
Route::post('/test-mime', [ProfileController::class, 'testMimeType']);

// Protected API Actions (Requires JWT Token)
Route::middleware('jwt')->group(function () {
    Route::get('/auth/me',             [AuthController::class, 'me']);
    Route::get('/auth/check-profile',  [AuthController::class, 'checkProfile']);
    
    // Profile Management
    Route::prefix('profile')->group(function () {
        Route::get('/',            [ProfileController::class, 'show']);
        Route::put('/',            [ProfileController::class, 'update']);
        Route::post('/update',     [ProfileController::class, 'update']);
        Route::post('/photo',      [ProfileController::class, 'uploadPhoto']);
        Route::delete('/photo',    [ProfileController::class, 'deletePhoto']);
        Route::post('/ktp',        [ProfileController::class, 'uploadKtp']);
        Route::get('/ktp',         [ProfileController::class, 'downloadKtp']);
        Route::post('/foto-rumah', [ProfileController::class, 'uploadFotoRumah']);
        Route::post('/foto-hewan', [ProfileController::class, 'uploadFotoHewan']);
    });

    Route::prefix('registrasi')->group(function () {
        Route::get('/{id}',       [RegistrasiController::class, 'show']);
        Route::put('/{id}',       [RegistrasiController::class, 'update']);
    });

    // Home Dashboard (WiFi Service Info)
    Route::prefix('home')->group(function () {
        Route::get('/',                [HomeController::class, 'index']);         // Dashboard utama
        Route::get('/tagihan',         [HomeController::class, 'tagihan']);       // Detail tagihan & riwayat
        Route::post('/bayar',          [HomeController::class, 'bayar']);         // Catat pembayaran manual/simulasi
        Route::post('/lapor-gangguan', [HomeController::class, 'laporGangguan']); // Legacy endpoint lapor gangguan
    });

    // 1. API Notifikasi & Badge
    Route::prefix('notifikasi')->group(function () {
        Route::get('/',             [NotifikasiController::class, 'index']);
        Route::post('/read-all',    [NotifikasiController::class, 'markAllAsRead']);
        Route::post('/{id}/read',   [NotifikasiController::class, 'markAsRead']);
    });

    // 3. API Katalog & Upgrade Paket WiFi (Authenticated)
    Route::post('/paket-wifi/upgrade', [PaketWifiController::class, 'upgrade']);

    // 4. Sistem Tiket Laporan Gangguan
    Route::prefix('tiket')->group(function () {
        Route::get('/',          [TiketGangguanController::class, 'index']);
        Route::post('/',         [TiketGangguanController::class, 'store']);
        Route::get('/{id}',      [TiketGangguanController::class, 'show']);
    });

    // 7. API Chat Admin CS
    Route::prefix('chat')->group(function () {
        Route::get('/',          [ChatController::class, 'index']);
        Route::post('/',         [ChatController::class, 'send']);
    });
});