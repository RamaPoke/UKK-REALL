<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\ListLokasi;
use App\Models\Item;
use App\Models\TemporaryItem;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SarprasController extends Controller
{
    /**
     * Display the main sarpras management dashboard
     */
    public function index()
    {
        $data = [
            'totalLokasi' => Lokasi::count(),
            'totalSubLokasi' => ListLokasi::count(),
            'totalItems' => Item::count(),
            'pendingItems' => TemporaryItem::where('status', 'pending')->count()
        ];

        return view('admin.sarpras.index', $data);
    }

    // ========== LOKASI MANAGEMENT ==========

    /**
     * Display all locations
     */
    public function lokasiIndex()
    {
        // Eager load listLokasi dengan items untuk menampilkan hierarki lengkap
        $lokasi = Lokasi::with(['listLokasi.items', 'items'])
            ->withCount(['listLokasi', 'items'])
            ->orderBy('nama_lokasi')
            ->get(); // Gunakan get() karena tampilan baru tidak pakai pagination

        return view('admin.sarpras.lokasi.index', compact('lokasi'));
    }

    /**
     * Show form to create new location
     */
    public function lokasiCreate()
    {
        return view('admin.sarpras.lokasi.create');
    }

    /**
     * Store new location with sub-locations
     */
    public function lokasiStore(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'sub_lokasi' => 'nullable|array',
            'sub_lokasi.*.nama_ruang' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            // Simpan lokasi utama
            $lokasi = Lokasi::create([
                'nama_lokasi' => $request->nama_lokasi,
            ]);

            // Simpan sub lokasi jika ada
            if ($request->has('sub_lokasi') && is_array($request->sub_lokasi)) {
                foreach ($request->sub_lokasi as $subLok) {
                    // HANYA simpan jika nama_ruang tidak kosong
                    if (isset($subLok['nama_ruang']) && !empty(trim($subLok['nama_ruang']))) {
                        ListLokasi::create([
                            'id_lokasi' => $lokasi->id_lokasi,
                            'nama_lokasi' => trim($subLok['nama_ruang']), // FIX: Ganti dari nama_ruang ke nama_lokasi
                        ]);
                    }
                }
            }

            DB::commit();

            $message = 'Lokasi berhasil ditambahkan';
            if ($request->has('sub_lokasi')) {
                $subCount = count(array_filter($request->sub_lokasi, function ($s) {
                    return isset($s['nama_ruang']) && !empty(trim($s['nama_ruang']));
                }));
                if ($subCount > 0) {
                    $message .= ' dengan ' . $subCount . ' sub lokasi';
                }
            }

            return redirect()->route('admin.sarpras.lokasi.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan lokasi: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit location
     */
    public function lokasiEdit(Lokasi $lokasi)
    {
        return view('admin.sarpras.lokasi.edit', compact('lokasi'));
    }

    /**
     * Update location
     */
    public function lokasiUpdate(Request $request, Lokasi $lokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255'
        ]);

        $data = $request->only(['nama_lokasi']);
        $lokasi->update($data);

        return redirect()->route('admin.sarpras.lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui');
    }

    /**
     * Delete location
     */
    public function lokasiDestroy(Lokasi $lokasi)
    {
        $lokasi->delete();
        return redirect()->route('admin.sarpras.lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus');
    }

    // ========== SUB-LOKASI MANAGEMENT ==========

    /**
     * Display all sub-locations
     */
    public function subLokasiIndex()
    {
        $subLokasi = ListLokasi::with(['lokasi'])->withCount('items')->paginate(10);
        return view('admin.sarpras.sub-lokasi.index', compact('subLokasi'));
    }

    /**
     * Show form to create new sub-location
     */
    public function subLokasiCreate()
    {
        $lokasi = Lokasi::all();
        return view('admin.sarpras.sub-lokasi.create', compact('lokasi'));
    }

    /**
     * Store new sub-location
     */
    public function subLokasiStore(Request $request)
    {
        // Debug: log data yang diterima
        Log::info('===== DEBUG SUB LOKASI STORE =====');
        Log::info('Request All:', ['data' => $request->all()]);
        Log::info('Request Only:', ['data' => $request->only(['nama_lokasi', 'id_lokasi'])]);
        Log::info('Has nama_lokasi:', ['has' => $request->has('nama_lokasi') ? 'YES' : 'NO']);
        Log::info('Nama Lokasi Value:', ['value' => $request->input('nama_lokasi', 'NULL')]);
        Log::info('===================================');

        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:lokasi,id_lokasi'
        ]);

        $data = $request->only(['nama_lokasi', 'id_lokasi']);

        Log::info('Data sub-lokasi yang akan disimpan:', ['data' => $data]);

        try {
            $subLokasi = ListLokasi::create($data);
            Log::info('Sub-lokasi berhasil dibuat', ['id_list' => $subLokasi->id_list]);
        } catch (\Exception $e) {
            Log::error('Error creating sub-lokasi: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Gagal menambahkan sub-lokasi: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.sarpras.lokasi.index')
            ->with('success', 'Sub-lokasi berhasil ditambahkan');
    }
    /**
     * Show form to edit sub-location
     */
    public function subLokasiEdit(ListLokasi $subLokasi)
    {
        $lokasi = Lokasi::all();
        return view('admin.sarpras.sub-lokasi.edit', compact('subLokasi', 'lokasi'));
    }

    /**
     * Update sub-location
     */
    public function subLokasiUpdate(Request $request, ListLokasi $subLokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:lokasi,id_lokasi'
        ]);

        $data = $request->only(['nama_lokasi', 'id_lokasi']);
        $subLokasi->update($data);

        return redirect()->route('admin.sarpras.lokasi.index')
            ->with('success', 'Sub-lokasi berhasil diperbarui');
    }

    /**
     * Delete sub-location
     */
    public function subLokasiDestroy(ListLokasi $subLokasi)
    {
        $subLokasi->delete();
        return redirect()->route('admin.sarpras.lokasi.index')
            ->with('success', 'Sub-lokasi berhasil dihapus');
    }

    // ========== TEMPORARY ITEMS MANAGEMENT ==========

    /**
     * Display all temporary items for review
     */
    public function temporaryItemIndex()
    {
        $temporaryItems = TemporaryItem::with(['user', 'item'])
            ->where('status', 'pending')
            ->paginate(10);
        return view('admin.sarpras.temporary-item.index', compact('temporaryItems'));
    }

    /**
     * Approve temporary item and move to items table
     */
    public function temporaryItemApprove(TemporaryItem $temporaryItem)
    {
        try {
            // Create new item from temporary item
            $newItem = Item::create([
                'nama_item' => $temporaryItem->nama_barang_baru,
                'deskripsi' => $temporaryItem->deskripsi,
                'foto' => $temporaryItem->foto,
                'id_list' => $temporaryItem->id_list // Use as list location reference
            ]);

            // Update status of temporary item
            $temporaryItem->update(['status' => 'approved']);

            // Find and update related pengaduan
            $pengaduan = Pengaduan::where('deskripsi', 'LIKE', "%ID Temporary: {$temporaryItem->id_temporary}%")
                ->where('id_item', 0)
                ->first();

            if ($pengaduan) {
                $pengaduan->update([
                    'id_item' => $newItem->id_item,
                    'deskripsi' => str_replace(
                        "[CATATAN SISTEM: Barang baru menunggu validasi admin. ID Temporary: {$temporaryItem->id_temporary}]",
                        "[SISTEM: Barang telah divalidasi dan ditambahkan ke database.]",
                        $pengaduan->deskripsi
                    )
                ]);

                Log::info('Pengaduan updated after item approval:', [
                    'pengaduan_id' => $pengaduan->id_pengaduan,
                    'new_item_id' => $newItem->id_item,
                    'temporary_id' => $temporaryItem->id_temporary
                ]);
            }

            return redirect()->route('admin.sarpras.temporary-item.index')
                ->with('success', 'Item berhasil disetujui dan ditambahkan ke database. Pengaduan terkait telah diupdate.');
        } catch (\Exception $e) {
            Log::error('Error approving temporary item:', [
                'error' => $e->getMessage(),
                'temporary_id' => $temporaryItem->id_temporary
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyetujui item: ' . $e->getMessage()]);
        }
    }

    /**
     * Reject temporary item
     */
    public function temporaryItemReject(TemporaryItem $temporaryItem)
    {
        try {
            // Delete photo if exists
            if ($temporaryItem->foto) {
                Storage::disk('public')->delete($temporaryItem->foto);
            }

            $temporaryItem->update(['status' => 'rejected']);

            // Find and update related pengaduan
            $pengaduan = Pengaduan::where('deskripsi', 'LIKE', "%ID Temporary: {$temporaryItem->id_temporary}%")
                ->where('id_item', 0)
                ->first();

            if ($pengaduan) {
                $pengaduan->update([
                    'status' => 'Ditolak',
                    'deskripsi' => str_replace(
                        "[CATATAN SISTEM: Barang baru menunggu validasi admin. ID Temporary: {$temporaryItem->id_temporary}]",
                        "[SISTEM: Pengajuan barang baru ditolak oleh admin.]",
                        $pengaduan->deskripsi
                    )
                ]);

                Log::info('Pengaduan updated after item rejection:', [
                    'pengaduan_id' => $pengaduan->id_pengaduan,
                    'temporary_id' => $temporaryItem->id_temporary
                ]);
            }

            return redirect()->route('admin.sarpras.temporary-item.index')
                ->with('success', 'Item ditolak. Pengaduan terkait telah diupdate.');
        } catch (\Exception $e) {
            Log::error('Error rejecting temporary item:', [
                'error' => $e->getMessage(),
                'temporary_id' => $temporaryItem->id_temporary
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menolak item: ' . $e->getMessage()]);
        }
    }

    // ========== AJAX METHODS ==========

    /**
     * Get sub-locations by location ID (for AJAX)
     */
    public function getSubLokasiByLokasi($lokasiId)
    {
        $subLokasi = ListLokasi::where('id_lokasi', $lokasiId)->get();
        return response()->json($subLokasi);
    }
}
