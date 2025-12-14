@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6 text-pink-800">➕ Tambah Barang Baru</h2>

    <form action="{{ route('barang.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
        @csrf

        <div class="mb-4">
            <label for="nama" class="block font-semibold text-gray-700 mb-1">Nama Barang</label>
            <input type="text" name="nama" id="nama" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400" required>
        </div>

        <div class="mb-4">
            <label for="harga" class="block font-semibold text-gray-700 mb-1">Harga</label>
            <input type="number" name="harga" id="harga" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400" required>
        </div>

        <div class="mb-4">
            <label for="idsatuan" class="block font-semibold text-gray-700 mb-1">Satuan</label>
            <select name="idsatuan" id="idsatuan" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400" required>
                <option value="">-- Pilih Satuan --</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->idsatuan }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="jenis" class="block font-semibold text-gray-700 mb-1">Jenis</label>
            <select name="jenis" id="jenis" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400" required>
                <option value="M">Masuk</option>
                <option value="K">Keluar</option>
            </select>
        </div>

        <div class="mb-6">
            <label for="status" class="block font-semibold text-gray-700 mb-1">Status</label>
            <select name="status" id="status" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-400" required>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        <div class="flex justify-end">
            <button type="submit" 
            class="bg-pink-500 hover:bg-pink-600 text- font-semibold px-5 py-2 rounded shadow">
                💾 Simpan
            </button>
        </div>
    </form>
</div>
@endsection