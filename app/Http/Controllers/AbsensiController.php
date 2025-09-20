<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    // Menampilkan form absensi
    public function form($jenis)
    {
        return view('absensi.create', compact('jenis'));
    }

    public function menu()
{
    // Jika kamu ingin menampilkan halaman menu absensi
    return view('menu'); // nanti buat file resources/views/absensi/menu.blade.php
}


    // Menyimpan data absensi
    public function submitAbsensi(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'alasan' => 'nullable|string|max:500',
            'jenis' => 'required|string',
        ]);

        Absensi::create([
            'nama' => $request->nama,
            'keterangan' => $request->keterangan,
            'alasan' => $request->alasan,
            'jenis' => $request->jenis,
            'tanggal' => now()->format('Y-m-d'),
        ]);

        return redirect()->back()->with('success', 'Absensi berhasil ditambahkan!');
    }
}
