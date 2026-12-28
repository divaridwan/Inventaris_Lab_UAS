<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Daftar Peminjaman</h2>
                        <a href="{{ route('peminjamans..create') }}" style="background:#93c5fd; color:#1e3a8a; padding:8px 16px; border-radius:6px; font-weight:bold; text-decoration:none;">Tambah Peminjaman</a>
                    </div>
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3 text-left border border-gray-300">Nama</th>
                                <th class="p-3 text-left border border-gray-300">Barang</th>
                                <th class="p-3 text-left border border-gray-300">Tanggal Pinjam</th>
                                <th class="p-3 text-left border border-gray-300">Tanggal Kembali</th>
                                <th class="p-3 text-left border border-gray-300">Status</th>
                                <th class="p-3 text-center border border-gray-300">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamans as $peminjaman)
                            <tr class="border-t">
                                <td class="p-3 border border-gray-300">{{ $peminjaman->nama_peminjam }}</td>
                                <td class="p-3 border border-gray-300">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                <td class="p-3 border border-gray-300">{{ $peminjaman->tanggal_pinjam }}</td>
                                <td class="p-3 border border-gray-300">{{ $peminjaman->tanggal_kembali }}</td>
                                <td class="p-3 border border-gray-300">{{ $peminjaman->status }}</td>
                                <td class="p-3 border border-gray-300 flex gap-2 justify-center">
    <a href="{{ route('peminjamans..edit', $peminjaman->id) }}" style="background:#f9a8d4; color:#1e3a8a; padding:6px 12px; border-radius:6px;">Edit</a>

    @if($peminjaman->status == 'Menunggu')
        <form action="{{ route('peminjamans..approve', $peminjaman->id) }}" method="POST">
            @csrf
            <button type="submit" style="background:#86efac; color:#1e3a8a; padding:6px 12px; border-radius:6px;">Approve</button>
        </form>
        <form action="{{ route('peminjamans..tolak', $peminjaman->id) }}" method="POST">
            @csrf
            <button type="submit" style="background:#fca5a5; color:#1e3a8a; padding:6px 12px; border-radius:6px;">Tolak</button>
        </form>
    @endif

    @if($peminjaman->status == 'Disetujui')
        <form action="{{ route('peminjamans..kembalikan', $peminjaman->id) }}" method="POST">
            @csrf
            <button type="submit" style="background:#93c5fd; color:#1e3a8a; padding:6px 12px; border-radius:6px;">Kembalikan</button>
        </form>
    @endif

    <form action="{{ route('peminjamans..destroy', $peminjaman->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
        @csrf
        @method('DELETE')
        <button type="submit" style="background:#93c5fd; color:#1e3a8a; padding:6px 12px; border-radius:6px;">Hapus</button>
    </form>
</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>