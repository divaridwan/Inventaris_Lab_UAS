<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalBarang' => Barang::count(),
            'totalLokasi' => Lokasi::count(),
        ]);
    }
}
