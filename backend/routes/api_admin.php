<?php

use App\Http\Controllers\Api\V1\Admin\AuthController;
use App\Http\Controllers\Api\V1\Admin\BeritaController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\PesanController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/admin')->name('api.v1.admin.')->group(function () {
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:api-login')
        ->name('login');

    Route::middleware(['auth:sanctum', 'admin', 'throttle:api-admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        // ===== Berita =====
        Route::post('berita/aksi-massal', [BeritaController::class, 'aksiMassal'])->name('berita.massal');
        Route::get('berita', [BeritaController::class, 'index'])->name('berita.index');
        Route::post('berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::get('berita/{berita:id}', [BeritaController::class, 'show'])->name('berita.show');
        // POST dipakai untuk unggah gambar (multipart); PUT/PATCH untuk JSON biasa
        Route::match(['put', 'patch', 'post'], 'berita/{berita:id}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('berita/{berita:id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
        Route::post('berita/{berita:id}/terbitkan', [BeritaController::class, 'terbitkan'])->name('berita.terbitkan');
        Route::post('berita/{berita:id}/draf', [BeritaController::class, 'draf'])->name('berita.draf');
        Route::post('berita/{berita:id}/headline', [BeritaController::class, 'jadikanHeadline'])->name('berita.headline');
        Route::delete('berita/{berita:id}/headline', [BeritaController::class, 'lepasHeadline'])->name('berita.headline.lepas');

        // ===== Pesan =====
        Route::post('pesan/tandai-semua-dibaca', [PesanController::class, 'tandaiSemuaDibaca'])->name('pesan.tandai-semua');
        Route::get('pesan', [PesanController::class, 'index'])->name('pesan.index');
        Route::get('pesan/{pesan}', [PesanController::class, 'show'])->name('pesan.show');
        Route::patch('pesan/{pesan}', [PesanController::class, 'update'])->name('pesan.update');
        Route::delete('pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');
    });
});