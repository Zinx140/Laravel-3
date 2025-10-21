<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Mahasiswa extends Controller
{

    private $mhs;

    public function index() {
        $this->mhs = [
                [
                    "nrp" => "224117129",
                    "nama" => "Budi",
                    "alamat" => "Ngagel Jaya Tengah"
                ],
                [
                    "nrp" => "224117129",
                    "nama" => "Budi1",
                    "alamat" => "Ngagel Jaya Tengah"
                ],
                [
                    "nrp" => "224117129",
                    "nama" => "Budi2",
                    "alamat" => "Ngagel Jaya Tengah"
                ]
        ];

        $newMhs = [
            [
                "nrp" => "224117129",
                "nama" => "Budi3",
                "alamat" => "Ngagel Jaya Tengah"
            ]
        ];
        $this->mhs = array_merge($this->mhs, $newMhs);

        $param["daftarMhs"] = $this->mhs;
        $param["judul"] = "Master Mahasiswa";
        $param["user"] = "Admin";

        return view("mahasiswa.daftar", $param);
    }

    public function tambah() {
        return view("mahasiswa.tambah");
    }

    public function ubah() {
        return view("mahasiswa.ubah");
    }

    public function hapus($nrp) {
        dd($nrp);
        return view("mahasiswa.hapus");
    }

    public function simpan(Request $req) {
        // dd($req->all());
        dump($req->edNRP);
        dump($req->edNama);
        dump($req->edAlamat);
    }
}
