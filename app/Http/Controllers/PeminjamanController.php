<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;


class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $bukus = Buku::where('stok', '>', '0')->get();
        return view('peminjaman.create', compact('bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);
        if ($buku->stok <=0) {
            return back()->with('error', 'Stok buku habis!');
        }

        $buku->decrement('stok');

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $validated['buku_id'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'status' => 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil dipinjam!');
    }
    
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status == 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        // Kembalikan stok
        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        // Jika masih dipinjam, kembalikan stok dulu
        if ($peminjaman->status == 'dipinjam') {
            $peminjaman->buku->increment('stok');
        }
        $peminjaman->delete();
        return back()->with('success', 'Data peminjaman dihapus.');
    }
}
