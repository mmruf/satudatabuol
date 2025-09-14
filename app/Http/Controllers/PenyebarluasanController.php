<?php

namespace App\Http\Controllers;

use App\Models\Tahun;
use App\Models\Pengumpulan;
use Illuminate\Http\Request;

class PenyebarluasanController extends Controller
{
     public function index(Request $request)
    {
        $tahunList = Tahun::all();
        $selectedTahun = $request->get('tahun_id');

        $pengumpulan = Pengumpulan::with(['metadata', 'tahun', 'pemeriksaan'])
            ->whereHas('pemeriksaan', function ($query) {
                $query->where('is_verified', 1);
            })
            ->when($selectedTahun, function ($query) use ($selectedTahun) {
                $query->where('tahun_id', $selectedTahun);
            })
            ->get();

        return view('penyebarluasan.index', compact('pengumpulan', 'tahunList', 'selectedTahun'));
    }
}
