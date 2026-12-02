<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index() {
        $barangs = Barang::latest()->get();

        return view('UTS.index', compact('barangs'));
    }
    
    public function create()
    {
        return view('UTS.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang'     => 'required',
            'nama_barang'     => 'required',
            'kategori_barang' => 'required',
            'status'          => 'required',
        ]);

        Barang::create($validated);

        return redirect('/barang')->with('success', 'Data berhasil ditambahkan');
    }
}
