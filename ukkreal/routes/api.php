<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PengaduanController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\LokasiController;
use App\Http\Controllers\Api\TemporaryItemController;
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes for Mobile Application
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {

    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Pengaduan routes
    Route::prefix('pengaduan')->group(function () {
        Route::get('/', [PengaduanController::class, 'index']);
        Route::post('/', [PengaduanController::class, 'store']);
        Route::get('/{id}', [PengaduanController::class, 'show']);
        Route::put('/{id}', [PengaduanController::class, 'update']);
        Route::delete('/{id}', [PengaduanController::class, 'destroy']);
        Route::get('/statistics/user', [PengaduanController::class, 'statistics']);
    });

    // Item routes
    Route::prefix('item')->group(function () {
        Route::get('/', [ItemController::class, 'index']);
        Route::get('/{id}', [ItemController::class, 'show']);
        Route::get('/lokasi/all', [ItemController::class, 'lokasi']);
        Route::get('/lokasi/{id_lokasi}/sub', [ItemController::class, 'subLokasi']);
        Route::get('/sub-lokasi/{id_sub_lokasi}/items', [ItemController::class, 'itemsBySubLokasi']);
    });

    // Lokasi routes
    Route::prefix('lokasi')->group(function () {
        Route::get('/', [LokasiController::class, 'index']);
        Route::get('/{id}', [LokasiController::class, 'show']);
        Route::get('/{id_lokasi}/sub-lokasi', [LokasiController::class, 'subLokasi']);
        Route::get('/sub-lokasi/all', [LokasiController::class, 'allSubLokasi']);
    });

    // Temporary Item routes
    Route::prefix('temporary-item')->group(function () {
        Route::get('/', [TemporaryItemController::class, 'index']);
        Route::post('/', [TemporaryItemController::class, 'store']);
        Route::get('/{id}', [TemporaryItemController::class, 'show']);
        Route::put('/{id}', [TemporaryItemController::class, 'update']);
        Route::delete('/{id}', [TemporaryItemController::class, 'destroy']);
    });

    // Notification routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
        Route::get('/recent', [NotificationController::class, 'recent']);
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
    });
});

// Health check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is running',
        'timestamp' => now()
    ]);
});
