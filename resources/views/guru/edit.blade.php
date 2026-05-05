<h1>Edit Guru</h1>
<form action="{{ route('guru.update', $guru->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%">
        <tr>
            <td>NIP</td>
            <td><input type="text" name="nip" value="{{ $guru->nip }}"></td>
        </tr>
        <tr>
            <td>Nama Guru</td>
            <td><input type="text" name="nama_guru" value="{{ $guru->nama_guru }}"></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Update</button></td>
        </tr>
    </table>
</form>