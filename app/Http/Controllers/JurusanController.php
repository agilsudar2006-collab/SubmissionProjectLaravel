<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Terakreditasi',
            'keterangan' => 'required|string|max:255',
        ]);

        Jurusan::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.show', compact('jurusan'));
    }


    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'kode' => 'required|string|max:5|unique:jurusans,kode,' . $id,
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Terakreditasi',
            'keterangan' => 'required|string|max:255',
        ]);

        $jurusan->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'jenjang' => $request->jenjang,
            'akreditasi' => $request->akreditasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
