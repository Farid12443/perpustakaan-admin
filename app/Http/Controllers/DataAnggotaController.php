<?php

namespace App\Http\Controllers;

use App\Models\DataAnggotaModel;
use Illuminate\Http\Request;

class DataAnggotaController extends Controller
{
    private function generateIdAnggota()
    {
        // Ambil microtime (presisi tinggi)
        $micro = (int) (microtime(true) * 1000);

        // Ambil 10 digit terakhir → ID unik
        $id = substr($micro, -10);

        return $id;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataAnggota = DataAnggotaModel::get();

        return view('dataanggota.dataAnggota', [
            'data_anggota' => $dataAnggota,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $id_anggota = $this->generateIdAnggota();

        return view('dataanggota.addAnggota', ['id_anggota' => $id_anggota]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_anggota' => 'required|string|max:100',
            'no_hp' => 'required|numeric|digits_between:10,13',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|unique:tb_anggota,email',
        ], [
            'nama_anggota.required' => 'Nama anggota tidak boleh kosong.',
            'nama_anggota.string' => 'Nama anggota harus berupa teks.',
            'nama_anggota.max' => 'Nama maksimal 100 karakter.',
            'no_hp.required' => 'Nomor HP tidak boleh kosong.',
            'no_hp.numeric' => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.digits_between' => 'Nomor HP harus 10 sampai 13 digit.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan, silakan ganti yang lain.',
        ]);

        // dd($request->all());

        DataAnggotaModel::create([
            'id_anggota' => $request->id_anggota,
            'nama_anggota' => $request->nama_anggota,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/dataanggota')->with('message', 'Data berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data_anggota = DataAnggotaModel::findOrFail($id);

        // ambil riwayat laporan
        $riwayat = $data_anggota
            ->reports()
            ->with('bukus') // relasi ke buku
            ->get();

        // hitung total buku yang pernah dipinjam
        $totalPinjam = 0;
        foreach ($riwayat as $report) {
            $totalPinjam += $report->bukus->count();
        }

        return view('dataanggota.detailAnggota', [
            'data_anggota' => $data_anggota,
            'riwayat' => $riwayat,
            'total_pinjam' => $totalPinjam,

            // dd($riwayat),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data_anggota = DataAnggotaModel::findOrFail($id);

        return view('dataanggota.editAnggota',
            ['data_anggota' => $data_anggota]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_anggota' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'no_hp' => 'required|digits_between:10,13',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|unique:tb_anggota,email,'.$id,
        ], [
            'nama_anggota.required' => 'Nama anggota tidak boleh kosong.',
            'nama_anggota.string' => 'Nama anggota harus berupa teks.',
            'nama_anggota.max' => 'Nama maksimal 100 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus diisi dengan nilai yang valid.',
            'no_hp.required' => 'Nomor HP tidak boleh kosong.',
            'no_hp.digits_between' => 'Nomor HP harus 10 sampai 13 digit.',
            'alamat.required' => 'Alamat harus diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan, silakan ganti yang lain.',
        ]);

        $data = DataAnggotaModel::findOrFail($id);

        $data->update([
            'nama_anggota' => $request->nama_anggota,
            'status' => $request->status,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'email' => $request->email,
        ]);

        return redirect('/dataanggota/'.$id)->with('success', 'Anggota berhasil diperbarui');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DataAnggotaModel::findOrFail($id)->delete();

        return redirect('/dataanggota')->with('message', 'Data berhasil dihapus');
    }
}
