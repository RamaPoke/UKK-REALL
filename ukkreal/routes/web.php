<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SarprasController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pengguna\PengaduanController as PenggunaPengaduanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ListLokasiController;
use App\Http\Controllers\NotificationController;

// Authentication Routes
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

// CSRF Token refresh route (untuk mencegah error 419)
Route::get('/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
})->name('csrf.token');

// Routes for authenticated users
Route::middleware('auth')->group(function () {
    // Logout route (POST only for CSRF protection)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout.post');

    // 🔔 Notification Routes (Untuk semua role)
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/recent', [NotificationController::class, 'getRecent'])->name('recent');
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Notifikasi
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
            Route::get('/{id}/read', [AdminNotificationController::class, 'read'])->name('read');
            Route::get('/mark-all-read', [AdminNotificationController::class, 'markAllRead'])->name('mark-all-read');
            Route::delete('/{id}', [AdminNotificationController::class, 'destroy'])->name('destroy');
        });

        // Manajemen User
        Route::resource('users', UserController::class);

        // Validasi Barang Baru
        Route::get('/pending-validations', [AdminController::class, 'pendingValidations'])->name('pending-validations');
        Route::get('/temp-items/{tempItem}', [AdminController::class, 'showTempItem'])->name('temp-items.show');
        Route::post('/temp-items/{tempItem}/approve', [AdminController::class, 'approveTempItem'])->name('temp-items.approve');
        Route::post('/temp-items/{tempItem}/reject', [AdminController::class, 'rejectTempItem'])->name('temp-items.reject');
        Route::get('/validation-history', [AdminController::class, 'validationHistory'])->name('validation-history');

        // Item Management (Kelola Barang)
        Route::prefix('items')->name('items.')->group(function () {
            Route::get('/', [AdminController::class, 'itemIndex'])->name('index');
            Route::get('/create', [AdminController::class, 'itemCreate'])->name('create');
            Route::post('/', [AdminController::class, 'itemStore'])->name('store');
            Route::get('/{item}/edit', [AdminController::class, 'itemEdit'])->name('edit');
            Route::put('/{item}', [AdminController::class, 'itemUpdate'])->name('update');
            Route::delete('/{item}', [AdminController::class, 'itemDestroy'])->name('destroy');
        });

        // Get Sub Lokasi by Lokasi (for dynamic form)
        Route::get('/get-sub-lokasi/{id_lokasi}', [AdminController::class, 'getSubLokasi'])->name('get-sub-lokasi');

        // Laporan Pengaduan - New Enhanced Version
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');

        // Pengaduan Management for Admin
        Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
            Route::get('/', [AdminController::class, 'pengaduanIndex'])->name('index');
            Route::get('/{pengaduan}', [AdminController::class, 'pengaduanShow'])->name('show');
            Route::patch('/{pengaduan}', [AdminController::class, 'updatePengaduan'])->name('update');
            Route::delete('/{pengaduan}', [AdminController::class, 'destroyPengaduan'])->name('destroy');

            // Assign petugas
            Route::post('/{pengaduan}/assign-petugas', [AdminController::class, 'assignPetugas'])->name('assign-petugas');

            // Pengaduan processing routes (same as petugas)
            Route::post('/{pengaduan}/proses', [AdminController::class, 'prosesPengaduan'])->name('proses');
            Route::get('/{pengaduan}/selesaikan', [AdminController::class, 'formSelesaikan'])->name('selesaikan');
            Route::post('/{pengaduan}/selesaikan', [AdminController::class, 'selesaikanPengaduan'])->name('complete');

            // Item validation routes - REMOVED: Admin now validates items directly from temporary-items
            // Route::post('/{pengaduan}/approve-item', [AdminController::class, 'approveNewItem'])->name('approve-item');
            // Route::post('/{pengaduan}/reject-item', [AdminController::class, 'rejectNewItem'])->name('reject-item');

            // Pengaduan approval routes
            Route::post('/{pengaduan}/approve', [AdminController::class, 'approvePengaduan'])->name('approve');
            Route::post('/{pengaduan}/reject', [AdminController::class, 'rejectPengaduan'])->name('reject');
        });

        // Petugas Management
        Route::prefix('petugas')->name('petugas.')->group(function () {
            Route::get('/', [AdminController::class, 'petugas'])->name('index');
            Route::get('/create', [AdminController::class, 'createPetugas'])->name('create');
            Route::post('/', [AdminController::class, 'storePetugas'])->name('store');
            Route::get('/{petugas}/edit', [AdminController::class, 'editPetugas'])->name('edit');
            Route::patch('/{petugas}', [AdminController::class, 'updatePetugas'])->name('update');
            Route::delete('/{petugas}', [AdminController::class, 'destroyPetugas'])->name('destroy');
        });

        // Admin Management (Kelola Admin) - menggunakan route name berbeda
        Route::prefix('kelola-admin')->name('kelola-admin.')->group(function () {
            Route::get('/', [AdminController::class, 'adminIndex'])->name('index');
            Route::get('/create', [AdminController::class, 'createAdmin'])->name('create');
            Route::post('/', [AdminController::class, 'storeAdmin'])->name('store');
            Route::get('/{id}/edit', [AdminController::class, 'editAdmin'])->name('edit');
            Route::patch('/{id}', [AdminController::class, 'updateAdmin'])->name('update');
            Route::delete('/{id}', [AdminController::class, 'destroyAdmin'])->name('destroy');
        });
    });

    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');

    // Routes for Admin and Petugas - Moved to Petugas section
    // (sudah ada route pengaduan management di petugas area)

    // Routes for Admin only
    Route::middleware('role:admin')->group(function () {
        // Management Sarpras
        Route::prefix('sarpras')->name('admin.sarpras.')->group(function () {
            // Main Sarpras Dashboard
            Route::get('/', [SarprasController::class, 'index'])->name('index');

            // Lokasi Management
            Route::prefix('lokasi')->name('lokasi.')->group(function () {
                Route::get('/', [SarprasController::class, 'lokasiIndex'])->name('index');
                Route::get('/create', [SarprasController::class, 'lokasiCreate'])->name('create');
                Route::post('/', [SarprasController::class, 'lokasiStore'])->name('store');
                Route::get('/{lokasi}/edit', [SarprasController::class, 'lokasiEdit'])->name('edit');
                Route::patch('/{lokasi}', [SarprasController::class, 'lokasiUpdate'])->name('update');
                Route::delete('/{lokasi}', [SarprasController::class, 'lokasiDestroy'])->name('destroy');
            });

            // Sub-Lokasi Management
            Route::prefix('sub-lokasi')->name('sub-lokasi.')->group(function () {
                Route::get('/', [SarprasController::class, 'subLokasiIndex'])->name('index');
                Route::get('/create', [SarprasController::class, 'subLokasiCreate'])->name('create');
                Route::post('/', [SarprasController::class, 'subLokasiStore'])->name('store');
                Route::get('/{subLokasi}/edit', [SarprasController::class, 'subLokasiEdit'])->name('edit');
                Route::patch('/{subLokasi}', [SarprasController::class, 'subLokasiUpdate'])->name('update');
                Route::delete('/{subLokasi}', [SarprasController::class, 'subLokasiDestroy'])->name('destroy');
            });

            // Temporary Item Management (masih digunakan)
            Route::prefix('temporary-item')->name('temporary-item.')->group(function () {
                Route::get('/', [SarprasController::class, 'temporaryItemIndex'])->name('index');
                Route::post('/{temporaryItem}/approve', [SarprasController::class, 'temporaryItemApprove'])->name('approve');
                Route::post('/{temporaryItem}/reject', [SarprasController::class, 'temporaryItemReject'])->name('reject');
            });

            // AJAX Routes
            Route::get('/api/sub-lokasi/{lokasi}', [SarprasController::class, 'getSubLokasiByLokasi'])->name('api.sub-lokasi');
        });
    });

    // Routes for Petugas
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Petugas\PetugasController::class, 'dashboard'])->name('dashboard');

        // Notifikasi
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Petugas\PetugasController::class, 'notificationIndex'])->name('index');
            Route::get('/{id}/read', [\App\Http\Controllers\Petugas\PetugasController::class, 'notificationRead'])->name('read');
            Route::post('/{id}/mark-read', [\App\Http\Controllers\Petugas\PetugasController::class, 'notificationMarkAsRead'])->name('mark-read');
            Route::get('/mark-all-read', [\App\Http\Controllers\Petugas\PetugasController::class, 'notificationMarkAllRead'])->name('mark-all-read');
        });

        // Pengaduan Management for Petugas
        Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Petugas\PetugasController::class, 'pengaduanIndex'])->name('index');
            Route::get('/{pengaduan}', [\App\Http\Controllers\Petugas\PetugasController::class, 'pengaduanShow'])->name('show');
            Route::post('/{pengaduan}/proses', [\App\Http\Controllers\Petugas\PetugasController::class, 'prosesPengaduan'])->name('proses');
            Route::get('/{pengaduan}/selesaikan', [\App\Http\Controllers\Petugas\PetugasController::class, 'formSelesaikan'])->name('selesaikan');
            Route::post('/{pengaduan}/selesaikan', [\App\Http\Controllers\Petugas\PetugasController::class, 'selesaikanPengaduan'])->name('complete');

            // Item validation routes - REMOVED: Admin now validates items directly from temporary_items
            // Route::post('/{pengaduan}/approve-item', [\App\Http\Controllers\Petugas\PetugasController::class, 'approveNewItem'])->name('approve-item');
            // Route::post('/{pengaduan}/reject-item', [\App\Http\Controllers\Petugas\PetugasController::class, 'rejectNewItem'])->name('reject-item');

            // Pengaduan approval routes
            // Route::post('/{pengaduan}/send-to-admin', [\App\Http\Controllers\Petugas\PetugasController::class, 'sendToAdmin'])->name('sendToAdmin'); // DEPRECATED: Parallel processing enabled
            Route::post('/{pengaduan}/approve', [\App\Http\Controllers\Petugas\PetugasController::class, 'approvePengaduan'])->name('approve');
            Route::post('/{pengaduan}/reject', [\App\Http\Controllers\Petugas\PetugasController::class, 'rejectPengaduan'])->name('reject');

            // Delete pengaduan (soft delete)
            Route::delete('/{pengaduan}', [\App\Http\Controllers\Petugas\PetugasController::class, 'destroyPengaduan'])->name('destroy');
        });
    });

    // Routes for Pengguna
    Route::middleware('role:pengguna')->prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/dashboard', [MainController::class, 'penggunaDashboard'])->name('dashboard');
        Route::resource('pengaduan', PenggunaPengaduanController::class);

        // AJAX route untuk load items berdasarkan sub lokasi
        Route::get('/items-by-sublokasi/{id_list}', [PenggunaPengaduanController::class, 'getItemsBySubLokasi'])->name('items-by-sublokasi');
    });

    // Routes for all authenticated users
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// DEBUG ROUTE - Test ListLokasi creation
Route::get('/test-list-lokasi', function () {
    try {
        // Test 1: Direct array create
        $test1 = \App\Models\ListLokasi::create([
            'nama_lokasi' => 'Test Direct Create',
            'id_lokasi' => 1
        ]);

        echo "✅ Test 1 Berhasil: ID = " . $test1->id_list . ", Nama = " . $test1->nama_lokasi . "<br><br>";

        // Test 2: Using mass assignment
        $data = [
            'nama_lokasi' => 'Test Mass Assignment',
            'id_lokasi' => 1
        ];
        $test2 = \App\Models\ListLokasi::create($data);

        echo "✅ Test 2 Berhasil: ID = " . $test2->id_list . ", Nama = " . $test2->nama_lokasi . "<br><br>";

        // Test 3: Check fillable
        echo "Fillable fields: " . implode(', ', (new \App\Models\ListLokasi)->getFillable()) . "<br><br>";

        return "Semua test berhasil! Field nama_lokasi berfungsi dengan baik.";
    } catch (\Exception $e) {
        return "❌ ERROR: " . $e->getMessage();
    }
});
