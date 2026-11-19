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
        <li>{{ $jurusan->kode }}</li>
        <li>{{ $jurusan->nama }}</li>
        <li>{{ $jurusan->created_at}}</li>
    </ul>
</body>
</html>