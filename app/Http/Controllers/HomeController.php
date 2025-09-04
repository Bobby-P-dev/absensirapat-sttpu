<?php

namespace App\Http\Controllers;

use App\Models\Rapat;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $rapatHariIni = Rapat::where('status', 'aktif')
            ->withCount('absensi')
            ->whereDate('waktu_rapat', \today())
            ->latest('waktu_rapat')
            ->get();

        return view('home', compact('rapatHariIni'));
    }
}
