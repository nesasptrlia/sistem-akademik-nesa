<?php

namespace App\Http\Controllers;

use App\Models\GuruModel;
use Illuminate\Http\Request;

class GuruControllerNesa extends Controller
{
    public function index()
    {
        $guru = GuruModel::all();
        return view('guru.index', compact('guru'));
    }

    public function create()
    {
        return view('guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'nama_guru' => 'required',
        ]);

        GuruModel::create($request->all());

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $guru = GuruModel::findOrFail($id);
        return view('guru.show', compact('guru'));
    }

    public function edit(string $id)
    {
        $guru = GuruModel::findOrFail($id);
        return view('guru.edit', compact('guru'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nip' => 'required',
            'nama_guru' => 'required',
        ]);

        GuruModel::where('id', $id)->update([
            'nip' => $request->nip,
            'nama_guru' => $request->nama_guru,
        ]);

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $guru = GuruModel::findOrFail($id);
        $guru->delete();

        return redirect()->route('guru.index')
            ->with('success', 'Guru berhasil dihapus.');
    }
}