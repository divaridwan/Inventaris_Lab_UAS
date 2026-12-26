@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Lokasi</h3>
    <form action="{{ route('lokasi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Lokasi</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Gedung</label>
            <input type="text" name="gedung" class="form-control">
        </div>
        <div class="mb-3">
            <label>Lantai</label>
            <input type="text" name="lantai" class="form-control">
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
