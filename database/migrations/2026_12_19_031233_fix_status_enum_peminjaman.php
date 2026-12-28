<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Skip di SQLite (Railway) karena MODIFY cuma buat MySQL
        if (config('database.default') === 'sqlite') {
            // Kalau kolom status belum ada, buatkan yang aman buat SQLite
            if (!Schema::hasColumn('peminjaman', 'status')) {
                Schema::table('peminjaman', function (Blueprint $table) {
                    $table->string('status')->default('Dipinjam');
                });
            }
            return;
        }

        // Yang lama, cuma jalan di MySQL (XAMPP)
        DB::statement("ALTER TABLE peminjaman MODIFY status ENUM('Dipinjam','Dikembalikan','Terlambat') DEFAULT 'Dipinjam'");
    }

    public function down(): void
    {
        //
    }
};