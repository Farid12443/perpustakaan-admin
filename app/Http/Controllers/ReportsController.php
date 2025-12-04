<?php

namespace App\Http\Controllers;

use App\Models\DataAnggotaModel;
use App\Models\DataBukuModel;
use App\Models\ReportsModel;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // cari produk
        $search = $request->keyword;

        $data_reports = ReportsModel::with('tb_anggota')
            ->when($search, function ($query, $search) {
                return $query->where('nama_anggota', 'like', "%{$search}%");
            })
            ->get();

        // tampilkan view dengan data
        return view('reports.reports',
            ['data_reports' => $data_reports]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reports.addreports', [
            'anggota' => DataAnggotaModel::all(),
            'buku' => DataBukuModel::all(),
            // dd(DataBukuModel::all()),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi data yang diinputkan
        $request->validate([
            'id_anggota' => 'max:10',
            'tanggal_pinjam' => 'required|min:8|max:200',
            'tanggal_kembali' => '',
            'buku_id' => 'required|array',
            'denda' => '',
            'status' => 'required',
        ], [
            'id_anggota.required' => 'Id anggota wajib diisi!',
            'id_anggota.min' => 'Id anggota harus terdiri dari 10 karakter.',
            'id_anggota.max' => 'Id anggota harus terdiri dari 10 karakter.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi!',
            'tanggal_pinjam.min' => 'Tanggal pinjam tidak valid.',
            'tanggal_pinjam.max' => 'Tanggal pinjam tidak valid.',
            'buku_id.required' => 'Pilih minimal satu buku!',
            'buku_id.array' => 'Buku tidak valid.',
            'denda' => 'Denda tidak valid.',
            'status.required' => 'Status wajib dipilih!',
        ]);

        // dd($request->all());
        // menambah data ke tabel products
        // eloquent
        // ambil data anggota berdasarkan id_anggota
        $tb_anggota = DataAnggotaModel::find($request->id_anggota);

        $report = ReportsModel::create([
            'anggota_id' => $request->id_anggota,
            'nama_anggota' => $tb_anggota->nama_anggota,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'total_pinjam' => count($request->buku_id),
            'denda' => $request->denda,
            'status' => $request->status,
        ]);

        // Lalu hubungkan banyak buku
        $report->buku()->attach($request->buku_id);

        // //redirect
        return redirect('/reports')->with('message', 'berhasil menambahkan data');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ReportsModel::findOrFail($id);

        return view('reports.editreports',
            ['report' => $data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_anggota' => 'required|max:20',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'required',
            'denda' => 'nullable',
            'status' => 'required',
        ], [
            'nama_anggota.required' => 'Nama anggota wajib diisi!',
            'nama_anggota.max' => 'Nama anggota maksimal 20 karakter.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi!',
            'tanggal_pinjam.min' => 'Tanggal pinjam tidak valid.',
            'tanggal_pinjam.max' => 'Tanggal pinjam tidak valid.',
            'tanggal_kembali.required' => 'Tanggal kembali wajib di isi!',
            'denda' => 'Denda tidak valid.',
            'status.required' => 'Status wajib dipilih!',
        ]);

        $report = ReportsModel::findOrFail($id);

        $report->update([
            'id_anggota' => $request->id_anggota,
            'nama_anggota' => $request->nama_anggota,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'denda' => $request->denda,
            'status' => $request->status,
        ]);

        return redirect('/reports')->with('message', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        ReportsModel::findOrFail($id)->delete();

        return redirect('/reports')->with('message', 'Data berhasil dihapus');
    }
}
