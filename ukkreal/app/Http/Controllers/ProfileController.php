<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the user's profile.
     */
    public function edit()
    {
        $user = Auth::user();

        // Tentukan layout berdasarkan role
        $layout = match ($user->role) {
            'admin' => 'admin',
            'petugas' => 'petugas',
            'pengguna' => 'app',
            default => 'app'
        };

        return view('profile.edit', compact('user', 'layout'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update name, username, email
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Redirect ke dashboard sesuai role setelah update
        $dashboardRoute = match ($user->role) {
            'admin' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'pengguna' => 'pengguna.dashboard',
            default => 'pengguna.dashboard'
        };

        return redirect()->route($dashboardRoute)->with('success', 'Profile berhasil diperbarui!');
    }
}
