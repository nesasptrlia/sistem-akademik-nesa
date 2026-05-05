<?php

namespace App\Http\Controllers;

use App\Models\JadwalModel;
use App\Models\KelasModel;
use App\Models\GuruModel;
use App\Models\PelajaranModel;
use Illuminate\Http\Request;

class JadwalControllerNesa extends Controller
{
    public function index()
    {
        $jadwal = JadwalModel::with(['kelas', 'guru', 'pelajaran'])->get();
        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $kelas = KelasModel::all();
        $guru = GuruModel::all();
        $pelajaran = PelajaranModel::all();
        return view('jadwal.create', compact('kelas', 'guru', 'pelajaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'guru_id' => 'required',
            'pelajaran_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        JadwalModel::create($request->all());

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $jadwal = JadwalModel::with(['kelas', 'guru', 'pelajaran'])->findOrFail($id);
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit(string $id)
    {
        $jadwal = JadwalModel::findOrFail($id);
        $kelas = KelasModel::all();
        $guru = GuruModel::all();
        $pelajaran = PelajaranModel::all();
        return view('jadwal.edit', compact('jadwal', 'kelas', 'guru', 'pelajaran'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kelas_id' => 'required',
            'guru_id' => 'required',
            'pelajaran_id' => 'required',
            'hari' => 'required',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        JadwalModel::where('id', $id)->update([
            'kelas_id' => $request->kelas_id,
            'guru_id' => $request->guru_id,
            'pelajaran_id' => $request->pelajaran_id,
            'hari' => $request->hari,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ]);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalModel::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}