<?php

namespace App\Http\Controllers;

use App\Models\SiswaModel;
use Illuminate\Http\Request;


class SiswaControllerNesa extends Controller
{
    public function index()
    {
        $siswa = SiswaModel::all();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'nama_siswa' => 'required',
        ]);

        SiswaModel::create($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $siswa = SiswaModel::findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    public function edit(string $id)
    {
        $siswa = SiswaModel::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nis' => 'required',
            'nama_siswa' => 'required',
        ]);

        SiswaModel::where('id', $id)->update([
            'nis' => $request->nis,
            'nama_siswa' => $request->nama_siswa,
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $siswa = SiswaModel::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }
   
}