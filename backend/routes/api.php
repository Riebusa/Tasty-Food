<?php

use App\Http\Controllers\Api\V1\BeritaController;
use App\Http\Controllers\Api\V1\FiturCardController;
use App\Http\Controllers\Api\V1\GaleriController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\InfoController;
use App\Http\Controllers\Api\V1\KontakController;
use App\Http\Controllers\Api\V1\PengaturanController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('throttle:api-publik')
    ->group(function () {
        Route::get('/', InfoController::class)->name('info');
        Route::get('/home', HomeController::class)->name('home');
        Route::get('/pengaturan', PengaturanController::class)->name('pengaturan');
        Route::get('/fitur', FiturCardController::class)->name('fitur');

        Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
        Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

        Route::get('/galeri', GaleriController::class)->name('galeri');

        Route::post('/kontak', [KontakController::class, 'store'])
            ->middleware('throttle:api-kontak')
            ->name('kontak.store');
    });

require __DIR__.'/api_admin.php';