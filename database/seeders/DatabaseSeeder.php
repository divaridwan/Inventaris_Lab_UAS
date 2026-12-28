<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@lab.com'],
            ['name' => 'Admin Lab', 'password' => Hash::make('password')]
        );

        // KATEGORI - udah bener
        $kategori = [
            ['nama' => 'Elektronik', 'deskripsi' => 'Barang elektronik'],
            ['nama' => 'Furniture', 'deskripsi' => 'Meja kursi dll'],
            ['nama' => 'Alat Lab', 'deskripsi' => 'Alat praktikum'],
        ];
        foreach ($kategori as $k) {
            DB::table('kategoris')->updateOrInsert(['nama' => $k['nama']], $k);
        }

        // LOKASI - INI YANG DIBENERIN, pakai nama_ruang + kode
        $lokasi = [
            ['kode' => 'LAB-01', 'nama_ruang' => 'Lab Komputer 1', 'gedung' => 'Gedung A', 'lantai' => '1', 'keterangan' => 'Lab Komputer 1'],
            ['kode' => 'LAB-02', 'nama_ruang' => 'Lab Komputer 2', 'gedung' => 'Gedung A', 'lantai' => '2', 'keterangan' => 'Lab Komputer 2'],
            ['kode' => 'GUDANG', 'nama_ruang' => 'Gudang', 'gedung' => 'Gedung B', 'lantai' => '1', 'keterangan' => 'Gudang penyimpanan'],
        ];
        foreach ($lokasi as $l) {
            DB::table('lokasis')->updateOrInsert(['kode' => $l['kode']], $l);
        }

        // BARANG
        $barang = [
            ['kode_barang' => 'BRG-001', 'nama' => 'Laptop Asus ROG', 'kategori_id' => 1, 'lokasi_id' => 1, 'jumlah' => 5, 'kondisi' => 'baik', 'foto' => null, 'deskripsi' => 'Laptop untuk praktikum'],
            ['kode_barang' => 'BRG-002', 'nama' => 'Meja Praktikum', 'kategori_id' => 2, 'lokasi_id' => 1, 'jumlah' => 10, 'kondisi' => 'baik', 'foto' => null, 'deskripsi' => 'Meja lab'],
            ['kode_barang' => 'BRG-003', 'nama' => 'Multimeter', 'kategori_id' => 3, 'lokasi_id' => 2, 'jumlah' => 3, 'kondisi' => 'rusak_ringan', 'foto' => null, 'deskripsi' => 'Alat ukur'],
        ];
        foreach ($barang as $b) {
            DB::table('barangs')->updateOrInsert(['kode_barang' => $b['kode_barang']], $b);
        }
    }
}
