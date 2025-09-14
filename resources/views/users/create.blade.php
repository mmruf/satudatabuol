@extends('layouts.main')

@section('title', 'User')

@section('content')
    <div class="bg-gray-100 flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Buat Akun Baru</h2>
                <p class="text-gray-500 mt-2">Isi detail pengguna di bawah ini.</p>
            </div>

            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" id="username"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Pilih username unik" required>
                    </div>


                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                        <input type="password" name="password" id="password"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Buat kata sandi" required>
                    </div>
                    <div class="mb-6">
                        <label for="bidang_id" class="block text-gray-700 font-semibold mb-2">Pilih Bidang:</label>
                        <select name="bidang_id[]" id="bidang_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-200"
                            multiple required size="5">
                            @foreach ($bidangs as $bidang)
                                <option value="{{ $bidang->id }}">{{ $bidang->nama_bidang }}</option>
                            @endforeach
                        </select>
                        <small class="block text-gray-500 mt-1">Tekan Ctrl (atau Cmd di Mac) untuk memilih lebih dari
                            satu.</small>
                    </div>

                </div>

                <div class="mt-8">
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 ease-in-out">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
