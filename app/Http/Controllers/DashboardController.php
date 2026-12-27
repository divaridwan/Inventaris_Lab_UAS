<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalBarang' => Barang::count(),
            'totalLokasi' => Lokasi::count(),
            'totalKategori' => Kategori::count(),
            'totalPeminjaman' => Peminjaman::count(),
        ]);
    }
}
