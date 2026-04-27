<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::latest();
        if ($request->filled('search')) {
            $query->where('judul', 'like', "%{$request->search}%")
                ->orWhere('pengarang', 'like', "%{$request->search}%");
        }
        return view('buku.index', ['bukus' => $query->get()]);
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|digits:4|min:1900|max:2099',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit (contoh: 2024)',
            'tahun_terbit.min' => 'Tahun terbit minimal 1900',
            'tahun_terbit.max' => 'Tahun terbit maksimal 2099',
            'stok.min' => 'Stok tidak boleh negatif',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($validated);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|digits:4|min:1900|max:2099',
            'stok' => 'required|integer|min:0',
        ], [
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit (contoh: 2024)',
            'tahun_terbit.min' => 'Tahun terbit minimal 1900',
            'tahun_terbit.max' => 'Tahun terbit maksimal 2099',
            'stok.min' => 'Stok tidak boleh negatif',
        ]);

        $buku->update($validated);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');

    }
}
