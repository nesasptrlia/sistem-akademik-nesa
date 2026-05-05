<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelajaranModel;

class PelajaranControllerNesa extends Controller
{
    public function index()
    {
        $pelajaran = PelajaranModel::all();
        return view('pelajaran.index', compact('pelajaran'));
    }

    public function create()
    {
        return view('pelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_pelajaran' => 'required',
            'nama_pelajaran' => 'required',
        ]);

        PelajaranModel::create($request->all());

        return redirect()->route('pelajaran.index')
            ->with('success', 'Pelajaran berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $pelajaran = PelajaranModel::findOrFail($id);
        return view('pelajaran.show', compact('pelajaran'));
    }

    public function edit(string $id)
    {
        $pelajaran = PelajaranModel::findOrFail($id);
        return view('pelajaran.edit', compact('pelajaran'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_pelajaran' => 'required',
            'nama_pelajaran' => 'required',
        ]);

        $pelajaran = PelajaranModel::findOrFail($id);
        $pelajaran->update($request->all());

        return redirect()->route('pelajaran.index')
            ->with('success', 'Pelajaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pelajaran = PelajaranModel::findOrFail($id);
        $pelajaran->delete();

        return redirect()->route('pelajaran.index')
            ->with('success', 'Pelajaran berhasil dihapus.');
    }
}