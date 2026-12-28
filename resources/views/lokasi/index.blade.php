<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Lokasi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
                    @endif

                    <a href="{{ route('lokasis.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded inline-block mb-4">Tambah Lokasi</a>

                    <table class="w-full border">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-4 py-2 text-left">Nama</th>
                                <th class="border px-4 py-2 text-left">Kode</th>
                                <th class="border px-4 py-2 text-left">Gedung</th>
                                <th class="border px-4 py-2 text-left">Lantai</th>
                                <th class="border px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lokasis as $l)
                            <tr>
                                <td class="border px-4 py-2">{{ $l->nama_ruang ?? $l->nama ?? $l->nama_lokasi }}</td>
                                <td class="border px-4 py-2">{{ $l->kode }}</td>
                                <td class="border px-4 py-2">{{ $l->gedung }}</td>
                                <td class="border px-4 py-2">{{ $l->lantai }}</td>
                                <td class="border px-4 py-2 flex gap-2">
                                    <a href="{{ route('lokasis.edit', $l->id) }}" class="bg-pink-300 px-3 py-1 rounded">Edit</a>
                                    <form action="{{ route('lokasis.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="bg-blue-400 text-white px-3 py-1 rounded">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="border px-4 py-4 text-center">Belum ada lokasi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
