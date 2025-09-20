<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApelMingguan;
use Carbon\Carbon;

class ApelMingguanController extends Controller
{
    public function index()
    {
        return view('absensi.apel_mingguan');
    }

    public function store(Request $request)
    {
        $now = Carbon::now();
        ApelMingguan::create([
            'nama'       => $request->nama,
            'keterangan' => $request->keterangan,
            'alasan'     => $request->alasan,
            'hari'       => $now->translatedFormat('l'),
            'tanggal'    => $now->toDateString(),
            'jam'        => $now->toTimeString(),
        ]);

        return redirect()->route('rekap.apel_mingguan')->with('success', 'Absensi berhasil disimpan');
    }

    public function rekap()
    {
        $data = ApelMingguan::latest()->get();
        return view('rekap.apel_mingguan', compact('data'));
    }
}
