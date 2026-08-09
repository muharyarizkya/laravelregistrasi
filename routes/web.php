<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', fn() => redirect()->route('admin.login'));

// Admin Panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AdminController::class, 'loginPage'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');
    Route::post('/logout',[AdminController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Pelanggan
        Route::get('/pelanggan',        [AdminController::class, 'pelanggan'])->name('pelanggan');
        Route::get('/pelanggan/{id}',   [AdminController::class, 'pelangganDetail'])->name('pelanggan.detail');

        // Peta Sebaran
        Route::get('/peta',             [AdminController::class, 'peta'])->name('peta');

        // Pembayaran
        Route::get('/pembayaran',                     [AdminController::class, 'pembayaran'])->name('pembayaran');
        Route::post('/pembayaran/tambah',             [AdminController::class, 'tambahPembayaran'])->name('pembayaran.tambah');
        Route::post('/pembayaran/{id}/konfirmasi',    [AdminController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');

        // Paket WiFi
        Route::get('/paket-wifi',          [AdminController::class, 'paketWifi'])->name('paket-wifi');
        Route::post('/paket-wifi',         [AdminController::class, 'paketWifiStore'])->name('paket-wifi.store');
        Route::put('/paket-wifi/{id}',     [AdminController::class, 'paketWifiUpdate'])->name('paket-wifi.update');
        Route::post('/paket-wifi/{id}/toggle', [AdminController::class, 'paketWifiToggle'])->name('paket-wifi.toggle');

        // Layanan
        Route::get('/layanan',          [AdminController::class, 'layanan'])->name('layanan');
        Route::put('/layanan/{id}',     [AdminController::class, 'layananUpdate'])->name('layanan.update');

        // Tiket Gangguan
        Route::get('/tiket',            [AdminController::class, 'tiket'])->name('tiket');
        Route::put('/tiket/{id}',       [AdminController::class, 'tiketUpdate'])->name('tiket.update');

        // Pengumuman
        Route::get('/pengumuman',                   [AdminController::class, 'pengumuman'])->name('pengumuman');
        Route::post('/pengumuman',                  [AdminController::class, 'pengumumanStore'])->name('pengumuman.store');
        Route::post('/pengumuman/{id}/toggle',      [AdminController::class, 'pengumumanToggle'])->name('pengumuman.toggle');
        Route::delete('/pengumuman/{id}',           [AdminController::class, 'pengumumanDelete'])->name('pengumuman.delete');

        // Chat CS
        Route::get('/chat',             [AdminController::class, 'chat'])->name('chat');
        Route::post('/chat/reply',      [AdminController::class, 'chatReply'])->name('chat.reply');
    });
});
