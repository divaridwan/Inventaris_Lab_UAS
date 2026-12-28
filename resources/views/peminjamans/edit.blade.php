@extends('layouts.app')
@section('content')

<style>
  .box { max-width: 560px; margin: 30px auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.1); font-family: sans-serif; }
  .box h2 { margin: 0 0 20px; font-size: 22px; }
  .box label { font-weight: 600; font-size: 14px; display: block; margin-bottom: 6px; }
  .box input, .box select { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 8px; margin-bottom: 16px; font-size: 14px; box-sizing: border-box; }
  .row { display: flex; gap: 12px; }
  .row > div { flex: 1; }
  .btn { background: #4f46e5; color: #fff; border: none; padding: 11px 22px; border-radius: 8px; cursor: pointer; font-weight: 600; }
  .back { margin-left: 10px; color: #555; text-decoration: none; font-size: 14px; }
</style>

<div class="box">
  <h2>Edit Peminjaman</h2>

  <form action="{{ route('peminjamans.update', $peminjaman->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Barang</label>
    <select name="barang_id" required>
      @foreach($barangs as $b)
        <option value="{{ $b->id }}" {{ $peminjaman->barang_id == $b->id ? 'selected' : '' }}>
          {{ $b->nama_barang ?? $b->nama }} - Stok: {{ $b->jumlah ?? $b->stok }}
        </option>
      @endforeach
    </select>

    <label>Nama Peminjam</label>
    <input type="text" name="nama_peminjam" value="{{ $peminjaman->nama_peminjam ?? $peminjaman->nama }}" required>

    <div class="row">
      <div>
        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" required>
      </div>
      <div>
        <label>Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" required>
      </div>
    </div>

    <div class="row">
      <div>
        <label>Jumlah</label>
        <input type="number" name="jumlah" value="{{ $peminjaman->jumlah }}" min="1" required>
      </div>
      <div>
        <label>Status</label>
        <select name="status" required>
          <option value="Dipinjam" {{ $peminjaman->status == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
          <option value="Dikembalikan" {{ $peminjaman->status == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
        </select>
      </div>
    </div>

    <button type="submit" class="btn">Update</button>
    <a href="{{ route('peminjamans.index') }}" class="back">Kembali</a>
  </form>
</div>

@endsection