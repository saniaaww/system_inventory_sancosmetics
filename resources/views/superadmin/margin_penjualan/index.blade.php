@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">📊 Data Margin Penjualan</h2>

    <div class="mb-4 text-right">
        <a href="{{ route('margin_penjualan.create') }}"
           class="bg-gradient-to-r from-green-400 to-green-600 text-white px-4 py-2 rounded-lg shadow hover:shadow-md hover:from-green-500 hover:to-green-700 transition">
           ➕ Tambah Margin
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-sky-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Persen</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Dibuat Oleh</th>
                    <th class="px-4 py-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($margins as $d)
                <tr>
                    <td class="px-4 py-2 border">{{ $d->idmargin_penjualan }}</td>
                    <td class="px-4 py-2 border">{{ $d->persen }}%</td>
                    <td class="px-4 py-2 border">
                        {{ $d->status ? 'Aktif' : 'Nonaktif' }}
                    </td>
                    <td class="px-4 py-2 border">{{ $d->user->username ?? '-' }}</td>
                    <td class="px-4 py-2 border text-center">
                        <a href="{{ route('margin_penjualan.edit', $d->idmargin_penjualan) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('margin_penjualan.destroy', $d->idmargin_penjualan) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline ml-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

        </table>
    </div>
</div>
@endsection
