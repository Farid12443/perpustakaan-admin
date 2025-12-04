<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- config tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-[#F3F3F3]">

    <x-navbar />

    <div class="grid grid-cols-5 relative">
        <div class="bg-[#6477DB] col-span-1"></div>
        <div class="bg-[#6477DB] col-span-4">
            <div class="py-6 text-white col-span-3 px- flex items-center gap-4">
                <h1 class="px-6 text-[32px] text-white font-medium">
                    {{ $header }}
                </h1>
            </div>
        </div>

        <div
            class="flex bg-white w-[315px] h-[954px] col-span-1 p-12 absolute top-8 left-12 flex-col gap-12 rounded-md">
            <a href="/profil" class="flex flex-col items-center gap-4">
                <img src="{{ asset('photo_profil/' . (Auth::user()->foto_profil ?? 'default.jpg')) }}" alt="pp"
                    class="w-[120px] h-[120px] object-cover rounded-full">
                <h1 class="font-medium text-[20px] text-black">{{ Auth::user()->name }}</h1>
                <div class="p-2 bg-[#6FCF9733] rounded-[20px] text-[15px] text-[#6FCF97] px-4">
                    Administrator
                </div>
            </a>

            <div class="flex flex-col gap-2 mt-8">
                <a href="/" class="flex items-center gap-4 p-4 rounded-full transition-all duration-300
                    {{ request()->is('/*') ? 'bg-[#E3E9FF]' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="size-6 {{ request()->is('/*') ? 'text-[#6477DB]' : 'text-black' }}" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l6-6 4 4 8-8" />
                    </svg>
                    <span class="text-[20px]
                            {{ request()->is('/*') ? 'text-[#6477DB]' : 'text-black' }}">
                        Statistik
                    </span>
                </a>

                <a href="/databuku" class="flex items-center gap-4 p-4 rounded-full transition-all duration-300
                    {{ request()->is('databuku*') ? 'bg-[#E3E9FF]' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor"
                        class="size-6 {{ request()->is('databuku*') ? 'text-[#6477DB]' : 'text-black' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                    <span class="text-[20px]
                            {{ request()->is('databuku*') ? 'text-[#6477DB]' : 'text-black' }}">
                        Data Buku
                    </span>
                </a>

                <a href="/dataanggota" class="flex items-center gap-4 p-4 rounded-full transition-all duration-300
                    {{ request()->is('dataanggota*') ? 'bg-[#E3E9FF]' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor"
                        class="size-6 {{ request()->is('dataanggota*') ? 'text-[#6477DB]' : 'text-black' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>

                    <span class="text-[20px] {{ request()->is('dataanggota*') ? 'text-[#6477DB]' : 'text-black' }}">Data
                        Anggota</span>
                </a>

                <a href="/reports" class="flex items-center gap-4 p-4 rounded-full transition-all duration-300
                    {{ request()->is('reports*') ? 'bg-[#E3E9FF]' : '' }}">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor"
                        class="size-6 {{ request()->is('reports*') ? 'text-[#6477DB]' : 'text-black' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25M9 16.5v.75m3-3v3M15 12v5.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span class="text-[20px]
                            {{ request()->is('reports*') ? 'text-[#6477DB]' : 'text-black' }}">
                        Laporan
                    </span>
                </a>
            </div>
        </div>

        <div class="col-span-1">
        </div>

        <div class="col-span-4">
            {{ $slot }}
        </div>
    </div>
</body>

</html>