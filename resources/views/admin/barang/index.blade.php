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

    <!-- FILTER -->
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div>
            <label class="text-sm text-gray-600">Nama Barang</label>
            <input type="text" name="nama" value="{{ request('nama') }}"
                   class="w-full border px-3 py-2 rounded" placeholder="Cari nama...">
        </div>

        <div>
            <label class="text-sm text-gray-600">Jenis</label>
            <select name="jenis" class="w-full border px-3 py-2 rounded">
                <option value="">Semua</option>
                <option value="M" {{ request('jenis') == 'M' ? 'selected' : '' }}>Masuk</option>
                <option value="K" {{ request('jenis') == 'K' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>

        <div>
            <label class="text-sm text-gray-600">Status</label>
            <select name="status" class="w-full border px-3 py-2 rounded">
                <option value="">Semua</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="flex items-end">
            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
                Filter
            </button>
        </div>

    </form>

    <!-- TABEL -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow rounded">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Harga</th>
                    <th class="px-4 py-2 text-left">Satuan</th>
                    <th class="px-4 py-2 text-left">Jenis</th>
                    <th class="px-4 py-2 text-left">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barang as $b)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 font-medium">{{ $b->nama }}</td>
                    <td class="px-4 py-2">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-2">{{ $b->satuan->nama_satuan ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $b->jenis == 'M' ? 'Masuk' : 'Keluar' }}</td>

                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded text-xs
                            {{ $b->status == 1 ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $b->status == 1 ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">
                        Tidak ada data.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
