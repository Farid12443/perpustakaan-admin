<x-app-layout>
    <x-slot:header>
        Data Anggota
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">
        <div class="flex flex-row gap-6">
            <a href="/dataanggota" class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB]">
                Data Anggota
            </a>
            <div class="font-medium p-4 rounded-full text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
                Tambah Anggota
            </div>
        </div>

        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">

            <form action="{{ route('dataanggota.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @csrf

                <div class="text-xl font-semibold mb-6">Tambah Anggota Baru</div>

                <div class="grid grid-cols-2 gap-6 mt-10">
                    <div>
                        <label class="text-sm font-medium">Nama Anggota</label>
                        <input type="text" name="nama_anggota" required value="{{ old('nama_anggota') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('nama_anggota')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">ID Anggota</label>
                        <input type="text" name="id_anggota" value="{{ $id_anggota }}" readonly
                            class="w-full p-3 border rounded-lg text-sm bg-gray-100 cursor-not-allowed">
                        @error('id_anggota')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('email')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium">Nomor HP</label>
                        <input type="text" name="no_hp" required value="{{ old('no_hp') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('no_hp')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-span-2">
                        <label class="text-sm font-medium">Alamat</label>
                        <textarea name="alamat"
                            class="w-full p-3 border rounded-lg text-sm">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-span-2">
                        <label class="text-sm font-medium">Foto (opsional)</label>
                        <input type="file" name="foto" value="{{ old('foto') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('foto')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                </div>
                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Tambah Anggota
                </button>
            </form>
        </div>
    </div>

</x-app-layout>