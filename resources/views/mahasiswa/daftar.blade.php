<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $judul }}</title>
</head>
<body>

    <h1>Selamat Datang {{ $user }}</h1>

    <table>
        <tr>
            <th>NRP</th>
            <th>Nama</th>
            <th>Alamat</th>
        </tr>

        @foreach ($daftarMhs as $mhs )

            <tr>
                <td>{{ $mhs["nrp"] }}</td>
                <td>{{ $mhs["nama"] }}</td>
                <td>{{ $mhs["alamat"] }}</td>
            </tr>

        @endforeach

    </table>

</body>
</html>