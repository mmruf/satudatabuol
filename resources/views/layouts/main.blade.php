<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title> SDB | @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>

<body>

    {{-- kiri --}}
    <div class="flex h-screen bg-gray-100">

        <aside x-data="{ open: window.innerWidth >= 768 }" @resize.window="open = window.innerWidth >= 768"
            :class="{ 'w-64': open, 'w-20': !open }"
            class="flex-shrink-0 transition-all duration-300 ease-in-out 
                      bg-gradient-to-b from-[#030029] via-[#0E0030] to-[#600069] 
                      text-white p-4 relative">

            <div class="flex items-center justify-between">
                <h2 x-show="open" class="text-xl font-bold">Admin</h2>
                <button @click="open = !open" class="p-2 rounded-full hover:bg-gray-700 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                        <path fill-rule="evenodd"
                            d="M3 6.75A.75.75 0 0 1 3.75 6h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6.75ZM3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Zm0 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <ul class="mt-8">
                <li class="mb-2">
                    <a href="{{ Route('users.index') }}" class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="24px"
                            height="24px">
                            <path d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                        <span x-show="open" class="ml-3">Users</span>
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ Route('bidangs.index') }}" class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 4v16m0 0H6a2 2 0 01-2-2V6a2 2 0 012-2h11a2 2 0 012 2v2M7 4h11a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                        </svg>
                        <span x-show="open" class="ml-3">Bidang</span>
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ Route('tahuns.index') }}" class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m0 8h.01M8 11h.01M8 15h.01M9 17h.01M12 17h.01M15 17h.01M9 13h.01M12 13h.01M15 13h.01M9 9h.01M12 9h.01M15 9h.01M9 5h.01M12 5h.01M15 5h.01M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span x-show="open" class="ml-3">Tahun</span>
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ Route('metadata.index') }}" class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <!-- Ikon file dengan tag, simbol metadata yang umum -->
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>

                        <span x-show="open" class="ml-3">Metadata</span>
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ Route('pengumpulan.index') }}" class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                            <!-- Ikon untuk representasi formulir atau kotak data -->
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>

                            <!-- Ikon untuk representasi input atau pengumpulan -->

                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <line x1="10" y1="9" x2="8" y2="9"></line>
                        </svg>
                        <span x-show="open" class="ml-3">Pengumpulan Data</span>
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ Route('pemeriksaan.index') }}" class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="w-6 h-6" role="img" aria-labelledby="cekTitle">
                            <title id="cekTitle">Pemeriksaan</title>
                            <rect x="3" y="3" width="18" height="18" rx="3" ry="3"></rect>
                            <polyline points="7 13 10.5 16.5 18 8"></polyline>
                        </svg>

                        <span x-show="open" class="ml-3">Pemeriksaan Data</span>
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ Route('penyebarluasan.index') }}"
                        class="flex items-center hover:bg-gray-700 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="w-6 h-6" role="img" aria-labelledby="sebarTitle">
                            <title id="sebarTitle">Penyebarluasan</title>
                            <circle cx="18" cy="5" r="3"></circle>
                            <circle cx="6" cy="12" r="3"></circle>
                            <circle cx="18" cy="19" r="3"></circle>
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
                            <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
                        </svg>


                        <span x-show="open" class="ml-3">Penyebarluasan Data</span>
                    </a>
                </li>




            </ul>
        </aside>

        {{-- kanan --}}
        <div class="flex flex-col flex-1 overflow-y-auto">

            <div class="bg-gray-200 flex justify-between sticky top-0 z-10 items-center px-3">
                <div class="flex py-3">
                    <h1 class="font-bold text-xl">Dashboard</h1>
                </div>
                <div class="flex justify-center items-center py-5 space-x-1">
                    <h1 class="font-light xs:hidden sm:inline">NamaAdmin</h1>
                    <img class="h-12" src="" alt="">
                </div>
            </div>
            <main class="p-6">
                @yield('content')
            </main>

        </div>
    </div>

</body>

</html>
