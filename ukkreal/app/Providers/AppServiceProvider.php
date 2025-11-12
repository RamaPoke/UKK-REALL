<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use App\Models\ListLokasi;
use App\Models\Lokasi;
use App\Models\Item;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 🔹 4. Hak Akses (Role) - Gate Definitions
        $this->registerGates();

        // View Composer untuk layout petugas
        \Illuminate\Support\Facades\View::composer('layouts.petugas', \App\View\Composers\PetugasComposer::class);

        // Route model binding for custom primary keys
        Route::model('subLokasi', ListLokasi::class);
        Route::bind('subLokasi', function ($value) {
            return ListLokasi::where('id_list', $value)->firstOrFail();
        });

        Route::model('lokasi', Lokasi::class);
        Route::bind('lokasi', function ($value) {
            return Lokasi::where('id_lokasi', $value)->firstOrFail();
        });

        Route::model('item', Item::class);
        Route::bind('item', function ($value) {
            return Item::where('id_item', $value)->firstOrFail();
        });
    }

    /**
     * 🔹 4. Hak Akses (Role) Definitions
     */
    private function registerGates(): void
    {
        // ADMIN GATES - Kelola semua data
        Gate::define('admin-access', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-users', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-lokasi', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('manage-items', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('view-all-pengaduan', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('view-all-temporary-items', function (User $user) {
            return $user->role === 'admin';
        });

        // PETUGAS GATES - Kelola pengaduan & validasi item
        Gate::define('petugas-access', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('manage-pengaduan', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('validate-temporary-items', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('handle-assigned-pengaduan', function (User $user, $pengaduan = null) {
            if ($user->role === 'admin') {
                return true; // Admin bisa handle semua
            }

            if ($user->role === 'petugas') {
                // Petugas hanya bisa handle pengaduan yang ditugaskan ke mereka
                return $pengaduan ? $pengaduan->id_petugas == $user->id : true;
            }

            return false;
        });

        // PENGGUNA GATES - Ajukan pengaduan & usulan
        Gate::define('pengguna-access', function (User $user) {
            return $user->role === 'pengguna';
        });

        Gate::define('create-pengaduan', function (User $user) {
            return $user->role === 'pengguna';
        });

        Gate::define('view-own-pengaduan', function (User $user, $pengaduan = null) {
            if ($user->role === 'pengguna') {
                return $pengaduan ? $pengaduan->id_user == $user->id : true;
            }
            return in_array($user->role, ['admin', 'petugas']); // Admin & petugas bisa lihat semua
        });

        Gate::define('create-temporary-item', function (User $user) {
            return $user->role === 'pengguna';
        });

        // COMBINED GATES
        Gate::define('admin-or-petugas', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('any-authenticated', function (User $user) {
            return in_array($user->role, ['admin', 'petugas', 'pengguna']);
        });
    }
}
