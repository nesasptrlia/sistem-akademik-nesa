<h1>Tambah Nilai</h1>
<form action="{{ route('nilai.store') }}" method="POST">
    @csrf
    <table border="0" width="75%">
        <tr>
            <td>Siswa</td>
            <td>:</td>
            <td>
                <select name="siswa_id" id="siswa_id">
                    @foreach ($siswa as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_siswa }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>Pelajaran</td>
            <td>:</td>
            <td>
                <select name="pelajaran_id" id="pelajaran_id">
                    @foreach ($pelajaran as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_pelajaran }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>Nilai</td>
            <td>:</td>
            <td><input type="number" name="nilai" id="nilai" min="0" max="100"></td>
        </tr>
    </table>
    <button type="submit">Simpan</button>
</form>