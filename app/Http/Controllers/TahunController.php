<?php

namespace App\Http\Controllers;

use App\Models\Tahun;
use Illuminate\Http\Request;

class TahunController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tahuns = Tahun::paginate(5); // Mengambil 10 data tahun per halaman
        return view('tahuns.index', compact('tahuns'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tahuns.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tahun' => 'required|string|max:255|unique:tahun,nama_tahun', // Sesuaikan nama kolom di database
            // Tambahkan validasi lain sesuai kebutuhan model Tahun Anda
        ]);

        Tahun::create($request->all());

        return redirect()->route('tahuns.index')
                         ->with('success', 'Tahun berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tahun  $tahun
     * @return \Illuminate\Http\Response
     */
    public function show(Tahun $tahun)
    {
        return view('tahuns.show', compact('tahun'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tahun  $tahun
     * @return \Illuminate\Http\Response
     */
    public function edit(Tahun $tahun)
    {
        return view('tahuns.edit', compact('tahun'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tahun  $tahun
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tahun $tahun)
    {
        $request->validate([
            'nama_tahun' => 'required|string|max:255|unique:tahuns,nama_tahun,' . $tahun->id, // Sesuaikan nama kolom
            // Tambahkan validasi lain sesuai kebutuhan model Tahun Anda
        ]);

        $tahun->update($request->all());

        return redirect()->route('tahuns.index')
                         ->with('success', 'Tahun berhasil diperbarui!');
    }

     public function delete(Tahun $tahun)
    {
        return view('tahuns.delete', compact('tahun'));
        
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tahun  $tahun
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tahun $tahun)
    {
        $tahun->delete();

        return redirect()->route('tahuns.index')
                         ->with('success', 'Tahun berhasil dihapus!');
    }
}
