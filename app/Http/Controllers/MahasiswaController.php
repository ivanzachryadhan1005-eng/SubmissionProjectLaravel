<?php
namespace App\Http\Controllers;

class MahasiswaController extends Controller {
    public function profil() {
        $nama = 'Budi Santoso';
        $nim = 'M23012345';
        $prodi = 'Teknik Informatika';
        return view('mahasiswa.profil', compact('nama', 'nim', 'prodi'));
    }
}