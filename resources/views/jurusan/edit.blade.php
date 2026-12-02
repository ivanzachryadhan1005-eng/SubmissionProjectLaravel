<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="kode">Kode Jurusan</label>
            <input type="text" id="kode" name="kode" value="{{ old('kode', $jurusan->kode) }}">
            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama">Nama Jurusan</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $jurusan->nama) }}">
            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jenjang">Jenjang</label>
            <select name="jenjang" id="jenjang">
                <option value="" disabled @selected((old('jenjang', $jurusan->jenjang)))>Pilih jenjang</option>
                <option value="S1" @selected(old('jenjang', $jurusan->jenjang) === 'S1')>S1</option>
                <option value="S2" @selected(old('jenjang', $jurusan->jenjang) === 'S2')>S2</option>
                <option value="S3" @selected(old('jenjang', $jurusan->jenjang) === 'S3')>S3</option>
            </select>
            @error('jenjang')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="akreditasi">Akreditasi</label>
            <select name="akreditasi" id="akreditasi">
                <option value="" disabled @selected((old('akreditasi', $jurusan->akreditasi)))>Pilih akreditasi</option>
                <option value="A" @selected(old('akreditasi', $jurusan->akreditasi) === 'A')>A</option>
                <option value="B" @selected(old('akreditasi', $jurusan->akreditasi) === 'B')>B</option>
                <option value="C" @selected(old('akreditasi', $jurusan->akreditasi) === 'C')>C</option>
            </select>
            @error('akreditasi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="keterangan">Keterangan</label>
            <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $jurusan->keterangan) }}">
            @error('keterangan')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>