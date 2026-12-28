<?php
namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::latest()->get();
        $lokasi = $lokasis;
        return view('lokasis.index', compact('lokasis', 'lokasi'));
    }

    public function create()
    {
        return view('lokasis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'nullable|string|max:255',
            'gedung' => 'nullable|string|max:255',
            'lantai' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Lokasi::create([
            'kode' => $request->kode,
            'nama_ruang' => $request->nama_ruang ?? $request->nama_lokasi ?? $request->nama,
            'gedung' => $request->gedung,
            'lantai' => $request->lantai,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('lokasis.index')->with('success', 'Lokasi berhasil ditambah');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasis.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $lokasi->update([
            'kode' => $request->kode,
            'nama_ruang' => $request->nama_ruang ?? $request->nama_lokasi ?? $request->nama,
            'gedung' => $request->gedung,
            'lantai' => $request->lantai,
            'keterangan' => $request->keterangan,
        ]);
        return redirect()->route('lokasis.index')->with('success', 'Lokasi diupdate');
    }

    public function destroy(Lokasi $lokasi)
    {
        $lokasi->delete();
        return redirect()->route('lokasis.index')->with('success', 'Lokasi dihapus');
    }

    public function show(Lokasi $lokasi)
    {
        return view('lokasis.show', compact('lokasi'));
    }
}
