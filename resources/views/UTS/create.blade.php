<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
</head>
<body>
    <h2>Form Tambah Barang</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 12px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <div>
            <label for="kode_barang">Kode Barang</label><br>
            <input type="text" id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}">
        </div>
        <br>

        <div>
            <label for="nama_barang">Nama Barang</label><br>
            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}">
        </div>
        <br>

        <div>
            <label for="kategori_barang">Kategori Barang</label><br>
            <select id="kategori_barang" name="kategori_barang">
                <option value="">-- Pilih Kategori --</option>
                <option value="Elektronik" {{ old('kategori_barang') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                <option value="ATK" {{ old('kategori_barang') == 'ATK' ? 'selected' : '' }}>ATK</option>
                <option value="Peralatan" {{ old('kategori_barang') == 'Peralatan' ? 'selected' : '' }}>Peralatan</option>
                <option value="Lainnya" {{ old('kategori_barang') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <br>

        <div>
            <label for="status">Status</label><br>
            <select id="status" name="status">
                <option value="">-- Pilih Status --</option>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <br>

        <button type="submit">Simpan</button>
        <a href="{{ url('/barang') }}">Kembali</a>
    </form>
</body>
</html>