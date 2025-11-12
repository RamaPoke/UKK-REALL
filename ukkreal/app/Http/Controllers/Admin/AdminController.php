<?php

// phpcs:disable PSR1.Methods.CamelCapsMethodName.NotCamelCaps
// @phpstan-ignore-next-line

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemporaryItem;
use App\Models\Item;
use App\Models\Pengaduan;
use App\Models\ListLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Admin Controller
 * 
 * All method parameters are automatically injected by Laravel's service container
 * and route model binding. Static analyzers may incorrectly report undefined variables.
 * 
 * @phpstan-ignore-next-line
 * @SuppressWarnings(PHPMD)
 * @suppress PhanUndeclaredVariable
 */
class AdminController extends Controller
{
    /**
     * Show admin dashboard with pending validations
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get pending validations count - semua barang baru yang belum divalidasi
        // Admin bisa validasi kapan saja, tidak perlu tunggu petugas approve
        $pendingValidations = TemporaryItem::whereNull('id_item') // Barang belum di-approve menjadi item resmi
            ->count();

        // Get recent temporary items for quick overview
        $recentTempItems = TemporaryItem::with(['user', 'subLokasi.lokasi'])
            ->whereNull('id_item') // Barang yang belum jadi item resmi
            ->latest()
            ->take(5)
            ->get();

        // Get more relevant admin metrics
        $validatedToday = TemporaryItem::whereNotNull('id_item') // Sudah divalidasi (sudah jadi item)
            ->whereDate('updated_at', today())
            ->count();

        $totalItems = \App\Models\Item::count();

        // Rejected items = pengaduan dengan temporary item yang ditolak
        $rejectedItems = Pengaduan::whereNotNull('id_temporary')
            ->where('status', 'Ditolak')
            ->count();

        return view('admin.dashboard', compact('pendingValidations', 'recentTempItems', 'validatedToday', 'totalItems', 'rejectedItems'));
    }

    /**
     * Show list of temporary items pending admin validation
     */
    public function pendingValidations()
    {
        // Ambil semua barang baru yang belum divalidasi admin
        // Tidak peduli status pengaduan - admin bisa validasi kapan saja
        $tempItems = TemporaryItem::with(['user', 'subLokasi.lokasi', 'pengaduan'])
            ->whereNull('id_item') // Barang belum di-approve menjadi item resmi
            ->latest()
            ->paginate(10);

        return view('admin.temporary-items.index', compact('tempItems'));
    }

    /**
     * Show details of specific temporary item for validation
     */
    public function showTempItem(TemporaryItem $tempItem)
    {
        // Cek apakah barang sudah di-approve (sudah jadi item resmi)
        if ($tempItem->id_item !== null) {
            return redirect()->route('admin.pending-validations')
                ->with('error', 'Item ini sudah divalidasi dan menjadi item resmi.');
        }

        $tempItem->load(['user', 'subLokasi.lokasi']);

        // Get related pengaduan by id_temporary
        $relatedPengaduan = Pengaduan::where('id_temporary', $tempItem->id_temporary)
            ->with(['user', 'petugas'])
            ->first();

        return view('admin.temporary-items.show', compact('tempItem', 'relatedPengaduan'));
    }

    /**
     * Approve temporary item and create permanent item
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TemporaryItem  $tempItem
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approveTempItem(Request $request, TemporaryItem $tempItem)
    {
        // Admin tidak perlu edit lagi - data langsung dari pengguna
        try {
            DB::beginTransaction();

            // Validate - hanya barang yang belum jadi item resmi yang bisa divalidasi
            if ($tempItem->id_item !== null) {
                return redirect()->back()
                    ->with('error', 'Item ini sudah divalidasi dan menjadi item resmi.');
            }

            // Create permanent item - langsung ambil data dari temporary item (input pengguna)
            $newItem = Item::create([
                'nama_item' => $tempItem->nama_barang_baru,
                'deskripsi' => $tempItem->deskripsi,
                'lokasi' => $tempItem->listLokasi->lokasi->nama_lokasi . ' - ' . $tempItem->listLokasi->nama_lokasi, // Format: "Ruang Kelas - Ruang 10A"
                'id_list' => $tempItem->id_list, // Kategori lokasi dari pilihan pengguna
                'foto' => $tempItem->foto,
            ]);

            // Update temporary item - tandai sudah jadi item resmi
            $tempItem->update([
                'id_item' => $newItem->id_item,
            ]);

            // Update pengaduan terkait - link ke item resmi yang baru dibuat
            $relatedPengaduan = Pengaduan::where('id_temporary', $tempItem->id_temporary)->first();

            if ($relatedPengaduan) {
                $relatedPengaduan->update([
                    'id_item' => $newItem->id_item, // Link ke item resmi
                    // Status pengaduan TIDAK DIUBAH - tetap sesuai proses petugas
                ]);

                // Kirim notifikasi ke user
                \App\Services\NotificationService::notifyItemApproved(
                    $relatedPengaduan->id_user,
                    $newItem->nama_item,
                    $relatedPengaduan->id_pengaduan
                );

                Log::info('Pengaduan terkait di-update dengan item resmi', [
                    'pengaduan_id' => $relatedPengaduan->id_pengaduan,
                    'new_item_id' => $newItem->id_item,
                    'status_pengaduan' => $relatedPengaduan->status
                ]);
            }

            DB::commit();

            Log::info('✅ Barang baru disetujui admin', [
                'temporary_item_id' => $tempItem->id_temporary,
                'new_item_id' => $newItem->id_item,
                'admin_id' => Auth::id(),
                'pengaduan_id' => $relatedPengaduan->id_pengaduan ?? null
            ]);

            return redirect()->route('admin.pending-validations')
                ->with('success', 'Barang baru berhasil disetujui dan masuk ke master data item!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error approving temporary item by admin', [
                'error' => $e->getMessage(),
                'temporary_item_id' => $tempItem->id_temporary
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui barang: ' . $e->getMessage());
        }
    }

    /**
     * Reject temporary item
     */
    public function rejectTempItem(Request $request, TemporaryItem $tempItem)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan harus diisi.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        try {
            DB::beginTransaction();

            // Validate - hanya barang yang belum jadi item resmi yang bisa ditolak
            if ($tempItem->id_item !== null) {
                return redirect()->back()
                    ->with('error', 'Item ini sudah divalidasi dan menjadi item resmi.');
            }

            // Cari pengaduan terkait
            $relatedPengaduan = Pengaduan::where('id_temporary', $tempItem->id_temporary)->first();

            if ($relatedPengaduan) {
                // Update status pengaduan menjadi Ditolak
                $relatedPengaduan->update([
                    'status' => 'Ditolak',
                    'saran_petugas' => 'Barang baru ditolak oleh admin. Alasan: ' . $request->alasan_penolakan,
                ]);

                // Kirim notifikasi ke user
                \App\Services\NotificationService::notifyItemRejected(
                    $relatedPengaduan->id_user,
                    $tempItem->nama_barang_baru,
                    $relatedPengaduan->id_pengaduan
                );
            }

            // Temporary item tetap ada di database untuk histori, tapi tidak jadi item resmi
            // (id_item tetap NULL)

            DB::commit();

            Log::info('Temporary item rejected by admin', [
                'temporary_item_id' => $tempItem->id_temporary,
                'admin_id' => Auth::id(),
                'alasan_penolakan' => $request->alasan_penolakan,
            ]);

            return redirect()->route('admin.pending-validations')
                ->with('success', 'Barang baru telah ditolak. Petugas akan melihat notifikasi dan menangani pengaduan terkait.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error rejecting temporary item by admin', [
                'error' => $e->getMessage(),
                'temporary_item_id' => $tempItem->id_temporary
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak barang: ' . $e->getMessage());
        }
    }

    /**
     * Show history of all validated items
     */
    public function validationHistory()
    {
        // Tampilkan semua temporary item
        // - Yang sudah jadi item resmi (id_item != NULL) = Approved
        // - Yang pengaduannya ditolak = Rejected
        $tempItems = TemporaryItem::with(['user', 'item', 'subLokasi.lokasi'])
            ->latest()
            ->paginate(15);

        return view('admin.temporary-items.history', compact('tempItems'));
    }

    /**
     * Show list of all pengaduan for admin
     */
    public function pengaduanIndex(Request $request)
    {
        $query = Pengaduan::with(['user', 'petugas', 'item']);

        // Filter by status if provided
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Order by ID descending (newest first)
        $pengaduans = $query->orderBy('id_pengaduan', 'desc')->paginate(15);

        return view('admin.pengaduan.pengaduan', compact('pengaduans'));
    }

    /**
     * Show detail of a specific pengaduan for admin
     */
    public function pengaduanShow(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user', 'petugas', 'item']);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Admin approves a pengaduan (marks as completed)
     * Admin can approve pengaduan with status 'Diajukan', 'Disetujui', 'proses', or 'Diproses'
     */
    public function approvePengaduan(Request $request, Pengaduan $pengaduan)
    {
        // Admin bisa approve dari status: Diajukan, Disetujui, proses, atau Diproses
        $allowedStatuses = ['Diajukan', 'Disetujui', 'proses', 'Diproses'];

        if (!in_array($pengaduan->status, $allowedStatuses)) {
            return redirect()->back()
                ->with('error', 'Pengaduan tidak dapat diselesaikan. Status saat ini: ' . $pengaduan->status . '. Hanya pengaduan dengan status Diajukan, Disetujui, atau Proses yang dapat diselesaikan.');
        }

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => 'Selesai',
                'saran_petugas' => 'Pengaduan telah diselesaikan oleh admin.',
                'tgl_selesai' => now(),
            ]);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Selesai',
                $pengaduan->id_pengaduan
            );

            DB::commit();

            Log::info('Pengaduan approved by admin', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'admin_id' => Auth::id(),
                'previous_status' => $pengaduan->status
            ]);

            return redirect()->route('admin.pengaduan.show', $pengaduan)
                ->with('success', 'Pengaduan berhasil diselesaikan.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error approving pengaduan by admin', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyetujui pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Admin rejects a pengaduan
     * Admin can reject pengaduan with status 'Diajukan', 'Disetujui', or 'proses'
     */
    public function rejectPengaduan(Request $request, Pengaduan $pengaduan)
    {
        // Admin bisa tolak pengaduan dengan status: Diajukan, Disetujui, atau proses
        $allowedStatuses = ['Diajukan', 'Disetujui', 'proses', 'Diproses'];

        if (!in_array($pengaduan->status, $allowedStatuses)) {
            return redirect()->back()
                ->with('error', 'Pengaduan tidak dapat ditolak. Status saat ini: ' . $pengaduan->status . '. Hanya pengaduan dengan status Diajukan, Disetujui, atau Proses yang dapat ditolak.');
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => 'Ditolak',
                'tanggapan' => 'Pengaduan ditolak oleh admin. Alasan: ' . $request->alasan_penolakan,
                'tgl_selesai' => now(),
            ]);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Ditolak',
                $pengaduan->id_pengaduan
            );

            DB::commit();

            Log::info('Pengaduan rejected by admin', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'admin_id' => Auth::id(),
                'reason' => $request->alasan_penolakan,
                'previous_status' => $pengaduan->status
            ]);

            return redirect()->route('admin.pengaduan.show', $pengaduan)
                ->with('success', 'Pengaduan berhasil ditolak.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error rejecting pengaduan by admin', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menolak pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit pengaduan (for admin/petugas to update status, etc.)
     */
    public function editPengaduan(Pengaduan $pengaduan)
    {
        $pengaduan->load(['user', 'petugas', 'item']);

        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    /**
     * Update pengaduan (status, tanggapan)
     * Petugas yang update akan otomatis tercatat sebagai penangani
     */
    public function updatePengaduan(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:Diajukan,Diproses,Selesai,Ditolak',
            'tanggapan' => 'required_if:status,Selesai,Ditolak|nullable|string|max:1000',
        ], [
            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status tidak valid.',
            'tanggapan.required_if' => 'Tanggapan wajib diisi untuk status Selesai atau Ditolak.',
            'tanggapan.max' => 'Tanggapan maksimal 1000 karakter.',
        ]);

        try {
            DB::beginTransaction();

            // Validasi transisi status
            $currentStatus = $pengaduan->status;
            $newStatus = $request->status;

            // Define allowed status transitions (using proper case)
            $allowedTransitions = [
                'Diajukan' => ['Diproses', 'Ditolak'],
                'Diproses' => ['Selesai', 'Ditolak'],
                'Selesai' => [], // selesai tidak bisa diubah
                'Ditolak' => [], // ditolak tidak bisa diubah
            ];

            if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [])) {
                return redirect()->back()
                    ->with('error', "Status tidak dapat diubah dari '{$currentStatus}' ke '{$newStatus}'.");
            }

            // Validasi untuk status Diproses - harus ada id_item
            // KECUALI jika pengaduan menggunakan item existing (id_temporary === null)
            if ($newStatus === 'Diproses') {
                // Jika ada temporary item (barang baru), harus sudah divalidasi
                if ($pengaduan->id_temporary !== null && $pengaduan->id_item === null) {
                    return redirect()->back()
                        ->with('error', 'Item baru belum divalidasi. Silakan validasi item terlebih dahulu sebelum memproses pengaduan.');
                }
                // Jika tidak ada temporary item (item existing), harus ada id_item
                if ($pengaduan->id_temporary === null && $pengaduan->id_item === null) {
                    return redirect()->back()
                        ->with('error', 'Pengaduan harus memiliki item yang valid sebelum diproses.');
                }
            }

            $updateData = [
                'status' => $newStatus,
            ];

            // Set tgl_diproses jika status berubah ke proses untuk pertama kali
            if ($newStatus === 'Diproses' && !$pengaduan->tgl_diproses) {
                $updateData['tgl_diproses'] = now();
            }

            // If there's a response
            if ($request->tanggapan) {
                $updateData['tanggapan'] = $request->tanggapan;
            }

            // If status is selesai or ditolak, set completion date
            if (in_array($newStatus, ['Selesai', 'Ditolak'])) {
                $updateData['tgl_selesai'] = now();

                // Pastikan ada tanggapan
                if (empty($request->tanggapan)) {
                    return redirect()->back()
                        ->with('error', 'Tanggapan harus diisi untuk status Selesai atau Ditolak.');
                }
            }

            $pengaduan->update($updateData);

            DB::commit();

            // Kirim notifikasi ke user berdasarkan status baru
            $statusMessages = [
                'Diproses' => 'Diproses',
                'Selesai' => 'Selesai',
                'Ditolak' => 'Ditolak',
            ];

            if (isset($statusMessages[$newStatus])) {
                \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                    $pengaduan->id_user,
                    $pengaduan->nama_pengaduan,
                    $statusMessages[$newStatus],
                    $pengaduan->id_pengaduan
                );
            }

            Log::info('Pengaduan updated by admin', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'updated_by' => Auth::id(),
                'user_role' => Auth::user()->role,
                'old_status' => $currentStatus,
                'new_status' => $newStatus,
            ]);

            // Determine success message based on new status
            $messages = [
                'Diproses' => 'Pengaduan berhasil diubah ke status Diproses.',
                'Selesai' => 'Pengaduan berhasil diselesaikan!',
                'Ditolak' => 'Pengaduan berhasil ditolak.',
            ];

            return redirect()->route('admin.pengaduan.show', $pengaduan)
                ->with('success', $messages[$newStatus] ?? 'Pengaduan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error updating pengaduan', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memperbarui pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * Admin proses pengaduan (change status from 'dikirim' to 'proses')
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

            // Validasi: hanya bisa memproses pengaduan dengan status 'Diajukan'
            if ($pengaduan->status !== 'Diajukan') {
                return redirect()->back()
                    ->with('error', 'Pengaduan hanya dapat diproses jika berstatus "Diajukan". Status saat ini: ' . $pengaduan->status);
            }

            // Validasi: untuk item baru, harus sudah di-approve (ada id_item)
            if ($pengaduan->id_item === null) {
                return redirect()->back()
                    ->with('error', 'Item baru belum divalidasi. Silakan validasi item terlebih dahulu sebelum memproses pengaduan.');
            }

            // Update status ke 'Diproses'
            $pengaduan->update([
                'status' => 'Diproses',
                'tgl_diproses' => now(),
            ]);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Diproses',
                $pengaduan->id_pengaduan
            );

            Log::info('Pengaduan processed by admin', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'admin_id' => Auth::id(),
            ]);

            return redirect()->route('admin.pengaduan.show', $pengaduan->id_pengaduan)
                ->with('success', 'Pengaduan berhasil diproses!');
        } catch (\Exception $e) {
            Log::error('Error processing pengaduan by admin', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $id
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show form to complete pengaduan
     */
    public function formSelesaikan(Pengaduan $pengaduan)
    {
        // Admin bisa selesaikan dari status: Diajukan, Disetujui, proses, atau Diproses
        $allowedStatuses = ['Diajukan', 'Disetujui', 'proses', 'Diproses'];

        if (!in_array($pengaduan->status, $allowedStatuses)) {
            return redirect()->back()
                ->with('error', 'Pengaduan tidak dapat diselesaikan. Status saat ini: ' . $pengaduan->status . '. Hanya pengaduan dengan status Diajukan, Disetujui, atau Proses yang dapat diselesaikan.');
        }

        $pengaduan->load(['item.listLokasi.lokasi', 'user']);

        return view('admin.pengaduan.selesaikan', compact('pengaduan'));
    }

    /**
     * Complete pengaduan (change from 'Diajukan', 'Disetujui', or 'proses' to 'selesai')
     */
    public function selesaikanPengaduan(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string|min:10|max:1000',
        ], [
            'tanggapan.required' => 'Tanggapan harus diisi.',
            'tanggapan.min' => 'Tanggapan minimal 10 karakter.',
            'tanggapan.max' => 'Tanggapan maksimal 1000 karakter.',
        ]);

        try {
            $pengaduan = Pengaduan::findOrFail($id);

            // Admin bisa selesaikan dari status: Diajukan, Disetujui, proses, atau Diproses
            $allowedStatuses = ['Diajukan', 'Disetujui', 'proses', 'Diproses'];

            if (!in_array($pengaduan->status, $allowedStatuses)) {
                return redirect()->back()
                    ->with('error', 'Pengaduan tidak dapat diselesaikan. Status saat ini: ' . $pengaduan->status . '. Hanya pengaduan dengan status Diajukan, Disetujui, atau Proses yang dapat diselesaikan.');
            }

            // Update status ke selesai dan simpan tanggapan
            $pengaduan->update([
                'status' => 'Selesai',
                'tanggapan' => $request->tanggapan,
                'tgl_selesai' => now(),
            ]);

            // Kirim notifikasi ke user
            \App\Services\NotificationService::notifyPengaduanStatusUpdated(
                $pengaduan->id_user,
                $pengaduan->nama_pengaduan,
                'Selesai',
                $pengaduan->id_pengaduan
            );

            Log::info('Pengaduan completed by admin', [
                'pengaduan_id' => $pengaduan->id_pengaduan,
                'admin_id' => Auth::id(),
                'previous_status' => $pengaduan->status
            ]);

            return redirect()->route('admin.pengaduan.index')
                ->with('success', 'Pengaduan berhasil diselesaikan!');
        } catch (\Exception $e) {
            Log::error('Error completing pengaduan by admin', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $id
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Delete pengaduan (hanya untuk pengaduan yang sudah Selesai atau Ditolak)
     */
    public function destroyPengaduan(Pengaduan $pengaduan)
    {
        try {
            // Hanya bisa hapus pengaduan yang sudah Selesai atau Ditolak
            if (!in_array($pengaduan->status, ['Selesai', 'Ditolak'])) {
                return redirect()->back()
                    ->with('error', 'Hanya pengaduan dengan status Selesai atau Ditolak yang dapat dihapus. Status saat ini: ' . $pengaduan->status);
            }

            $pengaduanId = $pengaduan->id_pengaduan;
            $pengaduanNama = $pengaduan->nama_pengaduan;

            // Soft delete pengaduan (tidak terhapus permanen, hanya disembunyikan dari admin/petugas)
            // Pengguna masih bisa melihat pengaduan ini di riwayat mereka
            $pengaduan->delete();

            Log::info('Pengaduan soft deleted', [
                'pengaduan_id' => $pengaduanId,
                'pengaduan_nama' => $pengaduanNama,
                'deleted_by' => Auth::id(),
                'user_role' => Auth::user()->role,
            ]);

            return redirect()->route('admin.pengaduan.index')
                ->with('success', 'Pengaduan "' . $pengaduanNama . '" berhasil dihapus dari sistem. Pengguna masih dapat melihat riwayat pengaduan ini.');
        } catch (\Exception $e) {
            Log::error('Error deleting pengaduan', [
                'error' => $e->getMessage(),
                'pengaduan_id' => $pengaduan->id_pengaduan
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus pengaduan: ' . $e->getMessage());
        }
    }

    /**
     * REMOVED: approveNewItem() and rejectNewItem() methods
     * Admin now validates items directly through temporary-items routes:
     * - admin.temporary-items.approve (approveTempItem)
     * - admin.temporary-items.reject (rejectTempItem)
     */


    // ==================== ITEM MANAGEMENT ====================

    /**
     * Display a listing of items with lokasi and sublokasi
     */
    public function itemIndex()
    {
        $items = \App\Models\Item::with(['listLokasi.lokasi'])
            ->orderBy('nama_item', 'asc')
            ->paginate(20);

        return view('admin.items.index', compact('items'));
    }

    /**
     * Show the form for creating a new item
     */
    public function itemCreate()
    {
        $lokasi = \App\Models\Lokasi::all();
        return view('admin.items.create', compact('lokasi'));
    }

    /**
     * Store a newly created item
     */
    public function itemStore(Request $request)
    {
        $validated = $request->validate([
            'nama_item' => 'required|string|max:255',
            'id_list' => 'required|exists:list_lokasi,id_list',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $data = $validated;

            // Upload foto jika ada
            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('items', 'public');
            }

            \App\Models\Item::create($data);

            return redirect()->route('admin.items.index')
                ->with('success', 'Item berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan item: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified item
     * 
     * @param \App\Models\Item $item
     * @return \Illuminate\View\View
     * @phpstan-ignore-next-line
     */
    public function itemEdit(\App\Models\Item $item)
    {
        $lokasi = \App\Models\Lokasi::all();
        $item->load('listLokasi.lokasi');

        return view('admin.items.edit', compact('item', 'lokasi'));
    }

    /**
     * Update the specified item
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Item $item
     * @return \Illuminate\Http\RedirectResponse
     * @phpstan-ignore-next-line
     */
    public function itemUpdate(Request $request, \App\Models\Item $item)
    {
        // Log input untuk debugging
        Log::info('Item Update Request', [
            'item_id' => $item->id_item,
            'request_all' => $request->all(),
            'has_deskripsi' => $request->has('deskripsi'),
            'deskripsi_value' => $request->input('deskripsi'),
        ]);

        $validated = $request->validate([
            'nama_item' => 'required|string|max:255',
            'id_list' => 'required|exists:list_lokasi,id_list',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $data = $validated;

            // Upload foto baru jika ada
            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                    Storage::disk('public')->delete($item->foto);
                }
                $data['foto'] = $request->file('foto')->store('items', 'public');
            }

            Log::info('Data yang akan diupdate', ['data' => $data]);

            $item->update($data);

            Log::info('Item updated successfully', ['item_id' => $item->id_item]);

            return redirect()->route('admin.items.index')
                ->with('success', 'Item berhasil diupdate!');
        } catch (\Exception $e) {
            Log::error('Error updating item', [
                'item_id' => $item->id_item,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengupdate item: ' . $e->getMessage());
        }
    }


    /**
     * Remove the specified item
     * 
     * @param \App\Models\Item $item
     * @return \Illuminate\Http\RedirectResponse
     * @phpstan-ignore-next-line
     */
    public function itemDestroy(\App\Models\Item $item)
    {
        try {
            // Cek apakah item sedang digunakan di pengaduan
            $pengaduanCount = \App\Models\Pengaduan::where('id_item', $item->id_item)->count();

            if ($pengaduanCount > 0) {
                return redirect()->back()
                    ->with('error', 'Item tidak bisa dihapus karena masih digunakan di ' . $pengaduanCount . ' pengaduan.');
            }

            // Hapus foto jika ada
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }

            $item->delete();

            return redirect()->route('admin.items.index')
                ->with('success', 'Item berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus item: ' . $e->getMessage());
        }
    }

    /**
     * Get sub lokasi by lokasi ID (for dynamic form)
     * 
     * @param int $id_lokasi
     * @return \Illuminate\Http\JsonResponse
     * @phpstan-ignore-next-line
     */
    public function getSubLokasi($id_lokasi)
    {
        $subLokasi = \App\Models\ListLokasi::where('id_lokasi', $id_lokasi)
            ->orderBy('nama_lokasi')
            ->get(['id_list', 'nama_lokasi']);

        return response()->json($subLokasi);
    }


    // ==================== PETUGAS MANAGEMENT ====================

    /**
     * Display a listing of petugas.
     */
    public function petugas()
    {
        $petugas = \App\Models\Petugas::with('user')->paginate(10);
        $users = \App\Models\User::where('role', 'pengguna')->paginate(10);

        return view('admin.user.index', compact('petugas', 'users'));
    }

    /**
     * Show the form for creating a new petugas.
     */
    public function createPetugas()
    {
        return view('admin.petugas.create');
    }

    /**
     * Store a newly created petugas in storage.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @phpstan-ignore-next-line
     */
    public function storePetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nip' => 'required|string|max:50|unique:petugas',
            'nama' => 'required|string|max:255',
            'telp' => 'required|string|max:20',
        ]);

        try {
            DB::beginTransaction();

            // Create user account with role petugas
            $user = \App\Models\User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'petugas',
            ]);

            // Create petugas record
            \App\Models\Petugas::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'nama' => $request->nama,
                'telp' => $request->telp,
            ]);

            DB::commit();

            return redirect()->route('admin.petugas.index')
                ->with('success', 'Petugas berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error creating petugas', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan petugas: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified petugas.
     * 
     * @param \App\Models\Petugas $petugas
     * @return \Illuminate\View\View
     * @phpstan-ignore-next-line
     */
    public function editPetugas(\App\Models\Petugas $petugas)
    {
        $petugas->load('user');
        return view('admin.petugas.edit', compact('petugas'));
    }

    /**
     * Update the specified petugas in storage.
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Petugas $petugas
     * @return \Illuminate\Http\RedirectResponse
     * @phpstan-ignore-next-line
     */
    public function updatePetugas(Request $request, \App\Models\Petugas $petugas)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $petugas->user_id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $petugas->user_id,
            'password' => 'nullable|string|min:8|confirmed',
            'nip' => 'required|string|max:50|unique:petugas,nip,' . $petugas->id_petugas . ',id_petugas',
            'nama' => 'required|string|max:255',
            'telp' => 'required|string|max:20',
        ]);

        try {
            DB::beginTransaction();

            // Update user account
            $userData = [
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = bcrypt($request->password);
            }

            $petugas->user->update($userData);

            // Update petugas record
            $petugas->update([
                'nip' => $request->nip,
                'nama' => $request->nama,
                'telp' => $request->telp,
            ]);

            DB::commit();

            return redirect()->route('admin.petugas.index')
                ->with('success', 'Data petugas berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error updating petugas', [
                'error' => $e->getMessage(),
                'petugas_id' => $petugas->id_petugas
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui petugas: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified petugas from storage.
     * 
     * @param \App\Models\Petugas $petugas
     * @return \Illuminate\Http\RedirectResponse
     * @phpstan-ignore-next-line
     */
    public function destroyPetugas(\App\Models\Petugas $petugas)
    {
        try {
            DB::beginTransaction();

            $user = $petugas->user;

            // Delete petugas record first
            $petugas->delete();

            // Then delete user account
            $user->delete();

            DB::commit();

            return redirect()->route('admin.petugas.index')
                ->with('success', 'Petugas berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error deleting petugas', [
                'error' => $e->getMessage(),
                'petugas_id' => $petugas->id_petugas
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus petugas: ' . $e->getMessage());
        }
    }
}
