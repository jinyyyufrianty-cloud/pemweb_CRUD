<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman utama langsung membuka tabel mahasiswa
Route::get('/', [MahasiswaController::class, 'index']);
Route::get('/tabel-mahasiswa', [MahasiswaController::class, 'index']);

// Jalur CRUD
Route::post('/mahasiswa/tambah', [MahasiswaController::class, 'store']);
Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit']);
Route::post('/mahasiswa/update/{id}', [MahasiswaController::class, 'update']);
Route::get('/mahasiswa/hapus/{id}', [MahasiswaController::class, 'destroy']);