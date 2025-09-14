<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Metadata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class MetadataController extends Controller
{
    /**
     * Tampilkan daftar semua metadata.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $metadata = Metadata::with('user')->orderBy('kode')->paginate(5);
        return view('metadata.index', compact('metadata'));
    }

    /**
     * Tampilkan form untuk membuat metadata baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $users = User::all();
        return view('metadata.create', compact('users'));
    }

    /**
     * Simpan metadata baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:255|unique:metadata,kode',
            'name' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->route('metadata.create')
                             ->withErrors($validator)
                             ->withInput();
        }

        // Buat dan simpan metadata baru
        Metadata::create($request->all());

        return Redirect::route('metadata.index')
                       ->with('success', 'Metadata berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail metadata tertentu.
     *
     * @param  \App\Models\Metadata  $metadata
     * @return \Illuminate\View\View
     */
    public function show(Metadata $metadata)
    {
        return view('metadata.show', compact('metadata'));
    }

    /**
     * Tampilkan form untuk mengedit metadata yang sudah ada.
     *
     * @param  \App\Models\Metadata  $metadata
     * @return \Illuminate\View\View
     */
    public function edit(Metadata $metadata)
    {
        $users = User::all();
        return view('metadata.edit', compact('metadata', 'users'));
    }

    /**
     * Perbarui metadata yang ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Metadata  $metadata
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Metadata $metadata)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'kode' => 'required|string|max:255|unique:metadata,kode,' . $metadata->id,
            'name' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->route('metadata.edit', $metadata)
                             ->withErrors($validator)
                             ->withInput();
        }

        // Perbarui data metadata
        $metadata->update($request->all());

        return Redirect::route('metadata.index')
                       ->with('success', 'Metadata berhasil diperbarui!');
    }

    public function delete(Metadata $metadata)
    {
        return view('metadata.delete', compact('metadata'));
        
    }
    /**
     * Hapus metadata dari database.
     *
     * @param  \App\Models\Metadata  $metadata
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Metadata $metadata)
    {
        $metadata->delete();

        return Redirect::route('metadata.index')
                       ->with('success', 'Metadata berhasil dihapus!');
    }
}
