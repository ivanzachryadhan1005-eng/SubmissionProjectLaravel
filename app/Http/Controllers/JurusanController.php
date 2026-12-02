<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    public function show($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.show', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:jurusans,kode'],
            'nama' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'in:S1,S2,S3'],
            'akreditasi' => ['required', 'in:A,B,C'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        Jurusan::create([
            'kode' => $validated['code'],
            'nama' => $validated['nama'],
            'jenjang' => $validated['jenjang'],
            'akreditasi' => $validated['akreditasi'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        // dd($jurusan);
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jurusans', 'kode')->ignore($jurusan->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'in:S1,S2,S3'],
            'akreditasi' => ['required', 'in:A,B,C'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $jurusan->update([
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
            'jenjang' => $validated['jenjang'],
            'akreditasi' => $validated['akreditasi'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('jurusan.index')
            ->with('success', 'Data berhasil diubah');
    }
}