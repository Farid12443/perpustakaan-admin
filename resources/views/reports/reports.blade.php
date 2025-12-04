@if (session('message'))
    <script>
        alert("{{ session('message') }}");
    </script>
@endif

<x-app-layout>
    <x-slot:header>
        Laporan
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">


        <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
            Data Laporan
        </div>

        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">

            <div class="flex justify-between items-center">
                <a href="/reports/create"
                    class="text-[12px] font-medium p-3 rounded-full w-32 text-center text-[#F7FAFC] bg-[#6477DB]">
                    New Report
                </a>
                <div
                    class="text-[12px] font-medium p-3 rounded-full w-32 text-[#F7FAFC] bg-[#6477DB] flex justify-center items-center">
                    <div class="flex items-center justify-between gap-2">
                        <span>Export</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </div>
                <div class="text-[12px] font-medium p-3 rounded-lg w-42 text-center text-[#333333] border-2">
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                        <span>All Reports</span>
                    </div>
                </div>

                <!-- search bar -->
                <form method="GET" action="" class="flex items-center gap-2 border-2 border-black rounded-lg">
                    <button type="submit" class="p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1116.65 6.65a7.5 7.5 0 010 10.6z" />
                        </svg>
                    </button>
                    <label for="search" class="sr-only">Search reports</label>
                    <input id="search" name="keyword" type="search" value="{{request()->keyword}}"
                        placeholder="Cari nama anggota..."
                        class="text-[12px] font-medium p-3 rounded-lg w-42 outline-none text-[#333333] " />
                </form>

                <div class="text-[20px] font-medium">
                    Total Denda: Rp. {{ number_format($data_reports->sum('denda'), 0, ',', '.') }}
                </div>


            </div>

            <table class="table-auto w-full mt-12">
                <thead>
                    <tr class="text-center border-b-2 border-[#E0E0E0]">
                        <th class="text-[14px] text-[#828282] pb-4">No</th>
                        <th class="text-[14px] text-[#828282] pb-4">ID Anggota</th>
                        <th class="text-[14px] text-[#828282] pb-4">Nama Anggota</th>
                        <th class="text-[14px] text-[#828282] pb-4">Tanggal Pinjam</th>
                        <th class="text-[14px] text-[#828282] pb-4">Tanggal Kembali</th>
                        <th class="text-[14px] text-[#828282] pb-4">Total Pinjam</th>
                        <th class="text-[14px] text-[#828282] pb-4">Denda</th>
                        <th class="text-[14px] text-[#828282] pb-4">Status</th>
                        <th class="text-[14px] text-[#828282] pb-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_reports as $item)
                        <tr class="text-center">
                            <td class=" text-[14px] text-black pt-4">{{$loop->iteration}}</td>
                            <td class=" text-[14px] text-black pt-4">{{$item->tb_anggota->id_anggota ?? '-'}}</td>
                            
                            <td class=" text-[14px] text-black pt-4">{{$item->nama_anggota}}</td>
                            <td class=" text-[14px] text-black pt-4">{{$item->tanggal_pinjam}}</td>
                            <td class=" text-[14px] text-black pt-4">{{$item->tanggal_kembali ?? '-'}}</td>
                            <td class=" text-[14px] text-black pt-4">{{$item->total_pinjam}}</td>
                            <td class="text-[14px] text-black pt-4">
                                Rp.{{ number_format($item->denda ?? 0, 0, ',', '.') }}</td>
                            <td class=" text-[14px] text-black pt-4 flex items-center justify-center">
                                <div class="w-[70%] p-2 rounded-[20px] text-[15px] text-center mx-auto 
                                                                            @if ($item->status == 'Dipinjam') 
                                                                                bg-green-200 text-green-700
                                                                            @elseif ($item->status == 'Terlambat')
                                                                                bg-red-200 text-red-700
                                                                            @else
                                                                                bg-yellow-200 text-yellow-700
                                                                            @endif">
                                    @if ($item->status == 'Dikembalikan')
                                        Dikembalikan
                                    @elseif ($item->status == 'Terlambat')
                                        Terlambat
                                    @else
                                        Dipinjam
                                    @endif
                                </div>
                            </td>
                            <td class=" text-[14px] text-black pt-4">
                                <div class="flex flex-row gap-1 items-center">
                                    <a href="/reports/{{ $item->id }}/edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="size-6  text-center mx-auto text-[#828282]">
                                            <path
                                                d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.2Z" />
                                        </svg>
                                    </a>
                                    <svg xmlns="http://www.w3.org/2000/svg" onclick="confirmDelete({{ $item->id }})"
                                        viewBox="0 0 24 24" fill="currentColor"
                                        class="size-6 cursor-pointer text-center mx-auto text-red-600 hover:text-red-800 transition">
                                        <path fill-rule="evenodd"
                                            d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <form id="deleteForm{{ $item->id }}" action="{{ route('reports.destroy', $item->id) }}"
                                    method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center pt-6 text-[14px] text-[#828282]">
                                Belum ada data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>

<script>
    function confirmDelete(id) {
        if (confirm("Yakin ingin menghapus data ini?")) {
            document.getElementById("deleteForm" + id).submit();
        }
    }
</script>