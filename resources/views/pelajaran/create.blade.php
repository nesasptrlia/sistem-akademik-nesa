<h1>Tambah Pelajaran</h1>
<form action={{ route ('pelajaran.store') }} method="POST">
    <table border="0" width="75%">
    @csrf
        <tr>
            <td>Kode Pelajaran</td>
            <td>:</td>
            <td><input type="text" name="kode_pelajaran"></td>
        </tr>
        <tr>
            <td>Nama Pelajaran</td>
            <td>:</td>
            <td><input type="text" name="nama_pelajaran"></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><button type="submit">Simpan</button></td>
        </tr>
    </table>
</form>
