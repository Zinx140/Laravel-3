<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <h1>Tambah</h1>

    <form action="{{ route('mahasiswa.simpan') }}" method="POST">

        {{-- token hidden supaya tidak dispam --}}
        @csrf

        NRP: <input type="text" name="edNRP" id="edNRP">
        Nama: <input type="text" name="edNama" id="edNama">
        Alamat: <input type="text" name="edAlamat" id="edAlamat">
        <input type="submit" value="Tambah">
    </form>

</body>
</html>