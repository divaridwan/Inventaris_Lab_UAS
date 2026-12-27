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
        $request->validate([
            'nama' => 'nullable|string|max:255',
            'nama_lokasi' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        // Biar dua-duanya keisi, nama dan nama_lokasi disamain
        $data['nama'] = $request->nama ?? $request->nama_lokasi;
        $data['nama_lokasi'] = $request->nama_lokasi ?? $request->nama;

        Lokasi::create($data);
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil ditambah');
    }

    public function edit(Lokasi $lokasi)
    {
        $lokasis = $lokasi;
        return view('lokasi.edit', compact('lokasi', 'lokasis'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        $data = $request->all();
        $data['nama'] = $request->nama ?? $request->nama_lokasi ?? $lokasi->nama;
        $data['nama_lokasi'] = $request->nama_lokasi ?? $request->nama ?? $lokasi->nama_lokasi;
        $lokasi->update($data);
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
