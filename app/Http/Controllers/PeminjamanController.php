<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['barang','user'])->latest()->get();
        $barangs = Barang::all();
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['data' => $peminjaman]);
        }
        return view('peminjaman.index', compact('peminjaman','barangs'));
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
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah' => 'nullable|integer|min:1',
            'jumlah_pinjam' => 'nullable|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $jumlah = $request->jumlah_pinjam ?? $request->jumlah ?? 1;
        $barang = Barang::findOrFail($request->barang_id);

        if ($jumlah > $barang->jumlah) {
            return $this->respon(null, 'Stok tidak cukup!', 422);
        }

        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah' => $jumlah,
            'jumlah_pinjam' => $jumlah,
            'keterangan' => $request->keterangan,
            'status' => 'Menunggu',
        ]);

        return $this->respon($peminjaman, 'Peminjaman berhasil diajukan, menunggu persetujuan!', 201);
    }

    public function approve(Peminjaman $peminjaman)
    {
        // CUMA ADMIN YANG BOLEH - U05 di UAS
        if (auth()->user()->role !== 'admin') {
            return $this->respon($peminjaman, 'Hanya admin yang boleh menyetujui!', 403);
        }
        if ($peminjaman->status !== 'Menunggu') {
            return $this->respon($peminjaman, 'Peminjaman sudah diproses!', 422);
        }
        $barang = $peminjaman->barang;
        if ($barang->jumlah < $peminjaman->jumlah_pinjam) {
            return $this->respon($peminjaman, 'Stok tidak cukup!', 422);
        }
        $barang->decrement('jumlah', $peminjaman->jumlah_pinjam);
        $peminjaman->update(['status' => 'Disetujui']);
        return $this->respon($peminjaman, 'Peminjaman disetujui!');
    }

    public function tolak(Peminjaman $peminjaman)
    {
        // CUMA ADMIN YANG BOLEH
        if (auth()->user()->role !== 'admin') {
            return $this->respon($peminjaman, 'Hanya admin yang boleh menolak!', 403);
        }
        if ($peminjaman->status !== 'Menunggu') {
            return $this->respon($peminjaman, 'Peminjaman sudah diproses!', 422);
        }
        $peminjaman->update(['status' => 'Ditolak']);
        return $this->respon($peminjaman, 'Peminjaman ditolak!');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        // CUMA ADMIN YANG BOLEH
        if (auth()->user()->role !== 'admin') {
            return $this->respon($peminjaman, 'Hanya admin yang boleh memproses pengembalian!', 403);
        }
        if ($peminjaman->status !== 'Disetujui') {
            return $this->respon($peminjaman, 'Hanya peminjaman yang Disetujui yang bisa dikembalikan!', 422);
        }
        $peminjaman->barang->increment('jumlah', $peminjaman->jumlah_pinjam);
        $peminjaman->update(['status' => 'Selesai']);
        return $this->respon($peminjaman, 'Barang dikembalikan, stok pulih!');
    }

    private function respon($peminjaman, $pesan, $code = 200)
    {
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['message' => $pesan, 'data' => $peminjaman], $code);
        }
        return redirect()->route('peminjaman.index')->with('success', $pesan);
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['barang','user']);
        if (request()->expectsJson() || request()->wantsJson()) {
            return response()->json(['data' => $peminjaman]);
        }
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman','barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:Menunggu,Disetujui,Ditolak,Selesai',
            'keterangan' => 'nullable|string',
        ]);
        $peminjaman->update([
            'barang_id' => $request->barang_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'jumlah' => $request->jumlah,
            'jumlah_pinjam' => $request->jumlah,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman diupdate!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman dihapus!');
    }
}