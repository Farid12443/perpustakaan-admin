<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_user = Auth::user();

        return view('profil.profil',
            ['data' => $data_user]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = User::findOrFail($id);

        return view('profil.editprofil', [
            'data' => $data,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'notelp' => 'nullable',
            'foto' => 'nullable|mimes:jpg,png,jpeg|max:2000|image',
        ], [
            'name.required' => 'Nama wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'foto.mimes' => 'Format foto harus JPG,PNG, dan JPEG',
            'foto.max' => 'Foto maksimal 2mb',
        ]);

        if ($request->hasFile('foto')) {
            $nama_file = Str::random(5).'.'.$request->foto->extension();
            $request->foto->move(public_path('photo_profil'), $nama_file);
        } else {
            $nama_file = $data->foto_profil; // pakai foto lama
        }

        // dd($request->all());

        $data->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->notelp,
            'foto_profil' => $nama_file,
        ]);

        return redirect('/profil')->with('message', 'Profil berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();
        return redirect('/register');
    }

    public function editpassword(string $id)
    {
        $data = User::findOrFail($id);

        // dd($data);
        return view('profil.editpassword', [
            'data' => $data,
        ]);
    }

    public function updatepassword(Request $request, $id)
    {
        $request->validate([
            'old_pw' => 'required',
            'new_pw' => 'required|min:8|confirmed',
        ], [
            'old_pw.required' => 'Password lama harus diisi!',
            'new_pw.required' => 'Password baru harus diisi!',
            'new_pw.min' => 'Password minimal 8 karakter',
            'new_pw.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        $user = User::findOrFail($id);

        // cek password lama
        if (! Hash::check($request->old_pw, $user->password)) {
            return back()->withErrors(['old_pw' => 'Password lama tidak sesuai']);
        }

        // update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profil.index')->with('message', 'Password berhasil diganti');
    }
}
