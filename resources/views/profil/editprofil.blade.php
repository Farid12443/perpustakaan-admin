<x-app-layout>
    <x-slot:header>
        Profil
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">
        <div class="flex flex-row gap-4">
            <a href="/profil" class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB]">
                Informasi Akun
            </a>
            <div
                class="font-medium whitespace-nowrap p-4 rounded-full text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
                Edit Informasi Akun
            </div>

        </div>
        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">
            <form action="{{ route('profil.update', $data->id) }}" method="POST" enctype="multipart/form-data"
                class="space-y-6">
                @method('PUT')
                @csrf

                <div class="text-xl font-semibold mb-6">Informasi Akun</div>

                <div class="grid grid-cols-2 gap-6">

                    <!-- nama -->
                    <div>
                        <label class="text-sm font-medium">Nama</label>
                        <input type="text" name="name" required value="{{ $data->name }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('nama')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- enail -->
                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input type="email" name="email" required value="{{  $data->email }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('email')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- no_telp -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Nomor Telefon</label>
                        <input type="tel" name="notelp" required value="{{  $data->no_telp ?? 'Isi No telefon'}}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('notelp')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- foto -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Foto Profil</label>
                        <label
                            class="mt-2 block border-2 border-dashed rounded-xl p-6 text-center cursor-pointer bg-[#F3F6FF] hover:bg-[#EEF2FF] transition">
                            @if ($data->foto_profil)
                                <img src="{{ asset(path: 'photo_profil/' . $data->foto_profil) }}"
                                    class="w-40 h-40 object-cover rounded-lg mx-auto shadow-md" />
                                <p class="mt-3 text-sm text-gray-600">Klik untuk mengganti foto</p>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-[#6477DB]" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 16V4m0 0l-4 4m4-4l4 4m6 6v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4" />
                                </svg>

                                <p class="mt-3 font-medium text-gray-700">
                                    Drag & drop files or <span class="text-blue-600">Browse</span>
                                </p>
                                <p class="text-xs text-gray-500">Supported formats: JPG, JPEG, PNG</p>
                            @endif

                            <input type="file" name="foto" class="hidden">
                        </label>

                        @error('foto')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>



                </div>

                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Edit Profil
                </button>
            </form>
        </div>

    </div>
</x-app-layout>