<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Item;
use App\Models\TemporaryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    /**
     * Get list pengaduan user
     */
    public function index(Request $request)
    {
        $pengaduan = Pengaduan::where('id_user', $request->user()->id)
            ->with(['item.listLokasi.lokasi', 'petugas', 'temporaryItem'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $pengaduan
        ], 200);
    }

    /**
     * Get detail pengaduan
     */
    public function show(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('id_user', $request->user()->id)
            ->with(['item.listLokasi.lokasi', 'petugas', 'temporaryItem', 'user'])
            ->find($id);

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pengaduan
        ], 200);
    }

    /**
     * Create pengaduan baru
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pengaduan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'id_item' => 'nullable|exists:items,id_item',  // Fixed: 'item' -> 'items'
            'id_temporary' => 'nullable|exists:temporary_item,id_temporary',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get lokasi information from item or temporary_item
        $idSubLokasi = null;

        if ($request->id_item) {
            $item = \App\Models\Item::find($request->id_item);
            if ($item && $item->listLokasi) {
                $subLokasi = $item->listLokasi;
                $idSubLokasi = $subLokasi->id_list;
            }
        } elseif ($request->id_temporary) {
            $tempItem = \App\Models\TemporaryItem::find($request->id_temporary);
            if ($tempItem && $tempItem->listLokasi) {
                $subLokasi = $tempItem->listLokasi;
                $idSubLokasi = $subLokasi->id_list;
            }
        }

        $data = [
            'nama_pengaduan' => $request->nama_pengaduan,
            'deskripsi' => $request->deskripsi,
            'id_user' => $request->user()->id,
            'id_item' => $request->id_item,
            'id_temporary' => $request->id_temporary,
            'id_sub_lokasi' => $idSubLokasi,
            'status' => 'Diajukan',
            'tgl_pengaduan' => now(),
        ];

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $originalName = $file->getClientOriginalName();

            // Sanitize filename: remove spaces and special characters
            $sanitizedName = preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $originalName);
            $sanitizedName = preg_replace('/_+/', '_', $sanitizedName); // Remove multiple underscores

            $filename = time() . '_' . $sanitizedName;
            $path = $file->storeAs('pengaduan', $filename, 'public');
            $data['foto'] = $path; // Store full path: pengaduan/filename.png
        }

        $pengaduan = Pengaduan::create($data);

        // 🔔 Kirim notifikasi ke semua petugas
        \App\Services\NotificationService::notifyPetugasNewPengaduan(
            $data['nama_pengaduan'],
            $request->user()->name,
            $pengaduan->id_pengaduan
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dibuat',
            'data' => $pengaduan->load(['item', 'temporaryItem'])
        ], 201);
    }

    /**
     * Update pengaduan
     */
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('id_user', $request->user()->id)->find($id);

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan'
            ], 404);
        }

        // Hanya bisa update jika status masih Diajukan
        if ($pengaduan->status !== 'Diajukan') {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak dapat diubah karena sudah diproses'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nama_pengaduan' => 'sometimes|string|max:255',
            'deskripsi' => 'sometimes|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->only(['nama_pengaduan', 'deskripsi']);

        // Upload foto baru jika ada
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($pengaduan->foto) {
                Storage::disk('public')->delete($pengaduan->foto);
            }

            $file = $request->file('foto');
            $originalName = $file->getClientOriginalName();

            // Sanitize filename: remove spaces and special characters
            $sanitizedName = preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $originalName);
            $sanitizedName = preg_replace('/_+/', '_', $sanitizedName); // Remove multiple underscores

            $filename = time() . '_' . $sanitizedName;
            $path = $file->storeAs('pengaduan', $filename, 'public');
            $data['foto'] = $path; // Store full path: pengaduan/filename.png
        }

        $pengaduan->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil diupdate',
            'data' => $pengaduan
        ], 200);
    }

    /**
     * Delete pengaduan
     */
    public function destroy(Request $request, $id)
    {
        $pengaduan = Pengaduan::where('id_user', $request->user()->id)->find($id);

        if (!$pengaduan) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak ditemukan'
            ], 404);
        }

        // Hanya bisa hapus jika status masih Diajukan atau Ditolak
        if (!in_array($pengaduan->status, ['Diajukan', 'Ditolak'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaduan tidak dapat dihapus karena sudah diproses'
            ], 403);
        }

        // Hapus foto jika ada
        if ($pengaduan->foto) {
            Storage::disk('public')->delete('pengaduan/' . $pengaduan->foto);
        }

        $pengaduan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dihapus'
        ], 200);
    }

    /**
     * Get statistik pengaduan user
     */
    public function statistics(Request $request)
    {
        $userId = $request->user()->id;

        $stats = [
            'total' => Pengaduan::where('id_user', $userId)->count(),
            'diajukan' => Pengaduan::where('id_user', $userId)->where('status', 'Diajukan')->count(),
            'diproses' => Pengaduan::where('id_user', $userId)->where('status', 'Diproses')->count(),
            'selesai' => Pengaduan::where('id_user', $userId)->where('status', 'Selesai')->count(),
            'ditolak' => Pengaduan::where('id_user', $userId)->where('status', 'Ditolak')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ], 200);
    }
}
