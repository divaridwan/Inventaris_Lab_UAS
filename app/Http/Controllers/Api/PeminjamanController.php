<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        return response()->json(Peminjaman::with(['barang','user'])->latest()->get());
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['barang','user'])->find($id);
        if (!$peminjaman) {
            return response()->json(['message' => 'Peminjaman tidak ditemukan'], 404);
        }
        return response()->json($peminjaman);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_pinjam' => 'nullable|integer|min:1',
            'jumlah' => 'nullable|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
        ]);

        $jumlah = $validated['jumlah_pinjam'] ?? $validated['jumlah'] ?? 1;
        $barang = Barang::findOrFail($validated['barang_id']);

        if ($barang->jumlah < $jumlah) {
            return response()->json(['message' => 'Stok tidak cukup! Sisa: ' . $barang->jumlah], 422);
        }

        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'barang_id' => $validated['barang_id'],
            'jumlah' => $jumlah,
            'jumlah_pinjam' => $jumlah,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => 'Menunggu',
        ]);

        return response()->json(['message' => 'Peminjaman berhasil diajukan, menunggu persetujuan!', 'data' => $peminjaman], 201);
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string',
            'status' => 'nullable|in:Menunggu,Disetujui,Ditolak,Selesai',
        ]);
        $peminjaman->update($validated);
        return response()->json(['message' => 'Peminjaman diupdate!', 'data' => $peminjaman]);
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();
        return response()->json(['message' => 'Peminjaman dihapus!']);
    }

    public function approve($id)
    {
        // BOLEH ADMIN & PETUGAS
        if (!in_array(auth()->user()->role, ['admin','petugas'])) {
            return response()->json(['message' => 'Hanya admin / petugas yang boleh menyetujui!'], 403);
        }
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'Menunggu') {
            return response()->json(['message' => 'Peminjaman sudah diproses!'], 422);
        }
        if ($peminjaman->barang->jumlah < $peminjaman->jumlah_pinjam) {
            return response()->json(['message' => 'Stok tidak cukup!'], 422);
        }
        $peminjaman->barang->decrement('jumlah', $peminjaman->jumlah_pinjam);
        $peminjaman->update(['status' => 'Disetujui']);
        return response()->json(['message' => 'Peminjaman disetujui!', 'data' => $peminjaman]);
    }

    public function tolak($id)
    {
        if (!in_array(auth()->user()->role, ['admin','petugas'])) {
            return response()->json(['message' => 'Hanya admin / petugas yang boleh menolak!'], 403);
        }
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'Menunggu') {
            return response()->json(['message' => 'Peminjaman sudah diproses!'], 422);
        }
        $peminjaman->update(['status' => 'Ditolak']);
        return response()->json(['message' => 'Peminjaman ditolak!', 'data' => $peminjaman]);
    }

    public function kembalikan($id)
    {
        if (!in_array(auth()->user()->role, ['admin','petugas'])) {
            return response()->json(['message' => 'Hanya admin / petugas yang boleh memproses pengembalian!'], 403);
        }
        $peminjaman = Peminjaman::findOrFail($id);
        if ($peminjaman->status !== 'Disetujui') {
            return response()->json(['message' => 'Hanya peminjaman Disetujui yang bisa dikembalikan!'], 422);
        }
        $peminjaman->barang->increment('jumlah', $peminjaman->jumlah_pinjam);
        $peminjaman->update(['status' => 'Selesai']);
        return response()->json(['message' => 'Barang dikembalikan, stok pulih!', 'data' => $peminjaman]);
    }
}