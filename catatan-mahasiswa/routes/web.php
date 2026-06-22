<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\CatatanController; // Menghubungkan CatatanController 

// Rute dasar dari pertemuan sebelumnya
Route::get('/', function () {
    return redirect('/catatan'); // Otomatis dialihkan ke halaman catatan
});

Route::get('/halo', function () {
    return "Halo Mahasiswa Laravel";
});

Route::get('/dosen', function () {
    return "Halo Dosen";
});

Route::get('/kelas', function () {
    return "Pemrograman Web Laravel";
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});

Route::get('/profil', function () {
    return view('profil');
});

Route::get('/data-mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/data-dosen', [DosenController::class, 'index']);
Route::get('/profil-dosen', [DosenController::class, 'profil']);

// ==========================================
// KUMPULAN RUTE CRUD CATATAN
// ==========================================
Route::get('/catatan', [CatatanController::class, 'index']); // Menampilkan daftar catatan 
Route::get('/catatan/create', [CatatanController::class, 'create']); // Membuka form tambah 
Route::post('/catatan', [CatatanController::class, 'store']); // Memproses simpan catatan 
Route::delete('/catatan/{id}', [CatatanController::class, 'destroy']); // Memproses hapus catatan

// Rute untuk fitur Edit dan Update
Route::get('/catatan/{id}/edit', [CatatanController::class, 'edit']);
Route::put('/catatan/{id}', [CatatanController::class, 'update']);