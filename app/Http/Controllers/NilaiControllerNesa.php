<?php

namespace App\Http\Controllers;

use App\Models\NilaiModel;
use App\Models\SiswaModel;
use App\Models\PelajaranModel;
use Illuminate\Http\Request;

class NilaiControllerNesa extends Controller
{
    public function index()
    {
        $nilai = NilaiModel::with(['siswa', 'pelajaran'])->get();
        return view('nilai.index', compact('nilai'));
    }

    public function create()
    {
        $siswa = SiswaModel::all();
        $pelajaran = PelajaranModel::all();
        return view('nilai.create', compact('siswa', 'pelajaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'pelajaran_id' => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        NilaiModel::create($request->all());

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $nilai = NilaiModel::with(['siswa', 'pelajaran'])->findOrFail($id);
        return view('nilai.show', compact('nilai'));
    }

    public function edit(string $id)
    {
        $nilai = NilaiModel::findOrFail($id);
        $siswa = SiswaModel::all();
        $pelajaran = PelajaranModel::all();
        return view('nilai.edit', compact('nilai', 'siswa', 'pelajaran'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'pelajaran_id' => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        NilaiModel::where('id', $id)->update([
            'siswa_id' => $request->siswa_id,
            'pelajaran_id' => $request->pelajaran_id,
            'nilai' => $request->nilai,
        ]);

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $nilai = NilaiModel::findOrFail($id);
        $nilai->delete();

        return redirect()->route('nilai.index')
            ->with('success', 'Nilai berhasil dihapus.');
    }
}