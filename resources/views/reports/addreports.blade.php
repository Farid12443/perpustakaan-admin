<x-app-layout>
    <x-slot:header>
        Laporan
    </x-slot:header>

    <div class="m-6 flex flex-col gap-6">
        <div class="flex flex-row gap-6">
            <a href="/reports" class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB]">
                Data Laporan
            </a>
            <div class="font-medium p-4 rounded-full w-54 text-center text-[24px] text-[#6477DB] bg-[#E3E9FFBF]">
                Form Laporan
            </div>
        </div>
        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">
            <form action="{{ route('reports.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="text-xl font-semibold mb-6">Tambah Report Baru</div>

                <div class="grid grid-cols-2 gap-6">

                    <div class="col-span-2">
                        <!-- id -->
                        <label for="id_anggota" class="text-sm font-medium">Pilih Anggota</label>
                        <select name="id_anggota" id="id_anggota" class="w-full p-3 border rounded-lg text-sm">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach ($anggota as $a)
                                <option value="{{ $a->id }}">
                                    {{ $a->id_anggota }} - {{ $a->nama_anggota }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_anggota')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>


                    <!-- tnggl pinjam -->
                    <div>
                        <label class="text-sm font-medium">Tanggal Pinjam</label>
                        <input type="datetime-local" name="tanggal_pinjam" required value="{{ old('tanggal_pinjam') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('tanggal_pinjam')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- tnggl pinjam -->
                    <div>
                        <label class="text-sm font-medium">Tanggal Kembali</label>
                        <input type="datetime-local" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('tanggal_kembali')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- denda -->
                    <div>
                        <label class="text-sm font-medium">Denda</label>
                        <input type="number" step="0.01" name="denda" value="{{ old('denda') }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('denda')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- status -->
                    <div>
                        <label class="text-sm font-medium">Status</label>
                        <select name="status" required class="w-full p-3 border rounded-lg text-sm">
                            <option value="Dipinjam">Dipinjam</option>
                            <option value="Dikembalikan">Dikembalikan</option>
                            <option value="Terlambat">Terlambat</option>
                        </select>
                        @error('status')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-span-2">
                        <label class="text-sm font-medium">Pilih Buku</label>
                        <select name="buku_id[]" class="w-full p-3 border rounded" multiple>
                            @foreach ($buku as $b)
                                <option value="{{ $b->id }}" class="text-sm font-medium">
                                    {{ $b->judul }}
                                </option>
                            @endforeach
                        </select>
                        <span class="text-sm font-medium">Pakai CTRL + klik untuk pilih lebih dari satu</span>
                    </div>

                </div>
                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Tambah Report
                </button>
            </form>
        </div>


    </div>
</x-app-layout>