<?php

namespace App\Http\Controllers;

use App\Models\KurikulumModel;
use Illuminate\Http\Request;

class KurikulumControllerNesa extends Controller
{
    public function index()
    {
        $kurikulum = KurikulumModel::all();
        return view('kurikulum.index', compact('kurikulum'));
    }

    public function create()
    {
        return view('kurikulum.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kurikulum' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        KurikulumModel::create($request->all());

        return redirect()->route('kurikulum.index')
            ->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $kurikulum = KurikulumModel::findOrFail($id);
        return view('kurikulum.show', compact('kurikulum'));
    }

    public function edit(string $id)
    {
        $kurikulum = KurikulumModel::findOrFail($id);
        return view('kurikulum.edit', compact('kurikulum'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kurikulum' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        KurikulumModel::where('id', $id)->update([
            'nama_kurikulum' => $request->nama_kurikulum,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('kurikulum.index')
            ->with('success', 'Kurikulum berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $kurikulum = KurikulumModel::findOrFail($id);
        $kurikulum->delete();

        return redirect()->route('kurikulum.index')
            ->with('success', 'Kurikulum berhasil dihapus.');
    }
}