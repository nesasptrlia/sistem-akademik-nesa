<h1>Tambah Kurikulum</h1>
<form action="{{ route('kurikulum.store') }}" method="POST">
    @csrf
    <table border="0" width="75%">
        <tr>
            <td>Nama Kurikulum</td>
            <td>:</td>
            <td><input type="text" name="nama_kurikulum" id="nama_kurikulum"></td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td><input type="text" name="tahun_ajaran" id="tahun_ajaran"></td>
        </tr>
    </table>
    <button type="submit">Simpan</button>
</form>