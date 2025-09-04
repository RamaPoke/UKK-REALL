<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Petugas;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users',
            'nama_pengguna' => 'required',
            'password' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'username' => $request->username,
            'nama_pengguna' => $request->nama_pengguna,
            'password' => Hash::make($request->password),
            'role' => 'pengguna'
        ]);

        return response()->json(['message' => 'Registrasi berhasil', 'user' => $user], 201);
    }

    // Login
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Username atau password salah'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user
        ]);
    }

    // Get user data
    public function user(Request $request)
    {
        return $request->user();
    }

    // Get all petugas
    public function petugas()
    {
        $petugas = User::where('role', 'petugas')->get();
        return response()->json($petugas);
    }

    // Store Petugas
    public function storePetugas(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'gender' => 'required|in:L,P',
            'telp' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $petugas = Petugas::create([
            'nama' => $request->nama,
            'gender' => $request->gender,
            'telp' => $request->telp,
        ]);

        return response()->json(['message' => 'Petugas berhasil ditambahkan', 'petugas' => $petugas], 201);
    }
}
