@extends('layouts.main')

@section('title', 'Edit Metadata')

@section('content')
<div class="bg-gray-100 flex items-center justify-center p-4">
<div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden p-8">
<div class="text-center mb-8">
<h2 class="text-3xl font-bold text-gray-800">Edit Metadata</h2>
<p class="text-gray-500 mt-2">Perbarui informasi metadata.</p>
</div>

        <form action="{{ route('metadata.update', ['metadata' => $metadata->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label for="kode" class="block text-sm font-semibold text-gray-700 mb-1">Kode</label>
                    <input type="text" name="kode" id="kode"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                        placeholder="Masukkan kode metadata" value="{{ $metadata->kode }}" required>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Metadata</label>
                    <input type="text" name="name" id="name"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                        placeholder="Masukkan nama metadata" value="{{ $metadata->name }}" required>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                        placeholder="Tulis deskripsi metadata">{{ $metadata->deskripsi }}</textarea>
                </div>

                <div>
                    <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-1">Pilih Pengguna</label>
                    <select name="user_id" id="user_id"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out sm:text-sm p-3 border"
                        required>
                        <option value="">-- Pilih Pengguna --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @if ($user->id == $metadata->user_id) selected @endif>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-8">
                <button type="submit"
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 ease-in-out">
                    Simpan Perubahan Metadata
                </button>
            </div>
        </form>
    </div>
</div>

@endsection