<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['barang', 'peminjam'])->latest()->get();
        return view('peminjamans.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('peminjamans.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jumlah > $barang->jumlah) {
            return back()->withInput()->with('error', 'Stok tidak cukup! Sisa stok: ' . $barang->jumlah);
        }

        Peminjaman::create([
            'barang_id' => $request->barang_id,
            'user_id' => auth()->id(),
            'jumlah_pinjam' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $request->status ?? 'Dipinjam',
        ]);

        $barang->jumlah -= $request->jumlah;
        $barang->save();

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil disimpan!');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $barangs = Barang::all();
        return view('peminjamans.edit', compact('peminjaman', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|string',
        ]);

        $statusLama = $peminjaman->status;
        $statusBaru = $request->status;
        $barang = Barang::findOrFail($request->barang_id);

        // Baru dikembalikan -> stok balik
        if ($statusLama == 'Dipinjam' && $statusBaru == 'Dikembalikan') {
            $barang->jumlah += $peminjaman->jumlah_pinjam;
            $barang->save();
        }

        // Dikembalikan dibatalkan, dipinjam lagi -> stok kurang lagi
        if ($statusLama == 'Dikembalikan' && $statusBaru == 'Dipinjam') {
            $barang->jumlah -= $request->jumlah;
            $barang->save();
        }

        $peminjaman->update([
            'barang_id' => $request->barang_id,
            'jumlah_pinjam' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $statusBaru,
        ]);

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil diupdate!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Kalau yang dihapus masih Dipinjam, stok balik
        if ($peminjaman->status == 'Dipinjam') {
            $barang = $peminjaman->barang;
            if ($barang) {
                $barang->jumlah += $peminjaman->jumlah_pinjam;
                $barang->save();
            }
        }

        $peminjaman->delete();

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil dihapus!');
    }
}