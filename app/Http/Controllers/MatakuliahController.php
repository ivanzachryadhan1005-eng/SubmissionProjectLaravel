<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index() {
        $matakuliah = Matakuliah::all();
        return view('matakuliah.index', compact('matakuliah'));
    }

    public function create() {
        return view('matakuliah.create');
    }

    public function show(string $id) {
        $matkul = Matakuliah::find($id);

        return view('matakuliah.show', compact('matkul'));
    }

    public function edit(string $id) {
        return view('matakuliah.edit');
    }

    public function store(Request $request) {
        $request->validate([
            'kode_matkul' => ['required', 'string', 'max:20', 'unique:matakuliah,kode_matkul'],
            'nama_matkul' => ['required', 'string', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:6']
        ]);

        Matakuliah::create([
            'kode_matkul' => $request->kode_matkul,
            'nama_matkul' => $request->nama_matkul,
            'sks' => $request->sks,
        ]);

        return redirect()->route('matakuliah.index')
        ->with('success', 'Data Matakuliah berhasil ditambahkan.');
    }
}
