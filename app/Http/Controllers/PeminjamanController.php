<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['barang', 'user'])->latest()->get();
        $barangs = Barang::all();
        $barang = $barangs;
        return view('peminjaman.index', compact('peminjamans', 'barang', 'barangs'));
    }

    public function create()
    {
        $barangs = Barang::all();
        $barang = $barangs;
        return view('peminjaman.create', compact('barang', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'nullable|integer|min:1',
            'jumlah' => 'nullable|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $jumlah = $request->jumlah_pinjam ?? $request->jumlah ?? 1;

        if ($barang->stok < $jumlah) {
            return back()->with('error', 'Stok tidak cukup');
        }

        Peminjaman::create([
            'barang_id' => $request->barang_id,
            'user_id' => auth()->id(),
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah_pinjam' => $jumlah,
            'jumlah' => $jumlah,
            'status' => 'Menunggu',
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjamans = $peminjaman;
        return view('peminjaman.show', compact('peminjaman', 'peminjamans'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $barangs = Barang::all();
        $barang = $barangs;
        return view('peminjaman.edit', compact('peminjaman', 'barang', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $peminjaman->update($request->only(['barang_id', 'tanggal_pinjam', 'tanggal_kembali', 'jumlah_pinjam', 'jumlah', 'status', 'keterangan']));
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman diupdate');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman dihapus');
    }
}
