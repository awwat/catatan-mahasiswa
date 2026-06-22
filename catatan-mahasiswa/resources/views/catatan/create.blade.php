<h1>Tambah Catatan</h1>

@if($errors->any())
    <div style="color: red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/catatan" method="POST">
    @csrf

    <input type="text" name="judul" placeholder="Judul">
    <br><br>

    <label>Tanggal</label><br>
    <input type="date" name="tanggal"><br><br>

    <label>Kategori</label><br>
    <select name="kategori">
        <option value="Akademik">Akademik</option>
        <option value="Tugas">Tugas</option>
        <option value="Pribadi">Pribadi</option>
    </select><br><br>
    
    <textarea name="isi" placeholder="Isi catatan"></textarea>
    <br><br>
    
    <button type="submit">Simpan</button>
</form>