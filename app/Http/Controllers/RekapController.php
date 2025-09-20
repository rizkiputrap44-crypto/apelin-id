<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class RekapController extends Controller
{
    public function index($jenis)
    {
        // Ambil semua data absensi berdasarkan jenis (apel mingguan, apel bulanan, jumsih, dll)
        $rekap = Absensi::where('jenis', $jenis)->get();

        // Hitung jumlah per keterangan
        $keteranganCounts = $rekap->groupBy('keterangan')->map->count();

        // Data untuk Chart.js
        $chartData = [
            'labels' => ['Hadir', 'Izin', 'Sakit'],
            'counts' => [
                $keteranganCounts['Hadir'] ?? 0,
                $keteranganCounts['Izin'] ?? 0,
                $keteranganCounts['Sakit'] ?? 0,
            ]
        ];

        return view('rekap.index', compact('rekap', 'chartData', 'jenis'));
    }
}
