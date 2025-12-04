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
                Tambah Buku
            </div>
        </div>

        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">

            {{-- FORM TAMBAH BUKU --}}
            <form action="{{ route('databuku.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="text-xl font-semibold mb-6">Tambah Buku Baru</div>

                <div class="grid grid-cols-2 gap-6 mt-10">

                    <div>
                        <label class="text-sm font-medium">Judul Buku</label>
                        <input type="text" id="judulBuku" name="judulBuku" required value="{{ old('judulBuku') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('judulBuku')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nama Pengarang</label>
                        <input type="text" id="namaPengarang" name="namaPengarang" required
                            value="{{ old('namaPengarang') }}" class="w-full p-3 border rounded-lg text-sm">
                        @error('namaPengarang')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">Penerbit Buku</label>
                        <input type="text" id="penerbitBuku" name="penerbitBuku" required
                            value="{{ old('penerbitBuku') }}" class="w-full p-3 border rounded-lg text-sm">
                        @error('penerbitBuku')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">Tanggal Rilis</label>
                        <input type="text" id="tanggalRilis" name="tanggalRilis"
                            class="w-full p-3 border rounded-lg text-sm" value="{{ old('tanggalRilis') }}">
                        @error('tanggalRilis')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">ISBN</label>
                        <input type="text" id="isbn" name="isbn" class="w-full p-3 border rounded-lg text-sm"
                            value="{{ old('isbn') }}">
                        @error('isbn')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">Cover (opsional)</label>
                        <input type="file" name="cover" class="w-full p-3 border rounded-lg text-sm"
                            value="{{ old('cover') }}">
                        @error('cover')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi"
                            class="w-full p-3 border rounded-lg text-sm">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Tambah Buku
                </button>
            </form>
        </div>
    </div>

</x-app-layout>