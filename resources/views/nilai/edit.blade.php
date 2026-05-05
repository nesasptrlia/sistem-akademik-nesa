<h1>Edit Nilai</h1>
<form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%">
        <tr>
            <td>Siswa</td>
            <td>:</td>
            <td>
                <select name="siswa_id" id="siswa_id">
                    @foreach ($siswa as $item)
                        <option value="{{ $item->id }}" {{ $item->id == $nilai->siswa_id ? 'selected' : '' }}>{{ $item->nama_siswa }}</option>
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
                        <option value="{{ $item->id }}" {{ $item->id == $nilai->pelajaran_id ? 'selected' : '' }}>{{ $item->nama_pelajaran }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>Nilai</td>
            <td>:</td>
            <td><input type="number" name="nilai" value="{{ $nilai->nilai }}" min="0" max="100"></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Update</button></td>
        </tr>
    </table>
</form>