<h1>Tambah Siswa</h1>
<form action="{{ route('siswa.store') }}" method="POST">
    @csrf
    <table border="0" width="75%">
        <tr>
            <td>NIS</td>
            <td>:</td>
            <td><input type="text" name="nis" id="nis"></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td><input type="text" name="nama_siswa" id="nama_siswa"></td>
        </tr>
    </table>
    <button type="submit">Simpan</button>
</form>
        