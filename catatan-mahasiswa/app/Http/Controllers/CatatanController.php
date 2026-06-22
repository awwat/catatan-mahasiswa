<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catatan;

class CatatanController extends Controller
{
    // Menampilkan halaman utama daftar catatan
    public function index()
    {
        $catatan = Catatan::all();
        return view('catatan.index', compact('catatan'));
    }

    // Menampilkan form untuk menambah catatan baru
    public function create()
    {
        return view('catatan.create');
    }

    // Memproses penyimpanan data catatan baru ke database dengan VALIDASI
    public function store(Request $request)
    {
        // Aturan Validasi
        $request->validate([
            'judul' => 'required',
            'isi' => 'required|min:10'
        ]);

        Catatan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori
        ]);

        return redirect('/catatan');
    }

    // Menampilkan form edit berdasarkan ID
    public function edit($id)
    {
        $catatan = Catatan::find($id);
        return view('catatan.edit', compact('catatan'));
    }

    // Memproses perubahan data ke database dengan VALIDASI
    public function update(Request $request, $id)
    {
        // Aturan Validasi
        $request->validate([
            'judul' => 'required',
            'isi' => 'required|min:10'
        ]);

        $catatan = Catatan::find($id);
        
        $catatan->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori
        ]);

        return redirect('/catatan');
    }

    // Memproses penghapusan data catatan berdasarkan ID
    public function destroy($id)
    {
        Catatan::find($id)->delete();
        return redirect('/catatan');
    }
}