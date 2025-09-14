@extends('layouts.main')

@section('title', 'Detail Metadata')

@section('content')
<div class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl overflow-hidden p-8">
<div class="text-center mb-8">
<h2 class="text-3xl font-bold text-gray-800">Detail Metadata</h2>
<p class="text-gray-500 mt-2">Informasi lengkap mengenai metadata.</p>
</div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden p-6 border border-gray-200">
            <div class="flex flex-col md:flex-row items-center space-y-4 md:space-y-0 md:space-x-6">
                <div class="flex-shrink-0">
                     <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" class="h-24 w-24 text-indigo-500 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M17 17a2 2 0 012-2h2m0 0a2 2 0 01-2-2v-2a2 2 0 012-2h2"/>
                    </svg>
                </div>

                <div class="text-center md:text-left flex-grow">
                    <h3 class="text-2xl font-bold text-gray-800 mb-1">
                        {{ $metadata->name }}
                    </h3>
                    <p class="text-gray-600 text-lg mb-3">Kode: {{ $metadata->kode }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                        <div>
                            <span class="font-semibold">Pemilik:</span>
                            <span class="ml-2 text-gray-500">{{ $metadata->user->name ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">Deskripsi:</span>
                            <span class="ml-2 text-gray-500">{{ $metadata->deskripsi ?? 'Tidak ada' }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">Tanggal Dibuat:</span>
                            <span class="ml-2 text-gray-500">{{ $metadata->created_at }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('metadata.index') }}"
                class="inline-flex items-center justify-center py-3 px-6 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-200 ease-in-out">
                Kembali ke Daftar Metadata
            </a>
        </div>
    </div>
</div>

@endsection