<x-app-layout>
    <x-slot:header>
        Statistik Perpustakaan
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">

        <!-- header -->
        <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
            Statistik
        </div>

        <!-- cards section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- total anggota -->
            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Anggota</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $totalAnggota }}
                </span>
            </div>

            <!-- total buku -->
            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Buku</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $totalBuku }}
                </span>
            </div>

            <!-- total peminjaman -->
            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Peminjaman</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $totalPeminjaman }}
                </span>
            </div>
        </div>

        <!-- second row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- buku dipinjam hari ini -->
            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Peminjaman Hari Ini</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $peminjamanHariIni }}
                </span>
            </div>

            <!-- total denda -->
            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Denda</span>
                <span class="text-[32px] font-bold text-[#333]">
                    Rp. {{ number_format($totalDenda, 0, ',', '.') }}
                </span>
            </div>

            <!-- buku terlambat -->
            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Buku Terlambat</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $bukuTerlambat }}
                </span>
            </div>
        </div>


        <!-- grafik dummy -->
        <div class="bg-white rounded-xl p-10 shadow mt-6">
            <span class="text-[18px] font-medium text-[#6477DB]">Grafik Aktivitas (Preview)</span>

            <div class="mt-6 h-52 bg-[#F1F3FF] rounded-xl flex items-center justify-center text-[#6477DB]">
                Grafik akan muncul di sini
            </div>
        </div>

    </div>
</x-app-layout>