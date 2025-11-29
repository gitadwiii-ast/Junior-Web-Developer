<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Catatan;
use App\Models\Kategori;

class CatatanController extends Controller
{
    public function index()
    {
        $catatans = Catatan::with('kategori')
                    ->orderBy('tanggal', 'desc')
                    ->get();

        return view('admin.catatan.index', compact('catatans'));
    }

    public function create()
    {
        $kategoris = Kategori::all(); 
        return view('admin.catatan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:150',
            'isi' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'tanggal' => 'required|date',
        ]);

        Catatan::create($request->all());

        return redirect()->route('catatan.index')
                         ->with('success', 'Catatan berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $catatan = Catatan::findOrFail($id);
        return view('admin.catatan.show', compact('catatan'));
    }

    public function edit(string $id)
    {
        $catatan = Catatan::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.catatan.edit', compact('catatan', 'kategoris'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|max:150',
            'isi' => 'required',
            'kategori_id' => 'required|exists:kategoris,id',
            'tanggal' => 'required|date',
        ]);

        $catatan = Catatan::findOrFail($id);

        $catatan->update($request->all());

        return redirect()->route('catatan.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $catatan = Catatan::findOrFail($id);
        $catatan->delete();

        return redirect()->route('catatan.index')
            ->with('success', 'Data berhasil dihapus!');
    }
}
