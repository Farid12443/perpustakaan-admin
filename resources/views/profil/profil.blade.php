<x-app-layout>
    <x-slot:header>
        Profil
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">
        <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
            Informasi Akun
        </div>
        <div class="flex flex-col gap-4 p-10 rounded-xl bg-white">
            <div class="flex flex-row justify-between items-center">
                <div class="flex flex-row items-center gap-8">
                    <img src="{{ asset('photo_profil/' . ($data->foto_profil ?? 'default.jpg')) }}"
                        class="w-[93.61px] h-[93.61px] object-cover rounded-full" alt="pp">
                    <div class="flex flex-col gap-1">
                        <span class="font-medium text-[18.72px]">{{ $data->name }}</span>
                        <span class="font-reguler text-[#808080] text-[14.98px]">{{ $data->email }}</span>
                    </div>
                </div>


                <div>
                    <a href="/profil/{{ $data->id }}/edit"
                        class="px-[30px] py-2.5 text-white text-[14.98px] rounded-[7.49px] bg-[#6578DF]">
                        Edit
                    </a>
                </div>
            </div>

            <div class="flex flex-col gap-6 pb-4 pt-8 border-b">
                <h2 class="text-[20px] font-semibold text-[#6477DB]">Detail Akun</h2>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-1">
                        <span class="text-[15px] font-medium">Nama Lengkap</span>
                        <span class="text-[#808080] text-[14.5px]">{{ $data->name }}</span>
                    </div>


                    <div class="flex flex-col gap-1">
                        <span class="text-[15px] font-medium">Email</span>
                        <span class="text-[#808080] text-[14.5px]">{{ $data->email }}</span>
                    </div>


                    <div class="flex flex-col gap-1">
                        <span class="text-[15px] font-medium">Nomor Telepon</span>
                        <span class="text-[#808080] text-[14.5px]">{{ $data->no_telp ?? 'Tambah nomor telefon' }}</span>
                    </div>


                    <div class="flex flex-col gap-1">
                        <span class="text-[15px] font-medium">Role</span>
                        <span class="text-[#808080] text-[14.5px]">Administrator</span>
                    </div>
                </div>
            </div>


            {{-- ganti sandi --}}
            <div class="flex flex-col gap-6 py-8 border-b">
                <h2 class="text-[20px] font-semibold text-[#6477DB]">Keamanan Akun</h2>
                <div class="flex flex-col gap-2">
                    <span class="text-[15px] font-medium">Password</span>
                    <span class="text-[#808080] text-[14.5px]">{{ $data->password }}</span>
                    <a href="/profil/{{ $data->id }}/editpassword"
                        class="w-fit bg-[#6578DF] text-white px-4 py-2 rounded-lg text-[14px]">Ganti
                        Password</a>
                </div>
            </div>

            {{-- logout & hapus akun --}}
            <div class="flex flex-row gap-4 py-6">
                {{-- Tombol Logout --}}
                <form action="{{ route('logout') }}" method="POST"> 
                    @csrf
                    <button type="submit" class="w-fit bg-[#6578DF] text-white px-4 py-2 rounded-lg text-[14px]">
                        Logout
                    </button>
                </form>

                {{-- Tombol Hapus Akun --}}
                <form action="{{ route('profil.destroy', $data->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak bisa dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-fit bg-red-500 text-white px-4 py-2 rounded-lg text-[14px]">
                        Hapus Akun
                    </button>
                </form>
            </div>


        </div>
    </div>

</x-app-layout>