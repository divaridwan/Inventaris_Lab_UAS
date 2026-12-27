<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Lokasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('lokasi.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Nama Lokasi</label>
                            <input type="text" name="nama_lokasi" value="{{ old('nama_lokasi') }}" required class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Kode</label>
                            <input type="text" name="kode" value="{{ old('kode') }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Gedung</label>
                            <input type="text" name="gedung" value="{{ old('gedung') }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Lantai</label>
                            <input type="text" name="lantai" value="{{ old('lantai') }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Kapasitas</label>
                            <input type="number" name="kapasitas" value="{{ old('kapasitas') }}" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Keterangan</label>
                            <textarea name="keterangan" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full">{{ old('keterangan') }}</textarea>
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                            <a href="{{ route('lokasi.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
