@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h2 class="text-2xl font-bold mb-4">⚖️ Data Satuan</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('satuan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow mb-4 inline-block">
        + Tambah Satuan
    </a>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white shadow-md rounded">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">Nama Satuan</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($satuan as $s)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $s->nama_satuan }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs rounded {{ $s->status ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $s->status ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        <a href="{{ route('satuan.edit', $s->idsatuan) }}" class="text-blue-600 hover:underline mr-2">Edit</a>
                        <form action="{{ route('satuan.destroy', $s->idsatuan) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus satuan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
