<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Validator;

class PengaduanController extends Controller
{
    // List pengaduan milik user
    public function index(Request $request)
    {
        $pengaduan = Pengaduan::where('user_id', $request->user()->id)->get();
        return response()->json($pengaduan);
    }

    // Detail pengaduan
    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return response()->json($pengaduan);
    }

    // Kirim pengaduan
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pengaduan' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'foto' => 'nullable|image'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto_pengaduan', 'public');
        }

        $pengaduan = Pengaduan::create([
            'nama_pengaduan' => $request->nama_pengaduan,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'foto' => $foto,
            'status' => 'dikirim',
            'user_id' => $request->user()->id,
            'petugas_id' => $request->petugas_id,
            'item_id' => $request->item_id,
            "tanggal_pengaduan" => now(),   
        ]);

        return response()->json(['message' => 'Pengaduan berhasil dikirim', 'data' => $pengaduan], 201);
    }
}
 