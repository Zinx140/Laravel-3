<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Mahasiswa</h1>
    <h3>Mahasiswa</h3>
        {{-- jika route dipakai kalau misal ganti endpoint tidak usah ganti kayak yang di url --}}
        <a href="{{ route('mahasiswa.index') }}">Daftar</a>
        <a href="{{ url('/mahasiswa/tambah') }}">Tambah</a>
        <a href="{{ url('/mahasiswa/ubah') }}">Ubah</a>
        <a href="{{ route('mahasiswa.hapus', ['nrp' => '224117129']) }}">Hapus</a>
    <h3>Matkul</h3>
        <a href="/matkul/">Daftar</a>
        <a href="/matkul/tambah">Tambah</a>
        <a href="/matkul/ubah">Ubah</a>
        <a href="{{ route('matkul.hapus', ['kode' => '13', 'nama' => 'PF']) }}">Hapus</a>
</body>
</html>