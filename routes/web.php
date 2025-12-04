<?php

use App\Http\Controllers\DataAnggotaController;
use App\Http\Controllers\DataBukuController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\StatistikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StatistikController::class, 'index'])->middleware('auth');

Route::get('/register', [App\Http\Controllers\auth\RegisterController::class, 'index']);
Route::post('/register', [App\Http\Controllers\auth\RegisterController::class, 'register']);

Route::get('/login', [App\Http\Controllers\auth\LoginController::class, 'index'])->name('login');
Route::post('/login', [App\Http\Controllers\auth\LoginController::class, 'login']);

// logout
Route::post('/logout', [App\Http\Controllers\auth\LoginController::class, 'logout'])->name('logout');

// laporan
Route::resource('reports', App\Http\Controllers\ReportsController::class);

// profil
Route::resource('profil', ProfilController::class);

// edit password
Route::get('/profil/{id}/editpassword', [ProfilController::class, 'editpassword']);
Route::put('/profil/{id}/updatepassword', [ProfilController::class, 'updatepassword'])
    ->name('profil.updatepassword');

// data buku
Route::resource('databuku', DataBukuController::class);

// data anggota
Route::resource('dataanggota', DataAnggotaController::class);

// statistik
