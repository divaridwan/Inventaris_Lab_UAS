<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'barang_id',
        'peminjam_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'denda',
        'lokasi_id',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function peminjam()
    {
        return $this->belongsTo(User::class, 'peminjam_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }
}