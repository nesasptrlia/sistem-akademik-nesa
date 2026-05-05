<h1>Data Guru</h1>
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
<a href="{{ route('guru.create') }}">Tambah Guru</a>
<table border="1" width="100%" >
    <thead>
        <tr>
            <th>NIP</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($guru as $item)
        <tr>
            <td>{{ $item->nip }}</td>
            <td>{{ $item->nama_guru }}</td>
            <td>
                <a href="{{ route('guru.edit', $item->id) }}">Edit</a>
                <form action="{{ route('guru.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>