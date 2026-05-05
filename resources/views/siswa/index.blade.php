<h1>Data Siswa</h1>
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
<a href="{{ route('siswa.create') }}">Tambah Siswa</a>
<table border="1" width="100%" >
    <thead>
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($siswa as $item)
        <tr>
            <td>{{ $item->nis }}</td>
            <td>{{ $item->nama_siswa }}</td>
            <td>
                <a href="{{ route('siswa.edit', $item->id) }}">Edit</a>
                <form action="{{ route('siswa.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>