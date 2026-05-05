<h1>Edit Siswa</h1>
<form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%">
        <tr>
            <td>NIS</td>
            <td><input type="text" name="nis" value="{{ $siswa->nis }}"></td>
        </tr>
        <tr>
            <td>Nama Siswa</td>
            <td><input type="text" name="nama_siswa" value="{{ $siswa->nama_siswa }}"></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Update</button></td>
        </tr>
    </table>
</form>