<?php

namespace App\Http\Controllers;

use App\Models\Tahun;
use App\Models\Metadata;
use App\Models\Pengumpulan;
use Illuminate\Http\Request;

class PengumpulanController extends Controller
{
    
    
    public function index ()
    {
        // Ambil semua data 'pengumpulan' dengan relasi 'metadata' dan 'tahun'.
        // Data kemudian dikelompokkan berdasarkan 'metadata_id' untuk memudahkan perulangan di view.
        $pengumpulan = Pengumpulan::with(['metadata', 'tahun'])->get()->groupBy('metadata_id');

        // Ambil semua data 'metadata' dan 'tahun' untuk header dan baris tabel.
        $metadata = Metadata::all();
        $tahun = Tahun::all();

        return view('pengumpulan.index', compact('pengumpulan', 'metadata', 'tahun'));
    }

     public function store(Request $request)
    {
    $validated = $request->validate([
        'metadata_id' => 'required|exists:metadata,id',
        'tahun_id' => 'required|exists:tahun,id',
        'data_kumpul' => 'required'
    ]);

    // updateOrCreate supaya kalau sudah ada data -> update, kalau belum -> insert
    $pengumpulan = Pengumpulan::updateOrCreate(
        [
            'metadata_id' => $validated['metadata_id'],
            'tahun_id' => $validated['tahun_id'],
        ],
        [
            'data_kumpul' => $validated['data_kumpul'],
        ]
    );

    return response()->json([
        'success' => true,
        'message' => 'Data berhasil disimpan',
        'data' => $pengumpulan
    ]);
    }
    
    public function update(Request $request, $id)
    {
    $validated = $request->validate([
        'data_kumpul' => 'nullable'
    ]);

    $pengumpulan = Pengumpulan::findOrFail($id);
    $pengumpulan->update([
        'data_kumpul' => $validated['data_kumpul']
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Data berhasil diupdate',
        'data' => $pengumpulan
    ]);
    }

}