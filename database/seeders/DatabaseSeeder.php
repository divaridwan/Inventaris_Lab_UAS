<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. KATEGORI
        if (Kategori::count() == 0) {
            if (Schema::hasColumn('kategoris', 'nama')) {
                $kategori = Kategori::create(['nama' => 'Elektronik']);
            } else {
                $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);
            }
        } else {
            $kategori = Kategori::first();
        }

        // 2. LOKASI
        if (Lokasi::count() == 0) {
            if (Schema::hasColumn('lokasis', 'nama')) {
                $lokasi = Lokasi::create(['nama' => 'Lab-01']);
            } else {
                $lokasi = Lokasi::create(['nama_lokasi' => 'Lab-01']);
            }
        } else {
            $lokasi = Lokasi::first();
        }

        // 3. BARANG - cuma pakai kolom jumlah, TANPA stok
        if (Barang::count() == 0) {
            Barang::create([
                'kode' => 'BRG-01',
                'nama' => 'Laptop',
                'kategori_id' => $kategori->id,
                'lokasi_id' => $lokasi->id,
                'jumlah' => 5,
                'kondisi' => 'Baik',
                'tahun' => 2026,
            ]);
        }
    }
}