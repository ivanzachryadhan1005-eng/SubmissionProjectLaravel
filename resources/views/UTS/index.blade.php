<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        .status-aktif {
            color: green;
            font-weight: bold;
        }
        .status-tidak-aktif {
            color: red;
            font-weight: bold;
        }
        .alert-success {
            background-color: #e6f4ea;
            color: #137333;
            padding: 10px 14px;
            border: 1px solid #b7e1cd;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <h2>Data Barang</h2>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ url('/barang/create') }}">+ Tambah Barang</a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $index => $barang)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori_barang }}</td>
                    <td>
                        @if ($barang->status === 'Aktif')
                            <span class="status-aktif">Aktif</span>
                        @else
                            <span class="status-tidak-aktif">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>{{ $barang->created_at->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>