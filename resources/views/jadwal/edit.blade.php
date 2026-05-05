<h1>Edit Jadwal</h1>
<form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%">
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>
                <select name="kelas_id" id="kelas_id">
                    @foreach ($kelas as $item)
                        <option value="{{ $item->id }}" {{ $item->id == $jadwal->kelas_id ? 'selected' : '' }}>{{ $item->nama_kelas }}</option>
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
                        <option value="{{ $item->id }}" {{ $item->id == $jadwal->guru_id ? 'selected' : '' }}>{{ $item->nama_guru }}</option>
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
                        <option value="{{ $item->id }}" {{ $item->id == $jadwal->pelajaran_id ? 'selected' : '' }}>{{ $item->nama_pelajaran }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>Hari</td>
            <td>:</td>
            <td>
                <select name="hari" id="hari">
                    <option value="Senin" {{ $jadwal->hari == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ $jadwal->hari == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ $jadwal->hari == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ $jadwal->hari == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                    <option value="Jumat" {{ $jadwal->hari == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Jam Mulai</td>
            <td>:</td>
            <td><input type="time" name="jam_mulai" value="{{ $jadwal->jam_mulai }}"></td>
        </tr>
        <tr>
            <td>Jam Selesai</td>
            <td>:</td>
            <td><input type="time" name="jam_selesai" value="{{ $jadwal->jam_selesai }}"></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Update</button></td>
        </tr>
    </table>
</form>