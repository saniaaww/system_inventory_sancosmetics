@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">📦 Daftar Barang</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            🎉 {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('barang.create') }}" 
   class="bg-pink-100 hover:bg-pink-200 text-pink-700 font-semibold px-4 py-2 rounded border border-pink-400 shadow mb-4 inline-block">
    + Tambah Barang
    </a>



    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Harga</th>
                    <th class="px-4 py-2 text-left">Satuan</th>
                    <th class="px-4 py-2 text-left">Jenis</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $barang)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-medium">{{ $barang->nama }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-2">{{ $barang->satuan->nama_satuan ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $barang->jenis == 'M' ? 'Masuk' : 'Keluar' }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded text-xs {{ $barang->status ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $barang->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('barang.edit', $barang->idbarang) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                        <form action="{{ route('barang.destroy', $barang->idbarang) }}" method="POST" onsubmit="return confirm('Yakin hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection