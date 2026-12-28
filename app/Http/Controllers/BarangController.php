<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
{
    $barangs = Barang::with(['kategori', 'lokasi'])
        ->when($request->search, function($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->search . '%')
              ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
        })->latest()->get();

    return view('barang.index', compact('barangs', 'barang'));
}

    public function create()
    {
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        return view('barang.create', compact('kategoris', 'lokasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'kondisi' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id,
            'lokasi_id' => $request->lokasi_id,
            'jumlah' => $request->jumlah,
            'kondisi' => strtolower($request->kondisi ?? 'baik'),
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('barangs.index')->with('success', 'Barang berhasil ditambah');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        return view('barang.edit', compact('barang', 'kategoris', 'lokasis'));
    }

    public function update(Request $request, Barang $barang)
    {
        $barang->update([
            'kode_barang' => $request->kode_barang ?? $barang->kode_barang,
            'nama' => $request->nama ?? $barang->nama,
            'kategori_id' => $request->kategori_id ?? $barang->kategori_id,
            'lokasi_id' => $request->lokasi_id ?? $barang->lokasi_id,
            'jumlah' => $request->jumlah ?? $barang->jumlah,
            'kondisi' => strtolower($request->kondisi ?? $barang->kondisi),
            'deskripsi' => $request->deskripsi ?? $barang->deskripsi,
        ]);
        return redirect()->route('barangs.index')->with('success', 'Barang diupdate');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barangs.index')->with('success', 'Barang dihapus');
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    }
}
