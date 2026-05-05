<h1>Tambah Jurusan</h1>
<form action="{{ route('jurusan.store') }}" method="POST">
    @csrf
    <table border="0" width="75%">
        <tr>
            <td>Nama Jurusan</td>
            <td>:</td>
            <td><input type="text" name="nama_jurusan" id="nama_jurusan"></td>
        </tr>
    </table>
    <button type="submit">Simpan</button>
</form>