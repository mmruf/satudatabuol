@extends('layouts.main')

@section('title', 'Detail Bidang') {{-- Mengubah judul halaman --}}

@section('content')
    <div class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Detail Bidang</h2> {{-- Mengubah judul utama --}}
                <p class="text-gray-500 mt-2">Informasi lengkap mengenai bidang.</p> {{-- Mengubah deskripsi --}}
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-hidden p-6 border border-gray-200">
                <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
                    <div class="flex-shrink-0">
                        {{-- Mengganti ikon SVG yang lebih sesuai dengan 'Bidang' jika ada,
                             namun ikon generik ini tetap bisa digunakan jika tidak ada ikon spesifik. --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-indigo-500 mx-auto" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 6.75a.75.75 0 0 1 .75.75v6.75a.75.75 0 0 1-1.5 0V7.5a.75.75 0 0 1 .75-.75ZM12 3v18m0-18c-1.559 0-3.01.325-4.394.943a7.9 7.9 0 0 0-3.177 4.917c-.568 1.966-.699 3.92-.699 5.883a7.9 7.9 0 0 0 3.177 4.917A7.044 7.044 0 0 0 12 21c1.559 0 3.01-.325 4.394-.943a7.9 7.9 0 0 0 3.177-4.917c.601-1.966.732-3.92.732-5.883a7.9 7.9 0 0 0-3.177-4.917A7.044 7.044 0 0 0 12 3Z" />
                        </svg>
                    </div>

                    <div class="text-center md:text-left flex-grow">
                        <h3 class="text-2xl font-bold text-gray-800 mb-1">
                            {{ $bidang->nama_bidang }} {{-- Mengambil nama bidang --}}
                        </h3>
                        <p class="text-gray-600 text-lg mb-3">Kode Bidang: {{ $bidang->kode_bidang }}</p>
                        {{-- Menampilkan kode bidang --}}

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                            <div>
                                <span class="font-semibold">Tanggal Dibuat:</span>
                                <span class="ml-2 text-gray-500">{{ $bidang->created_at }}</span> {{-- Menampilkan tanggal dibuat --}}
                            </div>
                            {{-- Anda bisa menambahkan detail lain dari model Bidang jika ada --}}
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 text-center">
                {{-- Mengubah link kembali agar mengarah ke daftar bidang --}}
                <a href="{{ route('bidangs.index') }}"
                    class="inline-flex items-center justify-center py-3 px-6 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-200 ease-in-out">
                    Kembali ke Daftar Bidang
                </a>
            </div>
        </div>
    </div>
@endsection
