<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Item;

class ItemController extends Controller
{
    // Get all items
    public function index()
    {
        $items = Item::all();
        return response()->json($items);
    }

    // Store new item
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_item' => 'required',
            'deskripsi' => 'nullable',
            'lokasi' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $item = Item::create([
            'nama_item' => $request->nama_item,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
        ]);

        return response()->json(['message' => 'Item berhasil ditambahkan', 'item' => $item], 201);
    }

    // Show item by id
    public function show($id)
    {
        $item = Item::findOrFail($id);
        return response()->json($item);
    }
}
