{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Jurusan</h1>
    <table border="1" cellpadding="6">
    <tr><th>No</th><th>Kode</th><th>Nama Jurusan</th><th>Detail</th><th>Dibuat</th></tr>
    @forelse ($jurusans as $j)
    <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $j->kode }}</td>
    <td>{{ $j->nama }}</td>
    <td><a href="{{ url('/jurusan/'.$j->id) }}">Detail</a></td>
    <td>{{ $j->created_at->format('d-m-Y H:i') }}</td>
    </tr>
    @empty
    <tr><td colspan="4">Belum ada data.</td></tr>
    @endforelse
</table>
</body>
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('jurusan.create') }}">Tambah Jurusan</a>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>NO</th>
                <th>Kode</th>
                <th>Nama jurusan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Belum ada data jurusan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>