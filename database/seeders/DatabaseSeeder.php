<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    // Cari kolom yang namanya mirip, biar nggak salah lagi
    private function pickColumn($table, $candidates)
    {
        $cols = Schema::getColumnListing($table);
        foreach ($candidates as $c) {
            if (in_array($c, $cols)) return $c;
        }
        return $cols[1] ?? $cols[0] ?? 'nama';
    }

    public function run(): void
    {
        // 1. KATEGORI - auto detek
        if (Kategori::count() == 0) {
            $col = $this->pickColumn('kategoris', ['nama', 'nama_kategori', 'kategori']);
            $kategori = Kategori::create([$col => 'Elektronik']);
        } else {
            $kategori = Kategori::first();
        }

        // 2. LOKASI - auto detek
        if (Lokasi::count() == 0) {
            $col = $this->pickColumn('lokasis', ['nama', 'nama_lokasi', 'lokasi', 'nama_ruangan', 'ruangan']);
            $lokasi = Lokasi::create([$col => 'Lab-01']);
        } else {
            $lokasi = Lokasi::first();
        }

        // 3. BARANG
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