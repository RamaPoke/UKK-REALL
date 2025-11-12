<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Lokasi;
use App\Models\ListLokasi;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Get list semua item
     */
    public function index(Request $request)
    {
        $query = Item::with(['listLokasi.lokasi']);

        // Filter by lokasi
        if ($request->has('id_lokasi')) {
            $query->whereHas('listLokasi', function ($q) use ($request) {
                $q->where('id_lokasi', $request->id_lokasi);
            });
        }

        // Filter by sub lokasi
        if ($request->has('id_list')) {
            $query->where('id_list', $request->id_list);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('nama_item', 'like', '%' . $request->search . '%');
        }

        $items = $query->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $items
        ], 200);
    }

    /**
     * Get detail item
     */
    public function show($id)
    {
        $item = Item::with(['listLokasi.lokasi'])->find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item
        ], 200);
    }

    /**
     * Get list lokasi
     */
    public function lokasi()
    {
        $lokasi = Lokasi::with('listLokasi')->get();

        return response()->json([
            'success' => true,
            'data' => $lokasi
        ], 200);
    }

    /**
     * Get list sub lokasi by lokasi
     */
    public function subLokasi($id_lokasi)
    {
        $subLokasi = ListLokasi::where('id_lokasi', $id_lokasi)->get();

        return response()->json([
            'success' => true,
            'data' => $subLokasi
        ], 200);
    }

    /**
     * Get items by sub lokasi
     */
    public function itemsBySubLokasi($id_sub_lokasi)
    {
        $items = Item::where('id_list', $id_sub_lokasi)
            ->with(['listLokasi.lokasi'])
            ->orderBy('nama_item')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $items
        ], 200);
    }
}
