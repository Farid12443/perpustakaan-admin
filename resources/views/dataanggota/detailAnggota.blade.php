@if (session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

<x-app-layout>
    <x-slot:header>
        Detail Anggota
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">

        <!-- Header Navigation -->
        <div class="flex flex-row gap-6">
            <a href="/dataanggota" class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB]">
                Data Anggota
            </a>
            <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
                Detail Anggota
            </div>
        </div>

        <!-- MAIN DETAIL -->
        <div class="bg-white p-10 rounded-xl">

            <div class="flex gap-10">

                <!-- FOTO ANGGOTA -->
                <div
                    class="w-48 h-48 rounded-xl overflow-hidden shadow-md border bg-gray-100 flex items-center justify-center">
                    @if ($data_anggota->foto)
                        <img src="{{ asset('fotoanggota/' . $data_anggota->foto) }}" class="w-full h-full object-cover"
                            alt="Foto Anggota">
                    @else
                        <span class="text-gray-400 text-sm">Tidak ada foto</span>
                    @endif
                </div>

                <!-- INFORMASI ANGGOTA -->
                <div class="flex flex-row justify-between w-full">
                    <div class="flex flex-col gap-4 flex-1">
                        <h1 class="text-3xl font-bold text-[#333]">
                            {{ $data_anggota->nama_anggota }}
                        </h1>

                        <div class="grid grid-cols-2 gap-4 text-[18px] text-[#444]">

                            <p><span class="font-semibold">ID Anggota:</span> {{ $data_anggota->id_anggota }}</p>
                            <p><span class="font-semibold">Status:</span> {{ $data_anggota->status }}</p>

                            <p><span class="font-semibold">Email:</span> {{ $data_anggota->email }}</p>
                            <p><span class="font-semibold">No HP:</span> {{ $data_anggota->no_hp }}</p>

                            <div class="col-span-2">
                                <p><span class="font-semibold">Alamat:</span> {{ $data_anggota->alamat }}</p>
                            </div>

                            <p class="col-span-2">
                                <span class="font-semibold">Total Pinjam:</span> {{ $total_pinjam }} buku
                            </p>

                        </div>
                    </div>
                    <!-- Tombol Edit -->
                    <div>
                        <a href="/dataanggota/{{ $data_anggota->id }}/edit"
                            class="inline-flex items-center gap-2 bg-[#6477DB] hover:bg-[#5062c4] text-white px-5 py-3 rounded-lg font-medium transition">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-5 h-5">
                                <path
                                    d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.2Z" />
                            </svg>

                            Edit Anggota
                        </a>
                    </div>


                </div>
            </div>

            <!-- RIWAYAT PEMINJAMAN -->
            <div class="mt-10">
                <h2 class="text-2xl font-semibold text-[#333] mb-4">Riwayat Peminjaman</h2>

                <div class="overflow-x-auto">
                    <table class="w-full border text-left text-[16px]">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border">No</th>
                                <th class="p-3 border">Judul Buku</th>
                                <th class="p-3 border">Tanggal Pinjam</th>
                                <th class="p-3 border">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $report)
                                @foreach ($report->bukus as $item)
                                    <tr>
                                        <td class="p-3 border">{{$loop->iteration}}</td>
                                        <td class="p-3 border">{{ $item->judul }}</td>
                                        <td class="p-3 border">{{ $report->tanggal_pinjam }}</td>
                                        <td class="p-3 border">{{ $report->status }}</td>
                                    </tr>
                                @endforeach
                            @empty
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-gray-500">
                                        Tidak ada riwayat peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>