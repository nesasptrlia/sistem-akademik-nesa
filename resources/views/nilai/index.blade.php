<h1>Data Nilai</h1>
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
<a href="{{ route('nilai.create') }}">Tambah Nilai</a>
<table border="1" width="100%" >
    <thead>
        <tr>
            <th>Siswa</th>
            <th>Pelajaran</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($nilai as $item)
        <tr>
            <td>{{ $item->siswa->nama_siswa }}</td>
            <td>{{ $item->pelajaran->nama_pelajaran }}</td>
            <td>{{ $item->nilai }}</td>
            <td>
                <a href="{{ route('nilai.edit', $item->id) }}">Edit</a>
                <form action="{{ route('nilai.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>