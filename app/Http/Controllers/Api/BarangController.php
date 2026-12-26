<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return response()->json(['success' => true, 'data' => $barangs]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:barangs',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'jumlah' => 'required|integer',
        ]);

        // Mapping karena di database kolomnya 'nama'
        $validated['nama'] = $validated['nama_barang'];
        unset($validated['nama_barang']);

        $barang = Barang::create($validated);
        return response()->json(['success' => true, 'message' => 'Barang berhasil ditambahkan', 'data' => $barang], 201);
    }

    public function show($id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }
        return response()->json(['success' => true, 'data' => $barang]);
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $id,
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'jumlah' => 'required|integer',
        ]);

        $validated['nama'] = $validated['nama_barang'];
        unset($validated['nama_barang']);

        $barang->update($validated);
        return response()->json(['success' => true, 'message' => 'Barang berhasil diupdate', 'data' => $barang]);
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return response()->json(['success' => false, 'message' => 'Barang tidak ditemukan'], 404);
        }

        $barang->delete();
        return response()->json(['success' => true, 'message' => 'Barang berhasil dihapus']);
    }
}