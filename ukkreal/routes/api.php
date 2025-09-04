<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\TemporaryItemController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/petugas', [AuthController::class, 'petugas']);
    Route::get('/petugas,admin', [AuthController::class, 'allUser']);
    Route::post('/petugas', [AuthController::class, 'storePetugas']);

    // CRUD Pengaduan
    Route::post('/pengaduans', [PengaduanController::class, 'store']);
    Route::get('/pengaduans', [PengaduanController::class, 'index']);
    Route::get('/pengaduans/{id}', [PengaduanController::class, 'show']);

    // CRUD Item
    Route::post('/item', [ItemController::class, 'store']);
    Route::get('/item', [ItemController::class, 'index']);
    Route::get('/item/{id}', [ItemController::class, 'show']);

    // CRUD Lokasi
    Route::post('/lokasi', [LokasiController::class, 'store']);
    Route::get('/lokasi', [LokasiController::class, 'index']);
    Route::get('/lokasi/{id}', [LokasiController::class, 'show']);
});

    
