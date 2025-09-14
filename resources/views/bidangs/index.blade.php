@extends('layouts.main')

@section('title', 'Daftar Bidang') {{-- Mengganti judul halaman --}}

@section('content')

    <div class="bg-gray-100 min-h-screen py-10 px-4 sm:px-6 lg:px-8">
        <div class="container mx-auto max-w-5xl bg-white rounded-xl shadow-2xl overflow-hidden">
            {{-- Mengganti judul header --}}
            <div class="bg-gradient-to-r from-[#030029] via-[#0E0030] to-[#600069] px-6 py-4 text-white text-center rounded-t-xl">
                <h2 class="text-xl sm:text-2xl font-bold">Daftar Bidang</h2>
            </div>
            <div class="flex justify-end mr-5">
                {{-- Mengubah link ke route create bidang --}}
                <a href="{{ route('bidangs.create') }}"
                   class="mt-2 flex items-center justify-center space-x-2 py-2 px-4 bg-gradient-to-r from-blue-500 to-blue-800 text-white font-semibold rounded-lg shadow-lg transform transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-2xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Bidang Baru</span> {{-- Mengganti teks tombol --}}
                </a>
            </div>
            <div class="overflow-x-auto p-6">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr
                            class="bg-gray-100 text-gray-700 uppercase text-xs sm:text-sm font-semibold border-b-2 border-gray-200">
                            <th class="py-4 px-6 text-left">No</th>
                            {{-- Mengganti header tabel untuk bidang --}}
                            <th class="py-4 px-6 text-left">Kode Bidang</th>
                            <th class="py-4 px-6 text-left">Nama Bidang</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-800 text-sm font-light divide-y divide-gray-200">
                        {{-- Mengubah iterasi dari $users menjadi $bidangs --}}
                        @foreach ($bidangs as $item)
                            <tr class="hover:bg-gray-50 transition duration-200 ease-in-out">
                                <td class="py-4 px-6 text-left whitespace-nowrap">{{ $loop->iteration }}</td>
                                {{-- Mengambil data dari model Bidang --}}
                                <td class="py-4 px-6 text-left font-medium">{{ $item->kode_bidang }}</td>
                                <td class="py-4 px-6 text-left">{{ $item->nama_bidang }}</td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center space-x-3">
                                        {{-- Mengubah route ke show bidang --}}
                                        <a href="{{ route('bidangs.show', ['bidang' => $item->id]) }}"
                                           class="text-blue-500 hover:text-blue-700 transition-colors duration-200 p-2 rounded-full hover:bg-blue-100"
                                           title="Detail Bidang">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        {{-- Mengubah route ke edit bidang --}}
                                        <a href="{{ route('bidangs.edit', ['bidang' => $item->id]) }}"
                                           class="text-green-500 hover:text-green-700 transition-colors duration-200 p-2 rounded-full hover:bg-green-100"
                                           title="Edit Bidang">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 5.232z" />
                                            </svg>
                                        </a>
                                        {{-- Mengubah route ke delete bidang (halaman konfirmasi) --}}
                                        <a href="{{ route('bidangs.delete', ['bidang' => $item->id]) }}"
                                           class="text-red-500 hover:text-red-700 transition-colors duration-200 p-2 rounded-full hover:bg-red-100"
                                           title="Hapus Bidang">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- Mengubah variable pagination dari $users ke $bidangs --}}
                {{ $bidangs->links() }}
            </div>
        </div>
    </div>

@endsection