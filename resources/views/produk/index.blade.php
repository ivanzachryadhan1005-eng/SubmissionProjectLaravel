<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Daftar Produk</h1>
    <table border="1">
    <tr><th>No</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    @forelse ($produk as $p)
    <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $p['nama'] }}</td>
    <td>Rp {{ number_format($p['harga'], 0, ',', '.') }}</td>
    <td>
    @if ($p['stok'] > 10) Aman
    @elseif ($p['stok'] > 0) Menipis
    @else Habis
    @endif
    </td>
    <td><a href="{{ route('produk.show', $p['id']) }}">Detail</a></td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada produk.</td></tr>
    @endforelse
    </table>

    @extends('layouts.app')
    @section('title', 'Daftar Produk')
    @section('content')
    <h1>Daftar Produk</h1>
    @endsection
    @push('scripts')
    <script>console.log('produk dimuat');</script>
    @endpush
</body>
</html>