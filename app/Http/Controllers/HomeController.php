<?php

namespace App\Http\Controllers;

use App\Models\Acara;

class HomeController extends Controller
{
    public function index()
    {
        // PERUBAHAN DI SINI
        $acaraHariIni = Acara::where('status', 'aktif') // <-- Diubah
            ->withCount('absensi')
            ->whereDate('waktu_acara', \today())
            ->latest('waktu_acara')
            ->get();

        // DAN PERUBAHAN DI SINI
        return view('home', compact('acaraHariIni')); // <-- Diubah
    }
}
