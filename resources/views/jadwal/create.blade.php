<h1>Tambah Jadwal</h1>
<form action="{{ route('jadwal.store') }}" method="POST">
    @csrf
    <table border="0" width="75%">
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>
                <select name="kelas_id" id="kelas_id">
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>Guru</td>
            <td>:</td>
            <td>
                <select name="guru_id" id="guru_id">
                    @foreach ($guru as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_guru }}</option>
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
            <td>Hari</td>
            <td>:</td>
            <td>
                <select name="hari" id="hari">
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Jam Mulai</td>
            <td>:</td>
            <td><input type="time" name="jam_mulai" id="jam_mulai"></td>
        </tr>
        <tr>
            <td>Jam Selesai</td>
            <td>:</td>
            <td><input type="time" name="jam_selesai" id="jam_selesai"></td>
        </tr>
    </table>
    <button type="submit">Simpan</button>
</form>