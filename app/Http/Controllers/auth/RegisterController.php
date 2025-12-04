<?php

namespace App\Http\Controllers\auth;
use App\Models\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // dd('okey');
        $validate = $request->validate([
            'name' => 'required|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // dd($validate);

        User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => hash::make($validate['password']),
        ]);

        return redirect('/login');
    }
}
