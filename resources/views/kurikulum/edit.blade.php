<h1>Edit Kurikulum</h1>
<form action="{{ route('kurikulum.update', $kurikulum->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%">
        <tr>
            <td>Nama Kurikulum</td>
            <td><input type="text" name="nama_kurikulum" value="{{ $kurikulum->nama_kurikulum }}"></td>
        </tr>
        <tr>
            <td>Tahun Ajaran</td>
            <td><input type="text" name="tahun_ajaran" value="{{ $kurikulum->tahun_ajaran }}"></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Update</button></td>
        </tr>
    </table>
</form>