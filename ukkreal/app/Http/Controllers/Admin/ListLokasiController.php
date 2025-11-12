<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\ListLokasi;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ListLokasiController extends Controller
{
    /**
     * Tampilkan semua list lokasi
     */
    public function index()
    {
        $listLokasis = ListLokasi::with(['lokasi', 'items'])->orderBy('nama_lokasi')->get();
        return view('admin.list-lokasi.index', compact('listLokasis'));
    }

    /**
     * Form create list lokasi baru
     */
    public function create()
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        return view('admin.list-lokasi.create', compact('lokasis'));
    }

    /**
     * Simpan list lokasi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:lokasi,id_lokasi'
        ]);

        try {
            $listLokasi = ListLokasi::create([
                'nama_lokasi' => $request->nama_lokasi,
                'id_lokasi' => $request->id_lokasi
            ]);

            $lokasi = Lokasi::find($request->id_lokasi);

            Log::info('New list lokasi created:', [
                'list_lokasi_id' => $listLokasi->id_list,
                'nama_lokasi' => $listLokasi->nama_lokasi,
                'parent_lokasi' => $lokasi->nama_lokasi,
                'created_by' => Auth::id()
            ]);

            return redirect()
                ->route('admin.list-lokasi.index')
                ->with('success', "Sub-lokasi '{$listLokasi->nama_lokasi}' berhasil ditambahkan ke '{$lokasi->nama_lokasi}'");
        } catch (\Exception $e) {
            Log::error('Error creating list lokasi:', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan sub-lokasi: ' . $e->getMessage());
        }
    }

    /**
     * Form edit list lokasi
     */
    public function edit(ListLokasi $listLokasi)
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        return view('admin.list-lokasi.edit', compact('listLokasi', 'lokasis'));
    }

    /**
     * Update list lokasi
     */
    public function update(Request $request, ListLokasi $listLokasi)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:lokasi,id_lokasi'
        ]);

        try {
            $oldName = $listLokasi->nama_lokasi;
            $oldLokasi = $listLokasi->lokasi->nama_lokasi;

            $listLokasi->update([
                'nama_lokasi' => $request->nama_lokasi,
                'id_lokasi' => $request->id_lokasi
            ]);

            $newLokasi = Lokasi::find($request->id_lokasi);

            Log::info('List lokasi updated:', [
                'list_lokasi_id' => $listLokasi->id_list,
                'old_name' => $oldName,
                'new_name' => $listLokasi->nama_lokasi,
                'old_parent' => $oldLokasi,
                'new_parent' => $newLokasi->nama_lokasi,
                'updated_by' => Auth::id()
            ]);

            return redirect()
                ->route('admin.list-lokasi.index')
                ->with('success', "Sub-lokasi berhasil diubah dari '{$oldName}' menjadi '{$listLokasi->nama_lokasi}'");
        } catch (\Exception $e) {
            Log::error('Error updating list lokasi:', [
                'list_lokasi_id' => $listLokasi->id_list,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengupdate sub-lokasi: ' . $e->getMessage());
        }
    }

    /**
     * Hapus list lokasi (hanya jika tidak ada items yang terkait)
     */
    public function destroy(ListLokasi $listLokasi)
    {
        try {
            // Check apakah ada items yang terkait
            $itemsCount = $listLokasi->items()->count();

            if ($itemsCount > 0) {
                return redirect()
                    ->back()
                    ->with('error', "Tidak dapat menghapus sub-lokasi '{$listLokasi->nama_lokasi}' karena masih memiliki {$itemsCount} item. Pindahkan items terlebih dahulu.");
            }

            $namaLokasi = $listLokasi->nama_lokasi;
            $parentLokasi = $listLokasi->lokasi->nama_lokasi;
            $listLokasi->delete();

            Log::info('List lokasi deleted:', [
                'list_lokasi_id' => $listLokasi->id_list,
                'nama_lokasi' => $namaLokasi,
                'parent_lokasi' => $parentLokasi,
                'deleted_by' => Auth::id()
            ]);

            return redirect()
                ->route('admin.list-lokasi.index')
                ->with('success', "Sub-lokasi '{$namaLokasi}' berhasil dihapus");
        } catch (\Exception $e) {
            Log::error('Error deleting list lokasi:', [
                'list_lokasi_id' => $listLokasi->id_list,
                'error' => $e->getMessage()
            ]);

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus sub-lokasi: ' . $e->getMessage());
        }
    }

    /**
     * API endpoint untuk get list lokasi berdasarkan lokasi
     * Untuk dropdown dependencies
     */
    public function getByLokasi(Lokasi $lokasi)
    {
        $listLokasis = $lokasi->listLokasis()->orderBy('nama_lokasi')->get();

        return response()->json([
            'success' => true,
            'data' => $listLokasis->map(function ($list) {
                return [
                    'id_list' => $list->id_list,
                    'nama_lokasi' => $list->nama_lokasi
                ];
            })
        ]);
    }
}
