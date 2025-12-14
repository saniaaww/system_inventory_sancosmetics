@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="max-w-xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">✏️ Edit Barang</h2>

    <form action="{{ route('barang.update', $barang->idbarang) }}" method="POST" class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
        @csrf @method('PUT')

        <div class="mb-4">
            <label for="nama" class="block font-semibold text-gray-700 mb-1">Nama Barang</label>
            <input type="text" name="nama" id="nama" value="{{ $barang->nama }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="harga" class="block font-semibold text-gray-700 mb-1">Harga</label>
            <input type="number" name="harga" id="harga" value="{{ $barang->harga }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="idsatuan" class="block font-semibold text-gray-700 mb-1">Satuan</label>
            <select name="idsatuan" id="idsatuan" class="w-full border border-gray-300 rounded px-3 py-2" required>
                @foreach($satuan as $s)
                    <option value="{{ $s->idsatuan }}" {{ $barang->idsatuan == $s->idsatuan ? 'selected' : '' }}>
                        {{ $s->nama_satuan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="jenis" class="block font-semibold text-gray-700 mb-1">Jenis</label>
            <select name="jenis" id="jenis" class="w-full border border-gray-300 rounded px-3 py-2" required>
                <option value="M" {{ $barang->jenis == 'M' ? 'selected' : '' }}>Masuk</option>
                <option value="K" {{ $barang->jenis == 'K' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>

        <div class="mb-6">
            <label for="status" class="block font-semibold text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full border border-gray-300 rounded px-3 py-2" required>
                <option value="1" {{ $barang->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $barang->status == 0 ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded shadow">
                Update Barang
            </button>
        </div>
    </form>
</div>
@endsection