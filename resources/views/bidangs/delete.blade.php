@extends('layouts.main')

@section('title', 'Hapus Bidang')

@section('content')
    <div class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl overflow-hidden p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">Hapus Bidang</h2>
                <p class="text-gray-500 mt-2">Apakah Anda yakin ingin menghapus bidang ini?</p>
            </div>

            <div class="text-center bg-red-50 p-6 rounded-lg border border-red-200">
                <div class="flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-red-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.5-1.743 1.732-3.056L14.732 4.944a2.99 2.99 0 00-5.464 0L3.232 17.944c-.768 1.313.204 3.056 1.732 3.056z" />
                    </svg>
                </div>
                <p class="text-gray-700 text-lg font-semibold">{{ $bidang->nama_bidang }}</p>
                <p class="text-gray-500">Kode Bidang: {{ $bidang->kode_bidang }}</p>
            </div>

            <form action="{{ route('bidangs.destroy', ['bidang' => $bidang->id]) }}" method="POST" class="mt-8">
                @csrf
                @method('DELETE')

                <div class="flex justify-center space-x-4">
                    <a href="{{ route('bidangs.index') }}"
                        class="py-2 px-6 rounded-lg text-gray-700 bg-gray-200 hover:bg-gray-300 transition duration-200">
                        Batal
                    </a>
                    <button type="submit"
                        class="py-2 px-6 rounded-lg text-white bg-red-600 hover:bg-red-700 transition duration-200">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
