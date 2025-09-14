<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bidangs = Bidang::paginate(5); // Menampilkan 10 bidang per halaman
        return view('bidangs.index', compact('bidangs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('bidangs.create');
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
            'kode_bidang' => 'required|string|max:255|unique:bidang,kode_bidang',
            'nama_bidang' => 'required|string|max:255',
        ]);

        Bidang::create($request->all());

        return redirect()->route('bidangs.index')
                         ->with('success', 'Bidang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bidang  $bidang
     * @return \Illuminate\Http\Response
     */
    public function show(Bidang $bidang)
    {
        return view('bidangs.show', compact('bidang'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bidang  $bidang
     * @return \Illuminate\Http\Response
     */
    public function edit(Bidang $bidang)
    {
        return view('bidangs.edit', compact('bidang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Bidang  $bidang
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Bidang $bidang)
    {
        $request->validate([
            'kode_bidang' => 'required|string|max:255|unique:bidang,kode_bidang,' . $bidang->id,
            'nama_bidang' => 'required|string|max:255',
        ]);

        $bidang->update($request->all());

        return redirect()->route('bidangs.index')
                         ->with('success', 'Bidang berhasil diperbarui!');
    }

     public function delete(bidang $bidang)
    {
        return view('bidangs.delete', compact('bidang'));
        
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bidang  $bidang
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bidang $bidang)
    {
        $bidang->delete();

        return redirect()->route('bidangs.index')
                         ->with('success', 'Bidang berhasil dihapus!');
    }
}
