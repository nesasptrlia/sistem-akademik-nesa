<h1>Edit Jurusan</h1>
<form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%">
        <tr>
            <td>Nama Jurusan</td>
            <td><input type="text" name="nama_jurusan" value="{{ $jurusan->nama_jurusan }}"></td>
        </tr>
        <tr>
            <td colspan="2"><button type="submit">Update</button></td>
        </tr>
    </table>
</form>