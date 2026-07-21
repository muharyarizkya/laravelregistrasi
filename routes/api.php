<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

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

// Protected API Actions (Requires JWT Token)
Route::middleware('jwt')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // Profile Management
    Route::prefix('profile')->group(function () {
        Route::get('/',            [ProfileController::class, 'show']);
        Route::put('/',            [ProfileController::class, 'update']);
        Route::post('/update',     [ProfileController::class, 'update']);
        Route::post('/photo',      [ProfileController::class, 'uploadPhoto']);
        Route::delete('/photo',    [ProfileController::class, 'deletePhoto']);
    });

    Route::prefix('registrasi')->group(function () {
        Route::get('/{id}',       [RegistrasiController::class, 'show']);
        Route::put('/{id}',       [RegistrasiController::class, 'update']);
    });
});