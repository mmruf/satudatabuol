@extends('layouts.main')

@section('title', 'Tambah Metadata')

@section('content')

    <div class="bg-gray-100 flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Tambah Metadata Baru</h2>
                <p class="text-gray-500 mt-2">Isi detail metadata di bawah ini.</p>
            </div>

            <form action="{{ route('metadata.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label for="kode" class="block text-sm font-semibold text-gray-700 mb-1">Kode Metadata</label>
                        <input type="text" name="kode" id="kode"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan kode unik metadata" required>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan nama metadata" required>
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="4"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan deskripsi metadata (opsional)"></textarea>
                    </div>
                    <div>
                        <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-1">Pengguna</label>
                        <select name="user_id" id="user_id" required
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border">
                            <option value="">Pilih Pengguna</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-8">
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 ease-in-out">
                            Simpan Metadata
                        </button>
                    </div>


            </form>
        </div>
    </div>

@endsection
