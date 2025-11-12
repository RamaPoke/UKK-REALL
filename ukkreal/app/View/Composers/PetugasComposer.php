<?php

namespace App\View\Composers;

use App\Models\Pengaduan;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class PetugasComposer
{
    /**
     * Bind data ke view.
     */
    public function compose(View $view): void
    {
        // Cache untuk 1 menit agar tidak query terus menerus
        $pendingCount = Cache::remember('petugas_pending_count', 60, function () {
            return Pengaduan::where('status', 'Disetujui')->whereNull('id_petugas')->count();
        });

        $view->with('pendingCount', $pendingCount);
    }
}
