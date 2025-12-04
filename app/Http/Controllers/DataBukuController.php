<?php

namespace App\Http\Controllers;

use App\Models\DataBukuModel;
use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DataBukuController extends Controller
{
    public function search(Request $request) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // cari produk
        // $search = $request->keyword;

        // elequent
        $data_buku = DataBukuModel::get(); // mengambil semua data dari tabel products

        return view('databuku.databuku', [
            'data_buku' => $data_buku]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('databuku.addbuku');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judulBuku' => 'required|min:3|max:100',
            'namaPengarang' => 'required|max:50',
            'penerbitBuku' => 'required|min:3|max:100',
            'tanggalRilis' => 'nullable|date',
            'isbn' => 'required',
            'deskripsi' => 'required|min:5',
        ], [
            'judulBuku.required' => 'Judul buku wajib diisi.',
            'judulBuku.min' => 'Judul buku minimal 3 karakter.',
            'judulBuku.max' => 'Judul buku maksimal 100 karakter.',
            'namaPengarang.required' => 'Nama pengarang wajib diisi.',
            'namaPengarang.max' => 'Nama pengarang maksimal 50 karakter.',
            'penerbitBuku.required' => 'Penerbit buku wajib diisi.',
            'penerbitBuku.min' => 'Nama penerbit minimal 3 karakter.',
            'penerbitBuku.max' => 'Nama penerbit maksimal 100 karakter.',
            'tanggalRilis.date' => 'Format tanggal rilis tidak valid.',
            'isbn.required' => 'ISBN wajib diisi.',
            'deskripsi.required' => 'Deskripsi tidak boleh kosong.',
            'deskripsi.min' => 'Deskripsi minimal 5 karakter.',
        ]);

        $cover_buku = Str::random(5).'.'.$request->cover->extension();
        $request->cover->move(public_path('cover'), $cover_buku);

        // dd($request->all());

        DataBukuModel::create([
            'judul' => $request->judulBuku,
            'pengarang' => $request->namaPengarang,
            'publisher' => $request->penerbitBuku,
            'tanggal_rilis' => $request->tanggalRilis,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'cover' => $cover_buku,
        ]);

        return redirect('/databuku')->with('message', 'Data berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data_buku = DataBukuModel::findOrFail($id);

        // dd($data_buku);
        return view('databuku.detailbuku',
            ['data' => $data_buku]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data_buku = DataBukuModel::findOrFail($id);

        return view('databuku.editbuku', [
            'data' => $data_buku,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judulBuku' => 'required|min:3|max:100',
            'namaPengarang' => 'required|max:50',
            'penerbitBuku' => 'required|min:3|max:100',
            'tanggalRilis' => 'nullable|date',
            'isbn' => 'required',
            'deskripsi' => 'required|min:5',
        ], [
            'judulBuku.required' => 'Judul buku wajib diisi.',
            'judulBuku.min' => 'Judul buku minimal 3 karakter.',
            'judulBuku.max' => 'Judul buku maksimal 100 karakter.',
            'namaPengarang.required' => 'Nama pengarang wajib diisi.',
            'namaPengarang.max' => 'Nama pengarang maksimal 50 karakter.',
            'penerbitBuku.required' => 'Penerbit buku wajib diisi.',
            'penerbitBuku.min' => 'Nama penerbit minimal 3 karakter.',
            'penerbitBuku.max' => 'Nama penerbit maksimal 100 karakter.',
            'tanggalRilis.date' => 'Format tanggal rilis tidak valid.',
            'isbn.required' => 'ISBN wajib diisi.',
            'deskripsi.required' => 'Deskripsi tidak boleh kosong.',
            'deskripsi.min' => 'Deskripsi minimal 5 karakter.',
        ]);

        $data_buku = DataBukuModel::findOrFail($id);

        if ($request->hasFile(key: 'cover')) {
            $cover_buku = Str::random(5).'.'.$request->cover->extension();
            $request->cover->move(public_path('cover'), $cover_buku);
        } else {
            $cover_buku = $data_buku->cover; // pakai foto lama
        }

        $data_buku->update([
            'judul' => $request->judulBuku,
            'pengarang' => $request->namaPengarang,
            'publisher' => $request->penerbitBuku,
            'tanggal_rilis' => $request->tanggalRilis,
            'isbn' => $request->isbn,
            'deskripsi' => $request->deskripsi,
            'cover' => $cover_buku,
        ]);

        return redirect('/databuku')->with('message', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DataBukuModel::findOrFail($id)->delete();

        return redirect('/databuku')->with('message', 'Data berhasil dihapus');
    }
}
