<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Menampilkan halaman Profil + Dashboard Absensi
    public function index()
    {
        // Ambil username dari session, kalau belum ada pakai default
        $username = session('username', 'rizki');

        return view('profil.index', compact('username'));
    }

    // Update username & password
    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required|min:4'
        ]);

        // Simpan ke session
        session([
            'username' => $request->username,
            'password' => $request->password
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
