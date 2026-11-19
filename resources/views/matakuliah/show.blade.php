<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Halaman Detail</h1>
    <ul>
        <li>Kode matkul: {{ $matkul->kode_matkul }}</li>
        <li>Nama matkul: {{ $matkul->nama_matkul}}</li>
        <li>Sks: {{ $matkul->sks}}</li>
        <li>{{ $matkul->created_at}}</li>
        <li>{{ $matkul->updated_at}}</li>
    </ul>
</body>
</html>