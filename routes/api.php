<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\WilayahController;

//Dropdown
Route::prefix('wilayah')->group(function () {
    Route::get('/provinsi',               [WilayahController::class, 'provinsi']);
    Route::get('/kabupaten/{provinsi_id}',  [WilayahController::class, 'kabupaten']);
    Route::get('/kecamatan/{kabupaten_id}', [WilayahController::class, 'kecamatan']);
    Route::get('/kelurahan/{kecamatan_id}', [WilayahController::class, 'kelurahan']);
});

//Registrasi (CRUD)
Route::prefix('registrasi')->group(function () {
    Route::get('/',           [RegistrasiController::class, 'index']);
    Route::post('/',          [RegistrasiController::class, 'store']);
    Route::get('/nik/{nik}',  [RegistrasiController::class, 'cekNik']);
    Route::get('/{id}',       [RegistrasiController::class, 'show']);
    Route::put('/{id}',       [RegistrasiController::class, 'update']);
    Route::delete('/{id}',    [RegistrasiController::class, 'destroy']);
});