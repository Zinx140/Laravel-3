<?php

use App\Http\Controllers\Mahasiswa;
use Illuminate\Support\Facades\Route;

Route::prefix("mahasiswa")->as('mahasiswa.')->group(function() {
    Route::get('/', [Mahasiswa::class, "index"])->name("index");
    Route::get('/tambah', [Mahasiswa::class, "tambah"])->name("tambah");
    Route::post('doTambah', [Mahasiswa::class, "simpan"])->name("simpan");
    Route::get('/ubah', [Mahasiswa::class, "ubah"])->name("ubah");
    Route::get('/hapus/{nrp}', [Mahasiswa::class, "hapus"])->name("hapus");
});