<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Lokasi;

class LokasiController extends Controller
{
    // Get all lokasi
    public function index()
    {
        $lokasi = Lokasi::all();
        return response()->json($lokasi);
    }

    // Store new lokasi
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_lokasi' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $lokasi = Lokasi::create([
            'nama_lokasi' => $request->nama_lokasi,
        ]);

        return response()->json(['message' => 'Lokasi berhasil ditambahkan', 'lokasi' => $lokasi], 201);
    }

    // Show lokasi by id
    public function show($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        return response()->json($lokasi);
    }
}
