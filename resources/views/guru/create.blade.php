<h1>Tambah Guru</h1>
<form action="{{ route('guru.store') }}" method="POST">
    @csrf
    <table border="0" width="75%">
        <tr>
            <td>NIP</td>
            <td>:</td>
            <td><input type="text" name="nip" id="nip"></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td><input type="text" name="nama_guru" id="nama_guru"></td>
        </tr>
    </table>
    <button type="submit">Simpan</button>
</form>