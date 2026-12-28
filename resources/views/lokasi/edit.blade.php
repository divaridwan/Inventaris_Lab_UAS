<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Lokasi</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('lokasis.update', $lokasi->id) }}" method="POST">
                        @csrf @method('PUT')
                        <label class="block mb-2">Nama Lokasi</label>
                        <input type="text" name="nama_ruang" value="{{ old('nama_ruang', $lokasi->nama_ruang) }}" class="w-full border rounded px-3 py-2 mb-4" required>

                        <label class="block mb-2">Kode</label>
                        <input type="text" name="kode" value="{{ old('kode', $lokasi->kode) }}" class="w-full border rounded px-3 py-2 mb-4" required>

                        <label class="block mb-2">Gedung</label>
                        <input type="text" name="gedung" value="{{ old('gedung', $lokasi->gedung) }}" class="w-full border rounded px-3 py-2 mb-4">

                        <label class="block mb-2">Lantai</label>
                        <input type="text" name="lantai" value="{{ old('lantai', $lokasi->lantai) }}" class="w-full border rounded px-3 py-2 mb-4">

                        <label class="block mb-2">Keterangan</label>
                        <textarea name="keterangan" class="w-full border rounded px-3 py-2 mb-4">{{ old('keterangan', $lokasi->keterangan) }}</textarea>

                        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Perubahan</button>
                        <a href="{{ route('lokasis.index') }}" class="ml-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
