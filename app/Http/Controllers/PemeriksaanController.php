<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tahun;
use App\Models\Pemeriksaan;
use App\Models\Pengumpulan;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
   public function index(Request $request)
{
    $tahunList = Tahun::all();
    $userList  = User::all();

    $selectedTahun = $request->get('tahun_id'); 

    $pengumpulan = Pengumpulan::with(['metadata', 'tahun', 'pemeriksaan.user'])
        ->when($selectedTahun, function ($query) use ($selectedTahun) {
            $query->where('tahun_id', $selectedTahun);
        })
        ->get();

    return view('pemeriksaan.index', compact('pengumpulan', 'tahunList', 'userList', 'selectedTahun'));
}



   public function toggle(Request $request, $pengumpulanId)
{
    $validated = $request->validate([
        'is_verified' => 'required|boolean',
        'user_id'     => 'required|exists:users,id',
    ]);

    $pengumpulan = Pengumpulan::findOrFail($pengumpulanId);

    $pemeriksaan = Pemeriksaan::updateOrCreate(
        ['pengumpulan_id' => $pengumpulan->id],
        [
            'is_verified' => $validated['is_verified'],
            'user_id'     => $validated['user_id'],
        ]
    );

    return response()->json([
        'success' => true,
        'message' => $validated['is_verified'] 
            ? 'Tersimpan ✅' 
            : 'Dibatalkan ❌',
        'data' => $pemeriksaan
    ]);
}


}
