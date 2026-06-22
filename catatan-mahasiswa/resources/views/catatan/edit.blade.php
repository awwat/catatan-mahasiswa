<h1>Edit Catatan</h1>

@if($errors->any())
    <div style="color: red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/catatan/{{ $catatan->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul</label><br>
    <input type="text" name="judul" value="{{ $catatan->judul }}"><br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal" value="{{ $catatan->tanggal }}"><br><br>

    <label>Kategori</label><br>
    <select name="kategori">
        <option value="Akademik" {{ $catatan->kategori == 'Akademik' ? 'selected' : '' }}>Akademik</option>
        <option value="Tugas" {{ $catatan->kategori == 'Tugas' ? 'selected' : '' }}>Tugas</option>
        <option value="Pribadi" {{ $catatan->kategori == 'Pribadi' ? 'selected' : '' }}>Pribadi</option>
    </select><br><br>

    <label>Isi</label><br>
    <textarea name="isi" rows="5" cols="40">{{ $catatan->isi }}</textarea><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="/catatan">Kembali</a>