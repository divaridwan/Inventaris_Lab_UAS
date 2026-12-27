<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Barang</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf
                        <label class="block mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" class="w-full border rounded px-3 py-2 mb-4" placeholder="Laptop" required>

                        <label class="block mb-2">Kode Barang</label>
                        <input type="text" name="kode" value="{{ old('kode') }}" class="w-full border rounded px-3 py-2 mb-4" placeholder="BRG-001" required>

                        <label class="block mb-2">Kategori</label>
                        <select name="kategori" class="w-full border rounded px-3 py-2 mb-4">
                            <option value="">Pilih Kategori</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Furniture">Furniture</option>
                            <option value="Alat Tulis">Alat Tulis</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>

                        <label class="block mb-2">Lokasi</label>
                        <select name="lokasi_id" class="w-full border rounded px-3 py-2 mb-4">
                            <option value="">Pilih Lokasi</option>
                            @foreach($lokasis ?? [] as $l)
                                <option value="{{ $l->id }}">{{ $l->nama_ruang ?? $l->nama ?? $l->nama_lokasi }} - {{ $l->kode }}</option>
                            @endforeach
                        </select>

                        <label class="block mb-2">Jumlah / Stok</label>
                        <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" class="w-full border rounded px-3 py-2 mb-4" min="1">

                        <label class="block mb-2">Kondisi</label>
                        <select name="kondisi" class="w-full border rounded px-3 py-2 mb-4">
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>

                        <label class="block mb-2">Keterangan</label>
                        <textarea name="keterangan" class="w-full border rounded px-3 py-2 mb-4">{{ old('keterangan') }}</textarea>

                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                        <a href="{{ route('barang.index') }}" class="ml-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
