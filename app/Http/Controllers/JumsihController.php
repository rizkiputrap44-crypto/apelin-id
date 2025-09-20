<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jumsih;
use Carbon\Carbon;

class JumsihController extends Controller
{
    public function index()
    {
        return view('absensi.jumsih');
    }

    public function store(Request $request)
    {
        $now = Carbon::now();
        Jumsih::create([
            'nama'       => $request->nama,
            'keterangan' => $request->keterangan,
            'alasan'     => $request->alasan,
            'hari'       => $now->translatedFormat('l'),
            'tanggal'    => $now->toDateString(),
            'jam'        => $now->toTimeString(),
        ]);

        return redirect()->route('rekap.jumsih')->with('success', 'Absensi berhasil disimpan');
    }

    public function rekap()
    {
        $data = Jumsih::latest()->get();
        return view('rekap.jumsih', compact('data'));
    }
}



