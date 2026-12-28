@extends('layouts.app')
@section('content')

<style>
  .wrap { max-width: 900px; margin: 30px auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.1); font-family: sans-serif; }
  .wrap h2 { margin: 0 0 5px; font-size: 22px; }
  .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
  .btn-add { background: #4f46e5; color: #fff; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }
  .alert { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th { text-align: left; background: #f8fafc; padding: 12px; border-bottom: 2px solid #e2e8f0; }
  td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
  .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  .pinjam { background: #fef9c3; color: #854d0e; }
  .kembali { background: #dcfce7; color: #166534; }
  .btn-edit { background: #f59e0b; color: #fff; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; }
  .btn-del { background: #ef4444; color: #fff; padding: 6px 12px; border-radius: 6px; border: none; cursor: pointer; font-size: 13px; }
  .aksi { display: flex; gap: 6px; }
</style>

<div class="wrap">
  <div class="top">
    <h2>Daftar Peminjaman</h2>
    <a href="{{ route('peminjamans.create') }}" class="btn-add">+ Tambah Peminjaman</a>
  </div>

  @if(session('success'))
    <div class="alert">{{ session('success') }}</div>
  @endif

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama</th>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($peminjamans as $index => $peminjaman)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $peminjaman->nama_peminjam ?? $peminjaman->nama }}</td>
        <td>{{ $peminjaman->barang->nama_barang ?? $peminjaman->barang->nama ?? '-' }}</td>
        <td>{{ $peminjaman->jumlah }}</td>
        <td>{{ $peminjaman->tanggal_pinjam }}</td>
        <td>{{ $peminjaman->tanggal_kembali }}</td>
        <td>
          <span class="badge {{ $peminjaman->status == 'Dipinjam' ? 'pinjam' : 'kembali' }}">
            {{ $peminjaman->status }}
          </span>
        </td>
        <td>
          <div class="aksi">
            <a href="{{ route('peminjamans.edit', $peminjaman->id) }}" class="btn-edit">Edit</a>
            <form action="{{ route('peminjamans.destroy', $peminjaman->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-del">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center; padding: 20px;">Belum ada data peminjaman</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection