@extends('layouts.main')

@section('title', 'Buat Bidang Baru') {{-- Judul halaman diubah --}}

@section('content')
    <div class="bg-gray-100 flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Buat Bidang Baru</h2> {{-- Judul utama diubah --}}
                <p class="text-gray-500 mt-2">Isi detail bidang di bawah ini.</p> {{-- Deskripsi diubah --}}
            </div>

            <form action="{{ route('bidangs.store') }}" method="POST"> {{-- Target action diubah ke 'bidangs.store' --}}
                @csrf
                <div class="space-y-6">
                    <div>
                        <label for="kode_bidang" class="block text-sm font-semibold text-gray-700 mb-1">Kode Bidang</label>
                        {{-- Label diubah --}}
                        <input type="text" name="kode_bidang" id="kode_bidang" {{-- Nama input diubah --}}
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan kode bidang unik" required> {{-- Placeholder diubah --}}
                    </div>

                    <div>
                        <label for="nama_bidang" class="block text-sm font-semibold text-gray-700 mb-1">Nama Bidang</label>
                        {{-- Label diubah --}}
                        <input type="text" name="nama_bidang" id="nama_bidang" {{-- Nama input diubah --}}
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan nama bidang" required> {{-- Placeholder diubah --}}
                    </div>

                </div>

                <div class="mt-8">
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 ease-in-out">
                        Simpan Bidang {{-- Teks tombol diubah --}}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
