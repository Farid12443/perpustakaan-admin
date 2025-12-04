<x-app-layout>
    <x-slot:header>
        Statistik Perpustakaan
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">

        <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
            Statistik
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Anggota</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $totalAnggota }}
                </span>
            </div>

            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Buku</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $totalBuku }}
                </span>
            </div>

            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Peminjaman</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $totalPeminjaman }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Peminjaman Hari Ini</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $peminjamanHariIni }}
                </span>
            </div>

            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Total Denda</span>
                <span class="text-[32px] font-bold text-[#333]">
                    Rp. {{ number_format($totalDenda, 0, ',', '.') }}
                </span>
            </div>

            <div class="bg-white rounded-xl p-6 shadow flex flex-col gap-3">
                <span class="text-[14px] text-[#828282]">Buku Terlambat</span>
                <span class="text-[32px] font-bold text-[#333]">
                    {{ $bukuTerlambat }}
                </span>
            </div>
        </div>


        {{-- grafik --}}
        <div class="bg-white rounded-xl p-10 shadow mt-6 flex flex-col gap-10">

            <span class="text-lg font-medium text-[#6477DB]">Grafik Aktivitas</span>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                {{-- Grafik Peminjaman --}}
                <div class="bg-[#F1F3FF] rounded-xl p-6">
                    <h3 class="text-center mb-3 font-medium text-[#6477DB]">
                        Peminjaman buku per Bulan
                    </h3>
                    <canvas id="peminjamanChart"></canvas>
                </div>

                {{-- Grafik Denda --}}
                <div class="bg-[#F1F3FF] rounded-xl p-6">
                    <h3 class="text-center mb-3 font-medium text-[#6477DB]">
                        Total Denda per Bulan
                    </h3>
                    <canvas id="dendaChart"></canvas>
                </div>

            </div>

        </div>

    </div>

    {{-- cart js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const labels = @json($bulan);
        const dataPeminjaman = @json($grafikPeminjaman);
        const dataDenda = @json($grafikDenda);

        // Chart 1: Peminjaman
        new Chart(document.getElementById('peminjamanChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Peminjaman buku per Bulan',
                    data: dataPeminjaman,
                    backgroundColor: '#6477DB55',
                    borderColor: '#6477DB',
                    borderWidth: 2
                }]
            }
        });

        // Chart 2: Denda
        new Chart(document.getElementById('dendaChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Denda per Bulan',
                    data: dataDenda,
                    borderColor: '#6477DB',
                    borderWidth: 3,
                    tension: 0.4
                }]
            }
        });
    </script>
</x-app-layout>