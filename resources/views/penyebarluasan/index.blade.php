@extends('layouts.main')

@section('title', 'User')

@section('content')


<div class="p-4">
    <h1 class="text-xl font-bold mb-4">Menu Penyebarluasan</h1>

    <!-- Dropdown Tahun -->
    <label class="block mb-2 font-semibold">Pilih Tahun:</label>
    <select onchange="window.location='?tahun_id=' + this.value" 
            class="border rounded px-2 py-1 mb-4">
        <option value="">-- Semua Tahun --</option>
        @foreach($tahunList as $t)
            <option value="{{ $t->id }}" @selected($selectedTahun == $t->id)>
                {{ $t->nama_tahun }}
            </option>
        @endforeach
    </select>

    <!-- Tabel Data -->
    <table class="w-full border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-2 py-1">Metadata</th>
                <th class="border px-2 py-1">Tahun</th>
                <th class="border px-2 py-1">Data Kumpul</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengumpulan as $item)
                <tr>
                    <td class="border px-2 py-1">{{ $item->metadata->name }}</td>
                    <td class="border px-2 py-1">{{ $item->tahun->nama_tahun }}</td>
                    <td class="border px-2 py-1">{{ $item->data_kumpul }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-gray-500 py-2">
                        Tidak ada data terverifikasi
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>



@endsection
