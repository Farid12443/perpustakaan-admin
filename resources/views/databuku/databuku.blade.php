@if (session('message'))
    <script>
        alert("{{ session('message') }}");
    </script>
@endif

<x-app-layout>
    <x-slot:header>
        Data Buku
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">
        <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
            Data Buku
        </div>
        <div class="font-medium p-10 rounded-xl  text-[24px] bg-white">
            <div class="flex justify-between items-center">
                <div class="flex justify-between gap-12 items-center">
                    <a href="{{ route('databuku.create') }}"
                        class="text-[12px] font-medium p-3 rounded-full w-32 text-center text-[#F7FAFC] bg-[#6477DB]">
                        Tambah buku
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

            </div>

            <table class="table-auto w-full mt-12">
                <thead>
                    <tr class="text-center border-b-2 border-[#E0E0E0]">
                        <th class="text-[14px] text-[#828282] pb-4">No</th>
                        <th class="text-[14px] text-[#828282] pb-4">Judul Buku</th>
                        <th class="text-[14px] text-[#828282] pb-4">Pengarang Buku</th>
                        <th class="text-[14px] text-[#828282] pb-4">Penerbit Buku</th>
                        <th class="text-[14px] text-[#828282] pb-4">Tanggal Rilis</th>
                        <th class="text-[14px] text-[#828282] pb-4">ISBN</th>
                        <th class="text-[14px] text-[#828282] pb-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_buku as $item)
                        <tr class="text-center">
                            <td class="text-[14px] text-black pt-4">{{$loop->iteration}}</td>
                            <td class="text-[14px] text-black pt-4">{{$item->judul}}</td>
                            <td class="text-[14px] text-black pt-4">{{$item->pengarang}}</td>
                            <td class="text-[14px] text-black pt-4">{{$item->publisher}}</td>
                            <td class="text-[14px] text-black pt-4">{{$item->tanggal_rilis ?? '-'}}</td>
                            <td class="text-[14px] text-black pt-4">{{$item->isbn}}</td>
                            <td class="text-[14px] text-black pt-4 flex justify-center">
                                <div class=" flex flex-row gap-2 items-center">
                                    <a href="{{ route('databuku.show', $item->id) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor"
                                            class="size-6 cursor-pointer text-center mx-auto text-blue-900">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Zm3.75 11.625a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                        </svg>
                                    </a>
                                    <a href="/databuku/{{ $item->id }}/edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="size-6 cursor-pointer text-center mx-auto text-[#828282]">
                                            <path
                                                d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32L19.513 8.2Z" />
                                        </svg>
                                    </a>
                                    <a onclick="confirmDelete({{ $item->id }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="size-6 cursor-pointer text-center mx-auto text-red-600 hover:text-red-800 transition">
                                            <path fill-rule="evenodd"
                                                d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <form id="deleteForm{{ $item->id }}"
                                            action="{{ route('databuku.destroy', $item->id) }}" method="POST"
                                            class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </a>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center pt-6 text-[14px] text-[#828282]">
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