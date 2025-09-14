@extends('layouts.main')

@section('title', 'Pemeriksaan')

@section('content')


    <div x-data="{ tahun: '{{ $selectedTahun ?? '' }}', selectedUser: null }" class="p-4">
        <!-- Dropdown Tahun -->
        <label class="block mb-2 font-semibold">Pilih Tahun:</label>
        <select x-model="tahun" @change="window.location='?tahun_id=' + tahun" class="border rounded px-2 py-1 mb-4">
            <option value="">-- Semua Tahun --</option>
            @foreach ($tahunList as $t)
                <option value="{{ $t->id }}" @selected($selectedTahun == $t->id)>
                    {{ $t->nama_tahun }}
                </option>
            @endforeach
        </select>

        <!-- Dropdown User -->
        <label class="block mb-2 font-semibold">Pilih User Pemeriksa:</label>
        <select x-model="selectedUser" class="border rounded px-2 py-1 mb-4">
            <option value="">-- Pilih User --</option>
            @foreach ($userList as $u)
                <option value="{{ $u->id }}">{{ $u->name }}</option>
            @endforeach
        </select>

        <!-- Tabel Pengumpulan -->
        <table class="mt-4 border border-gray-300 w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-2 py-1">Metadata</th>
                    <th class="border px-2 py-1">Tahun</th>
                    <th class="border px-2 py-1">Data Kumpul</th>
                    <th class="border px-2 py-1">Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengumpulan as $item)
                    <tr>
                        <td class="border px-2 py-1">{{ $item->metadata->name }}</td>
                        <td class="border px-2 py-1">{{ $item->tahun->nama_tahun }}</td>
                        <td class="border px-2 py-1">{{ $item->data_kumpul }}</td>
                        <td class="border px-2 py-1 text-center">
                            <input type="checkbox"
                                x-on:change="
                            if(!selectedUser) { 
                                alert('Pilih user dulu!'); 
                                $event.target.checked = false; 
                                return; 
                            }
                            fetch('{{ route('pemeriksaan.toggle', $item->id) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ 
                                    is_verified: $event.target.checked ? 1 : 0,
                                    user_id: selectedUser
                                })
                            })
                            .then(res => res.json())
                            .then(data => console.log(data))
                        "
                                @checked(optional($item->pemeriksaan)->is_verified)>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-gray-500 py-2">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>




@endsection
