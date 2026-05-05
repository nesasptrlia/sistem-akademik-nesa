<?php

namespace App\Http\Controllers;

use App\Models\KelasModel;
use Illuminate\Http\Request;

class KelasControllerNesa extends Controller
{
    public function index()
    {
        $kelas = KelasModel::all();
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        KelasModel::create($request->all());

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $kelas = KelasModel::findOrFail($id);
        return view('kelas.show', compact('kelas'));
    }

    public function edit(string $id)
    {
        $kelas = KelasModel::findOrFail($id);
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        KelasModel::where('id', $id)->update([
            'nama_kelas' => $request->nama_kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $kelas = KelasModel::findOrFail($id);
        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}