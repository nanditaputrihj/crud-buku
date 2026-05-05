<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('buku.indexbuku', compact('buku'));
    }

    public function create()
    {
        return view('buku.createbuku');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'tanggal' => 'required|date',
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'status' => 'required|boolean',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil dibuat.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.editbuku', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kategori_id' => 'required',
            'tanggal' => 'required|date',
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'status' => 'required|boolean',
        ]);

        $buku->update($request->all());

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil dihapus.');
    }
}
