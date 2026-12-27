@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: 20px auto;">
    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2 style="font-size: 20px; font-weight: bold; margin-bottom: 5px;">Tambah Peminjaman</h2>
        <p style="color: #666; font-size: 13px; margin-bottom: 20px;">Masukkan detail peminjaman barang.</p>

        {{-- PESAN ERROR UTAMA - BIAR KELIHATAN --}}
        @if($errors->any())
            <div style="background: #ffe0e0; color: #c00; padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                <strong>Gagal Simpan:</strong> {{ $errors->first() }}
            </div>
        @endif

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <label>Barang</label>
            <select name="barang_id" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:5px;">
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $b)
                    <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama }} - Stok: {{ $b->stok }}
                    </option>
                @endforeach
            </select>
            @error('barang_id') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror
            <br><br>

            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam') }}" placeholder="Masukkan nama peminjam"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:5px;">
            @error('nama_peminjam') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror
            <br><br>

            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:5px;">
            @error('tanggal_pinjam') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror
            <br><br>

            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:5px;">
            @error('tanggal_kembali') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror
            <br><br>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1"
                style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:5px;">
            @error('jumlah') <p style="color:red; font-size:13px;">{{ $message }}</p> @enderror
            <br><br>

            <label>Status</label>
            <select name="status" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px; margin-bottom:15px;">
                <option value="Dipinjam" {{ old('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="Dikembalikan" {{ old('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>

            <div style="display:flex; gap:10px;">
                <a href="{{ route('peminjaman.index') }}" style="flex:1; text-align:center; padding:12px; background:#f1f1f1; border-radius:8px; text-decoration:none; color:#333;">Batal</a>
                <button type="submit" style="flex:1; padding:12px; background:#2563eb; color:white; border:none; border-radius:8px; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection