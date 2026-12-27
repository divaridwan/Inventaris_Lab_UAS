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
        return view('lokasi.index', compact('lokasis', 'lokasi'));
    }

    public function create()
    {
        return view('lokasi.create');
    }

    public function store(Request $request)
    {
        $nama = $request->nama_ruang ?? $request->nama_lokasi ?? $request->nama;
        $request->merge(['nama_ruang' => $nama, 'nama' => $nama, 'nama_lokasi' => $nama]);

        $request->validate([
            'nama_ruang' => 'required|string|max:255',
        ]);

        Lokasi::create($request->all());
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil ditambah');
    }

    public function edit(Lokasi $lokasi)
    {
        return view('lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $nama = $request->nama_ruang ?? $request->nama_lokasi ?? $request->nama ?? $lokasi->nama_ruang;
        $request->merge(['nama_ruang' => $nama, 'nama' => $nama, 'nama_lokasi' => $nama]);
        $lokasi->update($request->all());
        return redirect()->route('lokasi.index')->with('success', 'Lokasi diupdate');
    }

    public function destroy(Lokasi $lokasi)
    {
        $lokasi->delete();
        return redirect()->route('lokasi.index')->with('success', 'Lokasi dihapus');
    }

    public function show(Lokasi $lokasi)
    {
        return view('lokasi.show', compact('lokasi'));
    }
}
