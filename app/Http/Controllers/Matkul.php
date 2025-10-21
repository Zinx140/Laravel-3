<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Matkul extends Controller
{
    public function index() { return view('matkul.daftar'); }

    public function tambah() { return view('matkul.tambah'); }

    public function ubah() { return view('matkul.ubah'); }

    public function hapus($kode, $nama) {
        dd($kode, $nama);
        return view('matkul.hapus');
    }
}
