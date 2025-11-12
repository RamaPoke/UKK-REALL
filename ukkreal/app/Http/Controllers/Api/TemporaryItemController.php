<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TemporaryItem;
use App\Models\ListLokasi;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class TemporaryItemController extends Controller
{
    /**
     * Get list temporary items user
     */
    public function index(Request $request)
    {
        $items = TemporaryItem::where('user_id', $request->user()->id)
            ->with(['listLokasi.lokasi'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $items
        ], 200);
    }

    /**
     * Create temporary item baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_barang' => 'required|string|max:255',
            'id_list' => 'required|exists:list_lokasi,id_list',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = [
            'nama_barang_baru' => $request->nama_barang,
            'id_list' => $request->id_list,
            'user_id' => $request->user()->id,
            'id_item' => null, // Menunggu validasi admin (NULL = pending)
        ];

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('temporary_items', $filename, 'public');
            $data['foto'] = $filename;
        }

        $tempItem = TemporaryItem::create($data);

        // Notify all admins about new item
        $this->notifyAdmins($tempItem);

        return response()->json([
            'success' => true,
            'message' => 'Item baru berhasil diajukan untuk validasi',
            'data' => $tempItem->load(['listLokasi.lokasi'])
        ], 201);
    }

    /**
     * Notify admins about new temporary item
     */
    private function notifyAdmins($temporaryItem)
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,  // Fixed: was id_user, should be user_id
                'type' => 'validasi_barang',
                'title' => 'Item Baru Perlu Validasi',
                'message' => "Item baru '{$temporaryItem->nama_barang_baru}' perlu divalidasi",
                'is_read' => false,
                'related_id' => $temporaryItem->id_temporary,
            ]);
        }
    }

    /**
     * Get detail temporary item
     */
    public function show(Request $request, $id)
    {
        $item = TemporaryItem::where('user_id', $request->user()->id)
            ->with(['listLokasi.lokasi'])
            ->find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item
        ], 200);
    }

    /**
     * Update temporary item
     */
    public function update(Request $request, $id)
    {
        $item = TemporaryItem::where('user_id', $request->user()->id)->find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        // Hanya bisa update jika belum divalidasi (id_item masih NULL)
        if ($item->id_item !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak dapat diubah karena sudah divalidasi'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama_item' => 'sometimes|string|max:255',
            'id_list' => 'sometimes|exists:list_lokasi,id_list',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $item->update($request->only(['nama_item', 'id_list']));

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil diupdate',
            'data' => $item->load(['listLokasi.lokasi'])
        ], 200);
    }

    /**
     * Delete temporary item
     */
    public function destroy(Request $request, $id)
    {
        $item = TemporaryItem::where('user_id', $request->user()->id)->find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan'
            ], 404);
        }

        // Hanya bisa hapus jika belum divalidasi (id_item masih NULL)
        if ($item->id_item !== null) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak dapat dihapus karena sudah divalidasi'
            ], 403);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus'
        ], 200);
    }
}
