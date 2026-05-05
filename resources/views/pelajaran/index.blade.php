<h1>Data Pelajaran</h1>
<p>
    <a href="{{ route('siswa.index') }}">Siswa</a> |
    <a href="{{ route('pelajaran.index') }}">Pelajaran</a> |
    <a href="{{ route('guru.index') }}">Guru</a> |
    <a href="{{ route('jurusan.index') }}">Jurusan</a> |
    <a href="{{ route('kelas.index') }}">Kelas</a> |
    <a href="{{ route('kurikulum.index') }}">Kurikulum</a> |
    <a href="{{ route('jadwal.index') }}">Jadwal</a> |
    <a href="{{ route('nilai.index') }}">Nilai</a>
</p>
<a href="{{ route('pelajaran.create') }}">Tambah Pelajaran</a>
<table border="1" width="100%" >
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Pelajaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pelajaran as $item)
        <tr>
            <td>{{ $item->kode_pelajaran }}</td>
            <td>{{ $item->nama_pelajaran }}</td>
            <td>
                <a href="{{ route('pelajaran.edit', $item->id) }}">Edit</a>
                <form action="{{ route('pelajaran.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>