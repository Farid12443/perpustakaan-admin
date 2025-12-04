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
                Edit data Buku
            </div>
        </div>

        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">

            {{-- FORM TAMBAH BUKU --}}
            <form action="{{ route('databuku.update', $data->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @method('PUT')
                @csrf

                <div class="text-xl font-semibold mb-6">Edit data Buku</div>

                <div class="grid grid-cols-2 gap-6 mt-10">

                    <!-- Judul -->
                    <div>
                        <label class="text-sm font-medium">Judul Buku</label>
                        <input type="text" id="judulBuku" value="{{ $data->judul }}" name="judulBuku" required
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('judulBuku')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Pengarang -->
                    <div>
                        <label class="text-sm font-medium">Nama Pengarang</label>
                        <input type="text" id="namaPengarang" name="namaPengarang" value="{{ $data->pengarang }}"
                            required class="w-full p-3 border rounded-lg text-sm">
                        @error('namaPengarang')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Penerbit -->
                    <div>
                        <label class="text-sm font-medium">Penerbit Buku</label>
                        <input type="text" id="penerbitBuku" name="penerbitBuku" value="{{ $data->publisher }}" required
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('penerbitBuku')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Tanggal Rilis -->
                    <div>
                        <label class="text-sm font-medium">Tanggal Rilis</label>
                        <input type="text" id="tanggalRilis" value="{{ $data->tanggal_rilis }}" name="tanggalRilis"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('tanggalRilis')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ISBN -->
                    <div>
                        <label class="text-sm font-medium">ISBN</label>
                        <input type="text" id="isbn" name="isbn" value="{{ $data->isbn }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('isbn')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Cover -->
                    <div>
                        <label class="text-sm font-medium">Cover (opsional)</label>
                        <input type="file" name="cover" class="w-full p-3 border rounded-lg text-sm">
                        @error('cover')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi"
                            class="w-full p-3 border rounded-lg text-sm">{{ $data->deskripsi }}</textarea>
                        @error('deskripsii')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Edit data
                </button>
            </form>
        </div>
    </div>

</x-app-layout>