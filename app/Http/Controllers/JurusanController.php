<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index() {
        // $jurusans = Jurusan::orderBy("nama")->get();
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
    }

    public function show($id) {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.show', compact("jurusan"));
    }

    public function create() {
        return view('jurusan.create');
    }

    public function store(Request $request) {
        $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:jurusans,kode'],
            'nama' => ['required', 'string', 'max:100']
        ]);

        Jurusan::create([
            'kode' => $request->code,
            'nama' => $request->nama
        ]);

        return redirect()->route('jurusan.index')
        ->with('success', 'Data jurusan berhasil ditambahkan.');
    }
}
