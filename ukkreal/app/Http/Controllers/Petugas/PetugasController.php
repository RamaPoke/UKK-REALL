<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Item;
use App\Models\TemporaryItem;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PetugasController extends Controller
{
    /**
     * Dashboard petugas - menampilkan statistik pengaduan
     */
    public function dashboard()
    {
        try {
            // Debug: Log untuk memastikan method dipanggil
            Log::info('PetugasController@dashboard called', ['user_id' => Auth::id()]);

            // Pastikan user memiliki data petugas
            $user = Auth::user();
            if (!$user || !$user->petugas) {
                Log::error('User petugas data not found', ['user_id' => Auth::id()]);
                return redirect()->route('login')->with('error', 'Data petugas tidak ditemukan. Silakan login kembali.');
            }

            $petugasId = $user->petugas->id_petugas;
            Log::info('Petugas ID found', ['petugas_id' => $petugasId]);

            // Statistik pengaduan untuk dashboard petugas
            $stats = [
                // Pengaduan yang diajukan user (belum di-approve/reject)
                'diajukan' => Pengaduan::where('status', 'Diajukan')->count(),

                // Pengaduan yang sedang dikerjakan (semua petugas)
                'diproses' => Pengaduan::where('status', 'Diproses')->count(),

                // Pengaduan yang selesai (semua petugas)
                'selesai' => Pengaduan::where('status', 'Selesai')->count(),

                // Pengaduan yang ditolak (semua petugas)
                'ditolak' => Pengaduan::where('status', 'Ditolak')->count(),
            ];

            // Pengaduan yang belum ditangani (pending) - untuk Today's Activity
            $pendingCount = Pengaduan::where('status', 'Disetujui')
                ->whereNull('id_petugas')
                ->count();

            // Total pengaduan yang pernah ditangani petugas ini
            $totalPengaduan = Pengaduan::whereIn('status', ['Diproses', 'Selesai', 'Ditolak'])
                ->where('id_petugas', $petugasId)
                ->count();

            // Pengaduan terbaru yang perlu ditangani (hanya yang sudah disetujui dan belum diambil)
            $pengaduanTerbaru = Pengaduan::where('status', 'Disetujui')
                ->whereNull('id_petugas')
                ->with(['user', 'item' => function ($query) {
                    $query->with('listLokasi.lokasi');
                }, 'temporaryItem'])
                ->latest()
                ->take(5)
                ->get();

            Log::info('Dashboard data prepared', ['stats' => $stats, 'pending' => $pendingCount, 'total' => $totalPengaduan]);

            return view('petugas.dashboard', compact('stats', 'pengaduanTerbaru', 'totalPengaduan', 'pendingCount'));
        } catch (\Exception $e) {
            Log::error('Dashboard error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            // Jika ada error, kembalikan dengan stats kosong
            $stats = [
                'diajukan' => 0,
                'diproses' => 0,
                'selesai' => 0,
                'ditolak' => 0,
            ];

            $totalPengaduan = 0;
            $pengaduanTerbaru = collect();
            $pendingCount = 0;

            return view('petugas.dashboard', compact('stats', 'pengaduanTerbaru', 'totalPengaduan', 'pendingCount'))
                ->with('error', 'Terjadi kesalahan saat memuat data: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan daftar pengaduan yang dapat ditangani petugas
     */
    public function pengaduanIndex(Request $request)
    {
        try {
            // Dapatkan ID petugas dari user yang sedang login
            $currentPetugasId = optional(Auth::user()->petugas)->id_petugas;

            // Eager load semua relasi yang digunakan di view untuk mencegah N+1 query
            $query = Pengaduan::with([
                'user',
                'item.listLokasi.lokasi',
                'temporaryItem',
                'subLokasi.lokasi',
                'petugas'
            ]);

            // Ambil status filter dari request
            $currentStatus = $request->get('status', 'all');

            // Filter berdasarkan status
            if ($request->filled('status')) {
                if ($request->status === 'tersedia' || $request->status === 'disetujui') {
                    $query->where('status', 'Disetujui')->whereNull('id_petugas');
                } elseif ($request->status === 'diajukan') {
                    // Petugas bisa lihat pengaduan yang masih pending approval
                    $query->where('status', 'Diajukan');
                } elseif ($request->status === 'diproses') {
                    if ($currentPetugasId) {
                        $query->where('status', 'Diproses')
                            ->where('id_petugas', $currentPetugasId);
                    }
                } elseif ($request->status === 'selesai') {
                    if ($currentPetugasId) {
                        $query->where('status', 'Selesai')
                            ->where('id_petugas', $currentPetugasId);
                    }
                } elseif ($request->status === 'ditolak') {
                    if ($currentPetugasId) {
                        $query->where('status', 'Ditolak')
                            ->where('id_petugas', $currentPetugasId);
                    }
                }
            } else {
                // Default: tampilkan semua pengaduan yang relevan untuk petugas
                $query->where(function ($q) use ($currentPetugasId) {
                    $q->whereIn('status', ['Diajukan', 'Disetujui']) // Pengaduan yang bisa dikelola
                        ->orWhere(function ($qq) use ($currentPetugasId) {
                            if ($currentPetugasId) {
                                $qq->whereIn('status', ['Diproses', 'Selesai', 'Ditolak'])
                                    ->where('id_petugas', $currentPetugasId);
                            }
                        });
                });
            }

            $pengaduan = $query->latest()->paginate(10);

            // Hitung statistik untuk ditampilkan di view
            $stats = [
                'diajukan' => Pengaduan::where('status', 'Diajukan')->count(),
                'diproses' => Pengaduan::where('status', 'Diproses')->count(),
                'selesai' => Pengaduan::where('status', 'Selesai')->count(),
                'ditolak' => Pengaduan::where('status', 'Ditolak')->count(),
            ];

            return view('petugas.pengaduan.index', compact('pengaduan', 'currentStatus', 'stats', 'currentPetugasId'));
        } catch (\Exception $e) {
            Log::error('PengaduanIndex error', ['error' => $e->getMessage()]);

            return view('petugas.pengaduan.index', [
                'pengaduan' => collect()->paginate(10),
                'currentStatus' => 'all',
                'currentPetugasId' => null,
                'stats' => [
                    'diajukan' => 0,
                    'diproses' => 0,
                    'selesai' => 0,
                    'ditolak' => 0,
                ]
            ])->with('error', 'Terjadi kesalahan saat memuat data pengaduan.');
        }
    }

    /**
     * Menampilkan detail pengaduan
     */
    public function pengaduanShow(Pengaduan $pengaduan)
    {
        try {
            // Sync temporary items that have been approved by admin (fixed to use Temp ID)
            $this->syncApprovedTemporaryItems($pengaduan);

            // Update: Petugas sekarang bisa akses pengaduan 'diajukan', 'disetujui', 'diproses', 'selesai'
            $petugas = Auth::user()->petugas;

            if (!$petugas) {
                return redirect()->route('petugas.pengaduan.index')
                    ->withErrors(['error' => 'Data petugas tidak ditemukan.']);
            }

            // Allow access to all valid statuses including 'Ditolak' for review purposes
            $allowedStatuses = ['Diajukan', 'Disetujui', 'Diproses', 'Selesai', 'Ditolak'];

            if (!in_array($pengaduan->status, $allowedStatuses)) {
                return redirect()->route('petugas.pengaduan.index')
                    ->withErrors(['error' => 'Status pengaduan tidak valid: "' . $pengaduan->status . '". Status yang valid: ' . implode(', ', $allowedStatuses)]);
            }

            // For processed or completed pengaduan, ensure it belongs to this petugas
            if (in_array($pengaduan->status, ['Diproses', 'Selesai']) && $pengaduan->id_petugas !== $petugas->id_petugas) {
                return redirect()->route('petugas.pengaduan.index')
                    ->withErrors(['error' => 'Anda tidak memiliki akses untuk pengaduan ini.']);
            }

            $pengaduan->load(['item' => function ($query) {
                $query->with('listLokasi.lokasi');
            }, 'user', 'petugas']);

            // Get temporary item data if this was a new item report
            $temporaryItem = null;
            if ($pengaduan->id_user) {
                // Try to extract Temp ID from deskripsi
                $tempId = null;
                if (preg_match('/Temp ID:\s*(\d+)/', $pengaduan->deskripsi, $matches)) {
                    $tempId = $matches[1];
                }

                if ($tempId) {
                    // Cari berdasarkan Temp ID yang ada di deskripsi
                    $temporaryItem = TemporaryItem::where('id_temporary', $tempId)
                        ->where('user_id', $pengaduan->id_user)
                        ->first();
                } else {
                    // Fallback: cari berdasarkan id_item atau yang terbaru
                    $temporaryItem = TemporaryItem::where('user_id', $pengaduan->id_user)
                        ->where(function ($query) use ($pengaduan) {
                            // Cari berdasarkan id_item jika sudah ada (sudah di-approve admin)
                            if ($pengaduan->id_item) {
                                $query->where('id_item', $pengaduan->id_item);
                            } else {
                                // Atau cari yang masih belum jadi item resmi untuk user ini
                                $query->whereNull('id_item');
                            }
                        })
                        ->latest()
                        ->first();
                }
            }

            // Check if there's a rejected temporary item (pengaduan ditolak)
            $rejectedTempItem = null;
            if ($pengaduan->status === 'Ditolak' && $pengaduan->id_temporary) {
                $rejectedTempItem = TemporaryItem::where('id_temporary', $pengaduan->id_temporary)->first();
            }

            return view('petugas.pengaduan.show', compact('pengaduan', 'rejectedTempItem', 'temporaryItem'));
        } catch (\Exception $e) {
            Log::error('PengaduanShow error', ['error' => $e->getMessage()]);

            return redirect()->route('petugas.pengaduan.index')
                ->withErrors(['error' => 'Terjadi kesalahan saat memuat detail pengaduan.']);
        }
    }

    /**
     * Memulai proses pengaduan (Disetujui → Diproses)
     * Semua petugas bisa mengambil dan memproses pengaduan apapun
     */
    public function prosesPengaduan($id)
    {
        try {
            $pengaduan = Pengaduan::findOrFail($id);

            // Tidak bisa memproses pengaduan yang sudah ditolak
            if ($pengaduan->status === 'Ditolak' || $pengaduan->status === 'ditolak') {
                return redirect()->back()
                    ->with('error', 'Pengaduan yang sudah ditolak tidak dapat diproses lagi.');
            }

            // Petugas bisa proses pengaduan dengan status 'Diajukan' atau 'Disetujui'
            if (!in_array($pengaduan->status, ['Diajukan', 'Disetujui'])) {
                return redirect()->back()
                    ->with('error', 'Pengaduan ini tidak bisa diproses. Status saat ini: ' . $pengaduan->status);
            }

            // Update status dan assign petugas (bisa ganti petugas jika sudah ada)
            $pengaduan->update([
                'status' => 'Diproses',
                'id_petugas' => Auth::user()->petugas->id_petugas,
                'tgl_diproses' => now(),
            ]);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Diproses',
                $pengaduan->id_pengaduan
            );

            // Kirim notifikasi assignment jika ada nama petugas
            if (Auth::user()->petugas) {
                \App\Services\NotificationService::notifyPengaduanAssigned(
                    $pengaduan->id_user,
                    $pengaduan->nama_pengaduan,
                    Auth::user()->petugas->nama_petugas,
                    $pengaduan->id_pengaduan
                );
            }

            Log::info('Pengaduan diambil untuk diproses', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'petugas_id' => Auth::user()->petugas->id_petugas,
                'has_temporary_item' => $pengaduan->id_temporary !== null
            ]);

            return redirect()->route('petugas.pengaduan.show', $pengaduan->id_pengaduan)
                ->with('success', '✅ Pengaduan berhasil diambil dan sedang diproses!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menyelesaikan pengaduan (Diproses → Selesai)
     */
    public function selesaikanPengaduan(Request $request, $id)
    {
        $request->validate([
            'saran_petugas' => 'required|string|min:10|max:1000',
        ], [
            'saran_petugas.required' => 'Catatan/saran petugas harus diisi.',
            'saran_petugas.min' => 'Catatan minimal 10 karakter.',
            'saran_petugas.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        try {
            $pengaduan = Pengaduan::findOrFail($id);

            // Validasi: bisa diselesaikan dari status Diajukan, Disetujui, atau Diproses
            $allowedStatuses = ['Diajukan', 'Disetujui', 'Diproses'];

            if (!in_array($pengaduan->status, $allowedStatuses)) {
                return redirect()->back()->with('error', 'Pengaduan tidak dapat diselesaikan. Status saat ini: ' . $pengaduan->status . '. Hanya pengaduan dengan status Diajukan, Disetujui, atau Diproses yang dapat diselesaikan.');
            }

            // Assign petugas jika belum ada
            $updateData = [
                'status' => 'Selesai',
                'saran_petugas' => $request->saran_petugas,
                'tgl_selesai' => now(),
            ];

            // Jika pengaduan belum punya petugas, assign ke petugas yang menyelesaikan
            if (!$pengaduan->id_petugas) {
                $updateData['id_petugas'] = Auth::user()->petugas->id_petugas ?? null;
            }

            // Update status ke selesai dan simpan catatan
            $pengaduan->update($updateData);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Selesai',
                $pengaduan->id_pengaduan
            );

            // Kirim notifikasi tanggapan baru
            \App\Services\NotificationService::notifyNewResponse(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                $pengaduan->id_pengaduan
            );

            return redirect()->route('petugas.pengaduan.index')
                ->with('success', 'Pengaduan berhasil diselesaikan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form untuk menyelesaikan pengaduan
     * Semua petugas bisa menyelesaikan pengaduan apapun
     */
    public function formSelesaikan(Pengaduan $pengaduan)
    {
        // Bisa selesaikan dari status: Diajukan, Disetujui, atau Diproses
        $allowedStatuses = ['Diajukan', 'Disetujui', 'Diproses'];

        if (!in_array($pengaduan->status, $allowedStatuses)) {
            return redirect()->back()
                ->withErrors(['error' => 'Pengaduan tidak dapat diselesaikan. Status saat ini: ' . $pengaduan->status]);
        }

        $pengaduan->load(['item.listLokasi.lokasi', 'user']);

        return view('petugas.pengaduan.selesaikan', compact('pengaduan'));
    }

    /**
     * Sistem Barang Baru (Temporary Item) - ALUR YANG DISEDERHANAKAN:
     *
     * PETUGAS:
     * 1. Approve pengaduan → Status: "Disetujui" (barang baru siap divalidasi admin)
     * 2. ATAU Reject pengaduan → Status: "Ditolak" (barang tidak relevan)
     * 3. Proses pengaduan (perbaikan/penggantian) → Status: "Diproses"
     * 4. Selesaikan dengan catatan → Status: "Selesai"
     *
     * ADMIN (Paralel):
     * - Validasi barang baru di dashboard admin (untuk pengaduan dengan status "Disetujui")
     * - Approve → buat item di tabel items, update temporary_item.id_item
     * - Reject → update pengaduan.status = "Ditolak"
     *
     * CATATAN: Semua tracking status ada di tabel pengaduan
     */

    /**
     * Approve pengaduan dari status 'Diajukan' ke 'Disetujui'
     * Petugas approve bahwa pengaduan ini valid dan siap diproses
     */
    public function approvePengaduan(Pengaduan $pengaduan)
    {
        try {
            // Hanya bisa approve dari status 'Diajukan'
            if ($pengaduan->status !== 'Diajukan') {
                return redirect()->back()
                    ->with('error', 'Pengaduan tidak dalam status yang dapat disetujui.');
            }

            // Update status ke Disetujui
            $pengaduan->update([
                'status' => 'Disetujui',
            ]);

            // Tidak perlu update temporary item lagi - semua tracking di pengaduan

            Log::info('Pengaduan approved by petugas', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'petugas_id' => Auth::user()->petugas->id_petugas ?? null,
                'has_temporary_item' => $pengaduan->id_temporary !== null
            ]);

            $message = $pengaduan->id_temporary
                ? '✅ Pengaduan berhasil disetujui! Barang baru akan masuk ke validasi admin. Anda dapat langsung memproses pengaduan ini.'
                : '✅ Pengaduan berhasil disetujui! Sekarang Anda dapat memprosesnya.';

            return redirect()->route('petugas.pengaduan.show', $pengaduan)
                ->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Error approving pengaduan', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Reject pengaduan dari status 'Diajukan' atau 'Diproses' ke 'Ditolak'
     */
    public function rejectPengaduan(Pengaduan $pengaduan)
    {
        try {
            // Bisa tolak jika status: Diajukan, Disetujui, atau Diproses
            $allowedStatuses = ['Diajukan', 'Disetujui', 'Diproses'];

            if (!in_array($pengaduan->status, $allowedStatuses)) {
                return redirect()->back()
                    ->with('error', 'Pengaduan tidak dapat ditolak. Status saat ini: ' . $pengaduan->status . '. Hanya pengaduan dengan status Diajukan, Disetujui, atau Diproses yang dapat ditolak.');
            }

            $pengaduan->update([
                'status' => 'Ditolak',
                'id_petugas' => Auth::user()->petugas->id_petugas ?? null,
                'saran_petugas' => 'Pengaduan ditolak oleh petugas karena tidak sesuai dengan kriteria atau tidak layak untuk diproses lebih lanjut.',
                'tgl_selesai' => now(),
            ]);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Ditolak',
                $pengaduan->id_pengaduan
            );

            Log::info('Pengaduan rejected by petugas', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'petugas_id' => Auth::user()->petugas->id_petugas ?? null,
                'previous_status' => $pengaduan->status
            ]);

            return redirect()->route('petugas.pengaduan.index')
                ->with('success', '❌ Pengaduan berhasil ditolak. Pengguna akan mendapat notifikasi.');
        } catch (\Exception $e) {
            Log::error('Error rejecting pengaduan', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Check and sync temporary items that have been approved by admin
     */
    private function syncApprovedTemporaryItems(Pengaduan $pengaduan)
    {
        // Only check for pengaduan without item (new items)
        if ($pengaduan->id_item !== null) {
            return;
        }

        // Extract Temp ID from deskripsi untuk mencari temporary item yang spesifik
        $tempId = null;
        if (preg_match('/Temp ID:\s*(\d+)/', $pengaduan->deskripsi, $matches)) {
            $tempId = $matches[1];
        }

        if (!$tempId) {
            Log::info('No Temp ID found in pengaduan deskripsi', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'deskripsi' => $pengaduan->deskripsi
            ]);
            return;
        }

        // Find approved temporary item (yang sudah jadi item resmi)
        $approvedTempItem = TemporaryItem::where('id_temporary', $tempId)
            ->where('user_id', $pengaduan->id_user)
            ->whereNotNull('id_item') // Sudah di-approve admin
            ->first();

        if ($approvedTempItem && $approvedTempItem->id_item) {
            // Update pengaduan with the approved item
            $pengaduan->update([
                'id_item' => $approvedTempItem->id_item,
                'saran_petugas' => 'Barang baru telah disetujui dan didaftarkan oleh admin. Pengaduan dapat diproses.',
            ]);

            Log::info('Pengaduan updated with approved item', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'item_id' => $approvedTempItem->id_item,
                'temp_item_id' => $approvedTempItem->id_temporary
            ]);
        }
    }



    /**
     * Delete pengaduan (hanya untuk pengaduan yang sudah Selesai atau Ditolak)
     * Soft delete - pengguna masih bisa melihat di riwayat mereka
     */
    public function destroyPengaduan(Pengaduan $pengaduan)
    {
        try {
            // Hanya bisa hapus pengaduan yang sudah Selesai atau Ditolak
            if (!in_array($pengaduan->status, ['Selesai', 'Ditolak'])) {
                return redirect()->back()
                    ->with('error', 'Hanya pengaduan dengan status Selesai atau Ditolak yang dapat dihapus. Status saat ini: ' . $pengaduan->status);
            }

            // Validasi: Petugas hanya bisa hapus pengaduan yang ditangani olehnya
            $petugasId = Auth::user()->petugas->id_petugas;
            if ($pengaduan->id_petugas != $petugasId) {
                return redirect()->back()
                    ->with('error', 'Anda hanya dapat menghapus pengaduan yang ditangani oleh Anda sendiri.');
            }

            $pengaduanId = $pengaduan->id_pengaduan;
            $pengaduanNama = $pengaduan->nama_pengaduan;

            // Soft delete pengaduan (tidak terhapus permanen, hanya disembunyikan dari admin/petugas)
            // Pengguna masih bisa melihat pengaduan ini di riwayat mereka
            $pengaduan->delete();

            Log::info('Pengaduan soft deleted by petugas', [
                'pengaduan_id' => $pengaduanId,
                'pengaduan_nama' => $pengaduanNama,
                'deleted_by' => Auth::id(),
                'user_role' => Auth::user()->role,
                'petugas_id' => $petugasId,
            ]);

            return redirect()->route('petugas.pengaduan.index')
                ->with('success', 'Pengaduan "' . $pengaduanNama . '" berhasil dihapus dari sistem. Pengguna masih dapat melihat riwayat pengaduan ini.');
        } catch (\Exception $e) {
            Log::error('Error deleting pengaduan by petugas', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan ?? 'unknown'
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Display all notifications for petugas
     */
    public function notificationIndex()
    {
        $notifications = \App\Services\NotificationService::getUserNotifications(Auth::id());

        return view('petugas.notifications.index', compact('notifications'));
    }

    /**
     * Mark notification as read and redirect to target
     */
    public function notificationRead($id)
    {
        $notification = \App\Models\Notification::findOrFail($id);

        // Pastikan notification milik user yang sedang login
        if ($notification->id_user != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Mark as read
        \App\Services\NotificationService::markAsRead($id);

        // Redirect berdasarkan tipe
        if ($notification->link) {
            return redirect($notification->link);
        }

        return redirect()->route('petugas.dashboard');
    }

    /**
     * Mark notification as read via AJAX (no redirect)
     */
    public function notificationMarkAsRead($id)
    {
        $notification = \App\Models\Notification::findOrFail($id);

        // Pastikan notification milik user yang sedang login
        if ($notification->user_id != Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Mark as read
        \App\Services\NotificationService::markAsRead($id);

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public function notificationMarkAllRead()
    {
        \App\Services\NotificationService::markAllAsRead(Auth::id());

        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai sudah dibaca');
    }
}
