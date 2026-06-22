<!-- Path: resources/views/catatan/index.blade.php -->

<h1>Daftar Catatan</h1>
<a href="/catatan/create">Tambah Catatan</a>
<hr>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Aksi</th> <!-- Ini header ke-6 -->
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @forelse($catatan as $c)
        <tr>
            <td>{{ $no++ }}</td> <!-- Isi ke-1 -->
            <td>{{ $c->judul }}</td> <!-- Isi ke-2 -->
            <td>{{ $c->isi }}</td> <!-- Isi ke-3 -->
            <td>{{ $c->tanggal }}</td> <!-- Isi ke-4 -->
            <td>{{ $c->kategori }}</td> <!-- Isi ke-5 -->
            
            <!-- Isi ke-6 (Gabungan Edit dan Hapus dalam SATU td) -->
            <td>
                <a href="/catatan/{{ $c->id }}/edit">Edit</a> | 

                <form action="/catatan/{{ $c->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
            
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">Belum ada data catatan.</td>
        </tr>
        @endforelse
    </tbody>
</table>