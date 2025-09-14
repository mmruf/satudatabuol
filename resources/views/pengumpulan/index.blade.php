@extends('layouts.main')

@section('title', 'Data Pengumpulan')

@section('content')

    <div x-data="pengumpulanApp()" class="p-6">
        <h1 class="text-xl font-bold mb-4">Data Pengumpulan</h1>

        <div class="overflow-x-auto rounded-lg shadow">
            <table class="min-w-full border border-gray-200 bg-white">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 border-b">Metadata</th>
                        @foreach ($tahun as $t)
                            <th class="px-4 py-2 text-center text-sm font-medium text-gray-700 border-b">
                                {{ $t->nama_tahun }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($metadata as $m)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-800 border-b border-purple-100">{{ $m->name }}</td>
                            @foreach ($tahun as $t)
                                @php
                                    $existing = optional($pengumpulan->get($m->id))->firstWhere('tahun_id', $t->id);
                                @endphp
                                <td class="px-4 py-2 text-center border border-purple-100">
                                    <input type="text"
                                        class="w-24 px-2 py-1 text-sm border border-pink-100 rounded focus:outline-none focus:ring focus:ring-blue-300"
                                        x-model="formData['{{ $m->id }}_{{ $t->id }}']"
                                        @change="save('{{ $m->id }}', '{{ $t->id }}')"
                                        @keydown.enter.prevent="save('{{ $m->id }}', '{{ $t->id }}')">
                                </td>

                                {{-- inisialisasi nilai dari backend --}}
                                <script>
                                    document.addEventListener("alpine:init", () => {
                                        Alpine.store('initPengumpulan', Alpine.store('initPengumpulan') || {});
                                        Alpine.store('initPengumpulan')['{{ $m->id }}_{{ $t->id }}'] =
                                            "{{ $existing->data_kumpul ?? '' }}";
                                    });
                                </script>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Alpine.js --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        function pengumpulanApp() {
            return {
                formData: Alpine.store('initPengumpulan') || {},

                async save(metadata_id, tahun_id) {
                    let key = `${metadata_id}_${tahun_id}`;
                    let data = this.formData[key] ?? '';

                    try {
                        let res = await fetch("{{ route('pengumpulan.store') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                metadata_id: metadata_id,
                                tahun_id: tahun_id,
                                data_kumpul: data
                            })
                        });

                        let json = await res.json();
                        if (json.success) {
                            console.log("✅ Data tersimpan", json.data);
                        }
                    } catch (err) {
                        alert("❌ Gagal menyimpan data");
                        console.error(err);
                    }
                }
            }
        }
    </script>










@endsection
