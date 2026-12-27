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
            'nama_peminjam' => 'required|string|max:100',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required',
        ], [
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam.',
            'barang_id.required' => 'Pilih barang dulu!',
            'nama_peminjam.required' => 'Nama peminjam wajib diisi!',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // CEK STOK - PAKAI KOLOM jumlah, BUKAN stok
        if ($request->jumlah > $barang->jumlah) {
            return back()->withErrors([
                'jumlah' => 'Stok tidak cukup! Sisa stok ' . $barang->nama . ' hanya ' . $barang->jumlah
            ])->withInput();
        }

        Peminjaman::create([
            'barang_id' => $request->barang_id,
            'nama_peminjam' => $request->nama_peminjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah' => $request->jumlah,
            'status' => $request->status,
        ]);

        // KURANGI JUMLAH BARANG
        $barang->decrement('jumlah', $request->jumlah);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil disimpan!');
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'barangs'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update($request->all());
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diubah!');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        // Kembalikan stok saat dihapus
        $barang = Barang::find($peminjaman->barang_id);
        if ($barang) {
            $barang->increment('jumlah', $peminjaman->jumlah);
        }
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus!');
    }
}