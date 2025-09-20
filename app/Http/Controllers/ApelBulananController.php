<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApelBulanan;
use Carbon\Carbon;

class ApelBulananController extends Controller
{
    public function index()
    {
        return view('absensi.apel_bulanan');
    }

    public function store(Request $request)
    {
        $now = Carbon::now();
        ApelBulanan::create([
            'nama'       => $request->nama,
            'keterangan' => $request->keterangan,
            'alasan'     => $request->alasan,
            'hari'       => $now->translatedFormat('l'),
            'tanggal'    => $now->toDateString(),
            'jam'        => $now->toTimeString(),
        ]);

        return redirect()->route('rekap.apel_bulanan')->with('success', 'Absensi berhasil disimpan');
    }

    public function rekap()
    {
        $data = ApelBulanan::latest()->get();
        return view('rekap.apel_bulanan', compact('data'));
    }
}
