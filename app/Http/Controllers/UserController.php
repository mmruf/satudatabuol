<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bidang; // Import model Bidang
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil pengguna beserta relasi bidangnya
        $users = User::with('bidang')->paginate(5);
        return view('users.index', compact('users'));
    }

    /**
     * Menampilkan form untuk membuat pengguna baru.
     */
    public function create()
    {
        // Mengambil semua data bidang untuk ditampilkan di form
        $bidangs = Bidang::all();
        return view('users.create', compact('bidangs')); // Kirim data bidang ke view
    }

    /**
     * Menyimpan pengguna baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'bidang_id' => 'required|array', // Pastikan bidang_id dikirim sebagai array
            'bidang_id.*' => 'exists:bidang,id', // Pastikan setiap bidang_id ada di tabel bidang
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        // Menyimpan relasi user dengan bidang yang dipilih
        if ($request->has('bidang_id') && is_array($request->bidang_id)) {
            $user->bidang()->sync($request->bidang_id); // 'sync' akan menghapus relasi lama dan memasukkan yang baru
        }

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dibuat!');
    }

    /**
     * Menampilkan detail pengguna tertentu.
     */
    public function show(User $user)
    {
        // Eager load relasi bidang saat menampilkan detail user jika belum di-load
        $user->load('bidang');
        return view('users.show', compact('user'));
    }

    /**
     * Menampilkan form untuk mengedit pengguna.
     */
    public function edit(User $user)
    {
        $bidangs = Bidang::all();
        // Load relasi bidang untuk user yang diedit agar bisa ditampilkan sebagai terpilih di form
        $user->load('bidang');
        return view('users.edit', compact('user', 'bidangs'));
    }

    /**
     * Memperbarui pengguna di database.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6',
            'bidang_id' => 'nullable|array', // Bidang bisa saja tidak dipilih saat update
            'bidang_id.*' => 'exists:bidang,id',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Memperbarui relasi user dengan bidang
        // Gunakan 'sync' jika bidang bisa dipilih atau tidak dipilih
        // Jika bidang wajib dipilih, validasi di atas sudah cukup
        if ($request->has('bidang_id') && is_array($request->bidang_id)) {
            $user->bidang()->sync($request->bidang_id);
        } else {
            // Jika bidang tidak dipilih saat update (dan jika ini diizinkan), hapus relasinya
            // Jika bidang wajib dipilih, Anda mungkin ingin menghapus baris ini
            $user->bidang()->detach();
        }


        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui!');
    }

    /**
     * Menampilkan form konfirmasi hapus pengguna.
     */
    public function delete(User $user)
    {
        return view('users.delete', compact('user'));
    }

    /**
     * Menghapus pengguna dari database.
     */
    public function destroy(User $user)
    {
        // Pastikan untuk menghapus relasi user_bidang sebelum menghapus user
        $user->bidang()->detach();
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus!');
    }

    // Metode login tidak diubah karena tidak terkait langsung dengan pemilihan bidang saat pembuatan user
    public function login(Request $request)
    {
        // Logika autentikasi menggunakan username dan password
        // ...
    }
}