<h1>Edit Pelajaran</h1>
<form action="{{ route('pelajaran.update', $pelajaran->id) }}" method="POST">
    @csrf
    @method('PUT')
    <table border="0" width="75%" >
        <tr>
            <td>Kode Pelajaran</td>
            <td><input type="text" name="kode_pelajaran" value="{{ $pelajaran->kode_pelajaran }}"></td>
        </tr>
        <tr>
            <td>Nama Pelajaran</td>
            <td><input type="text" name="nama_pelajaran" value="{{ $pelajaran->nama_pelajaran }}"></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Simpan</button></td>
        </tr>
    </table>
    
</form>