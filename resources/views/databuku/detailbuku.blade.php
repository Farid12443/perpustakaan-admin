<x-app-layout>
    <x-slot:header>
        Data Buku
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">
        <div class="flex flex-row gap-6">
            <a href="/databuku" class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB]">
                Data Buku
            </a>
            <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
                Detail Buku
            </div>
        </div>
        <div class="bg-white p-10 rounded-xl shadow-sm">

            <!-- Cover & Info -->
            <div class="flex gap-10">

                <!-- Cover Buku -->
                <div class="w-52 h-72 overflow-hidden rounded-lg shadow-md border">
                    <img src="{{ asset('cover/' . $data->cover) }}" alt="Cover Buku"
                        class="w-full h-full object-cover">
                </div>

                <!-- Informasi Buku -->
                <div class="flex flex-col gap-4">
                    <h1 class="text-3xl font-bold text-[#333]">{{ $data->judul }}</h1>

                    <div class="flex flex-col gap-3 text-[18px] text-[#555]">
                        <p><span class="font-semibold">Pengarang:</span> {{ $data->pengarang }}</p>
                        <p><span class="font-semibold">Penerbit:</span> {{ $data->publisher }}</p>
                        <p><span class="font-semibold">Tanggal Rilis:</span> {{ $data->tanggal_rilis ?? '-' }}</p>
                        <p><span class="font-semibold">ISBN:</span> {{ $data->isbn }}</p>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mt-8">
                <h2 class="text-2xl font-semibold text-[#333] mb-2">Deskripsi Buku</h2>
                <p class="text-[18px] text-[#444] leading-relaxed">
                    {{ $data->deskripsi }}
                </p>
            </div>
        </div>

    </div>
</x-app-layout>