<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. KATEGORI - isi semua kolom string dengan Elektronik
        if (DB::table('kategoris')->count() == 0) {
            $data = [];
            foreach (Schema::getColumnListing('kategoris') as $col) {
                if (in_array($col, ['id', 'created_at', 'updated_at'])) continue;
                if ($col == 'kode') $data[$col] = 'KAT-01';
                else $data[$col] = 'Elektronik';
            }
            $kategoriId = DB::table('kategoris')->insertGetId($data);
        } else {
            $kategoriId = DB::table('kategoris')->first()->id;
        }

        // 2. LOKASI - isi semua kolom, termasuk nama_ruang
        if (DB::table('lokasis')->count() == 0) {
            $data = [];
            foreach (Schema::getColumnListing('lokasis') as $col) {
                if (in_array($col, ['id', 'created_at', 'updated_at'])) continue;
                if ($col == 'kode') $data[$col] = 'LOK-01';
                else $data[$col] = 'Lab-01';
            }
            $lokasiId = DB::table('lokasis')->insertGetId($data);
        } else {
            $lokasiId = DB::table('lokasis')->first()->id;
        }

        // 3. BARANG
        if (DB::table('barangs')->count() == 0) {
            $data = [];
            foreach (Schema::getColumnListing('barangs') as $col) {
                if (in_array($col, ['id', 'created_at', 'updated_at'])) continue;
                if ($col == 'kode') $data[$col] = 'BRG-01';
                elseif ($col == 'nama') $data[$col] = 'Laptop';
                elseif ($col == 'kategori_id') $data[$col] = $kategoriId;
                elseif ($col == 'lokasi_id') $data[$col] = $lokasiId;
                elseif ($col == 'jumlah' || $col == 'stok') $data[$col] = 5;
                elseif ($col == 'kondisi') $data[$col] = 'Baik';
                elseif ($col == 'tahun') $data[$col] = 2026;
                else $data[$col] = 'Lab-01';
            }
            DB::table('barangs')->insert($data);
        }
    }
}