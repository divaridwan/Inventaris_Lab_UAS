<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('barang')->latest()->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        return view('peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'nama_peminjam' => 'nullable|string',
            'nama' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // CEK STOK - pakai kolom jumlah
        if ($request->jumlah > $barang->jumlah) {
            return back()
                ->withInput()
                ->with('error', 'Stok tidak cukup! Sisa stok ' . $barang->nama . ' hanya ' . $barang->jumlah);
        }

        Peminjaman::create([
            'barang_id' => $request->barang_id,
            'user_id' => auth()->id() ?? 1,
            'nama_peminjam' => $request->nama_peminjam ?? $request->nama ?? 'Tanpa Nama',
            'jumlah_pinjam' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam',
        ]);

        // Kurangi stok
        $barang->decrement('jumlah', $request->jumlah);

        return redirect()->route('peminjamans.index')
            ->with('success', 'Peminjaman berhasil disimpan!');
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        // Tombol Kembalikan
        if ($peminjaman->status == 'Dipinjam') {
            $peminjaman->update(['status' => 'Dikembalikan']);
            $peminjaman->barang->increment('jumlah', $peminjaman->jumlah);
        }
        return back()->with('success', 'Barang berhasil dikembalikan!');
    }
}