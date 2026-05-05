<?php

namespace App\Http\Controllers;

use App\Models\JurusanModel;
use Illuminate\Http\Request;

class JurusanControllerNesa extends Controller
{
    public function index()
    {
        $jurusan = JurusanModel::all();
        return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required',
        ]);

        JurusanModel::create($request->all());

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $jurusan = JurusanModel::findOrFail($id);
        return view('jurusan.show', compact('jurusan'));
    }

    public function edit(string $id)
    {
        $jurusan = JurusanModel::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jurusan' => 'required',
        ]);

        JurusanModel::where('id', $id)->update([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $jurusan = JurusanModel::findOrFail($id);
        $jurusan->delete();

        return redirect()->route('jurusan.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }
}