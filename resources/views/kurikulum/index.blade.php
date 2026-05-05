<h1>Data Kurikulum</h1>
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
<a href="{{ route('kurikulum.create') }}">Tambah Kurikulum</a>
<table border="1" width="100%" >
    <thead>
        <tr>
            <th>Nama Kurikulum</th>
            <th>Tahun Ajaran</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kurikulum as $item)
        <tr>
            <td>{{ $item->nama_kurikulum }}</td>
            <td>{{ $item->tahun_ajaran }}</td>
            <td>
                <a href="{{ route('kurikulum.edit', $item->id) }}">Edit</a>
                <form action="{{ route('kurikulum.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>