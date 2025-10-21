<?php

use App\Http\Controllers\Matkul;
use Illuminate\Support\Facades\Route;

Route::group(["prefix" => "matkul", "as" => "matkul."], function() {
    Route::get('/', [Matkul::class, 'index'])->name("index");
    Route::get('/tambah', [Matkul::class, 'tambah'])->name("tambah");
    Route::get('/ubah', [Matkul::class, 'ubah'])->name("ubah");
    Route::get('/hapus/{kode}/{nama}', [Matkul::class, 'hapus'])->name("hapus");
});