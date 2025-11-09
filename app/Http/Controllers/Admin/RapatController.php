<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapRapatExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRapatRequest;
use App\Http\Requests\UpdateRapatRequest;
use App\Models\Absensi;
use App\Models\Acara;
use App\Models\Rapat;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Str;

class RapatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rapat = Acara::latest()->paginate(6);
        return view('admin.rapat.index', compact('rapat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.rapat.rapat-create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRapatRequest $request)
    {
        Acara::create($request->validated());
        return redirect()->route('admin.rapat.index')->with('success', 'Rapat berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Acara $rapat)
    {
        return view('admin.rapat.rapat-edit', compact('rapat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRapatRequest $request, Acara $rapat)
    {
        $rapat->update($request->validated());
        return redirect()->route('admin.rapat.index')->with('success', 'Rapat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Acara $rapat)
    {
        $rapat->delete();
        return redirect()->route('admin.rapat.index')->with('success', 'Rapat berhasil dihapus.');
    }

    public function toggleStatus(Acara $rapat)
    {
        $rapat->status = ($rapat->status === 'aktif') ? 'nonaktif' : 'aktif';
        $rapat->save();

        // Kirim balik status baru sebagai respons JSON
        return response()->json(['status' => $rapat->status]);
    }

    public function export(Acara $rapat)
    {
        $fileName = 'absensi-' . Str::slug($rapat->nama_acara) . '-' . $rapat->waktu_acara->format('d-m-Y') . '.xlsx';

        return Excel::download(new RekapRapatExport($rapat), $fileName);
    }

    public function searchRapat(Request $request)
    {
        $query = $request->input('query');

        $rapat = Acara::where('nama_rapat', 'like', '%' . $query . '%')
            ->orWhere('deskripsi', 'like', '%' . $query . '%')
            ->orWhere('waktu_rapat', 'like', '%' . $query . '%')
            ->latest()
            ->paginate(6);
        $rapat->appends(['query' => $query]);
        return view('admin.rapat.index', compact('rapat', 'query'));
    }
}
