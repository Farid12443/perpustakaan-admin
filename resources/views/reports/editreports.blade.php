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
                Edit Laporan
            </div>
        </div>
        <div class="font-medium p-10 rounded-xl text-[24px] bg-white">
            <form action="{{ route('reports.update', $report->id) }}" method="POST" class="space-y-6">
                @method('PUT')
                @csrf

                <div class="text-xl font-semibold mb-6">Edit Report</div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- nama -->
                    <div>
                        <label class="text-sm font-medium">Nama Anggota</label>
                        <input type="text" name="nama_anggota" required readonly value="{{ $report->nama_anggota }}"
                            class="w-full p-3 border cursor-not-allowed rounded-lg text-sm">
                        @error('nama_anggota')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- tnggl pinjam -->
                    <div>
                        <label class="text-sm font-medium">Tanggal Pinjam</label>
                        <input type="datetime-local" name="tanggal_pinjam" required
                            value="{{ $report->tanggal_pinjam }}" class="w-full p-3 border rounded-lg text-sm">
                        @error('tanggal_pinjam')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- tnggl kembali -->
                    <div>
                        <label class="text-sm font-medium">Tanggal Kembali</label>
                        <input type="datetime-local" name="tanggal_kembali" value="{{ $report->tanggal_kembali }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('tanggal_kembali')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- denda -->
                    <div>
                        <label class="text-sm font-medium">Denda</label>
                        <input type="number" step="0.01" name="denda" value="{{ $report->denda ?? 0 }}"
                            class="w-full p-3 border rounded-lg text-sm">
                        @error('denda')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- status -->
                    <div class="col-span-2">
                        <label class="text-sm font-medium">Status</label>
                        <select name="status" required class="w-full p-3 border rounded-lg text-sm">
                            <option value="" @if(old('status', $report->status) == '') selected @endif>
                                Pilih Status
                            </option>
                            <option value="Dipinjam" @if(old('status', $report->status) == 'Dipinjam') selected @endif>
                                Dipinjam
                            </option>
                            <option value="Dikembalikan" @if(old('status', $report->status) == 'Dikembalikan') selected
                            @endif>Dikembalikan</option>
                            <option value="Terlambat" @if(old('status', $report->status) == 'Terlambat') selected @endif>
                                Terlambat
                            </option>
                        </select>
                        @error('status')
                            <span class="text-sm font-medium text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="mt-6 bg-[#6477DB] text-white px-6 py-3 rounded-lg text-sm font-medium">
                    Edit Report
                </button>
            </form>
        </div>


    </div>
</x-app-layout>