<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAbsensiRequest;
use App\Models\Absensi;
use App\Models\Acara;
use App\Models\Rapat;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function create(Acara $rapat)
    {
        return view('absen.create-absen', \compact('rapat'));
    }

    public function store(StoreAbsensiRequest $request)
    {
        Absensi::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Absensi Anda telah berhasil direkam.'
        ]);
    }
}
