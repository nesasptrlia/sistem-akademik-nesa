<h1>Data Jadwal</h1>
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
<a href="{{ route('jadwal.create') }}">Tambah Jadwal</a>
<table border="1" width="100%" >
    <thead>
        <tr>
            <th>Kelas</th>
            <th>Guru</th>
            <th>Pelajaran</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($jadwal as $item)
        <tr>
            <td>{{ $item->kelas->nama_kelas }}</td>
            <td>{{ $item->guru->nama_guru }}</td>
            <td>{{ $item->pelajaran->nama_pelajaran }}</td>
            <td>{{ $item->hari }}</td>
            <td>{{ $item->jam_mulai }}</td>
            <td>{{ $item->jam_selesai }}</td>
            <td>
                <a href="{{ route('jadwal.edit', $item->id) }}">Edit</a>
                <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>