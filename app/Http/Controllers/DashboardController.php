<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function welcome()
    {
        return view('menu'); // Halaman sambutan setelah login
    }

    public function menuAbsensi()
    {
        return view('dashboard'); // Halaman 3 kartu absensi
    }
}
