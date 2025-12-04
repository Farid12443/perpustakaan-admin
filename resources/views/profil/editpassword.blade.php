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
                Ubah Password
            </div>

        </div>
        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">
            <form action="{{ route('profil.updatepassword', $data->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="text-xl font-semibold mb-6">Ubah Password</div>

                <div class="grid grid-cols-1 gap-6">

                    {{-- pw lama --}}
                    <div>
                        <label class="text-sm font-medium">Password Lama</label>
                        <input type="password" name="old_pw" required"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('old_pw')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- pw baru --}}
                    <div>
                        <label class="text-sm font-medium">Password Baru</label>
                        <input type="password" name="new_pw" required
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('new_pw')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- confirm pw --}}
                    <div>
                        <label class="text-sm font-medium">Konfirmasi Password Baru</label>
                        <input type="password" name="new_pw_confirmation" required
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('new_pw_confirmation')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Ubah Password
                </button>
            </form>
        </div>


    </div>
</x-app-layout>