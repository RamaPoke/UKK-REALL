<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use App\Models\ListLokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    /**
     * Get list semua lokasi
     */
    public function index()
    {
        $lokasi = Lokasi::with('listLokasi')->get();

        return response()->json([
            'success' => true,
            'data' => $lokasi
        ], 200);
    }

    /**
     * Get detail lokasi
     */
    public function show($id)
    {
        $lokasi = Lokasi::with('listLokasi')->find($id);

        if (!$lokasi) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi tidak ditemukan'
            ], 404);
        }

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
     * Get all sub lokasi
     */
    public function allSubLokasi()
    {
        $subLokasi = ListLokasi::with('lokasi')->get();

        return response()->json([
            'success' => true,
            'data' => $subLokasi
        ], 200);
    }
}
