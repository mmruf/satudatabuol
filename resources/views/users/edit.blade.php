@extends('layouts.main')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="bg-gray-100 flex items-center justify-center p-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Edit Pengguna</h2>
                <p class="text-gray-500 mt-2">Perbarui informasi pengguna.</p>
            </div>

            <form action="{{ route('users.update', ['user' => $user->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Masukkan nama lengkap" value="{{ $user->name }}" required>
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                        <input type="text" name="username" id="username"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Pilih username unik" value="{{ $user->username }}" required>
                    </div>
                    <div>
                        <label for="bidang_id" class="block text-sm font-semibold text-gray-700 mb-1">Pilih Bidang</label>
                        <select name="bidang_id[]" id="bidang_id"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            multiple required size="5">
                            @foreach ($bidangs as $bidang)
                                <option value="{{ $bidang->id }}" @selected($user->bidang->contains($bidang->id))>
                                    {{ $bidang->nama_bidang }}
                                </option>
                            @endforeach
                        </select>
                        <small class="block text-gray-500 mt-1">Tekan Ctrl (atau Cmd di Mac) untuk memilih lebih dari
                            satu.</small>
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                        <input type="password" name="password" id="password"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                            placeholder="Biarkan kosong jika tidak ingin mengubah">
                    </div>

                </div>

                <div class="mt-8">
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 ease-in-out">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
