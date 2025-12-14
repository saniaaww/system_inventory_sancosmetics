@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">➕ Tambah Margin Penjualan</h2>

    <form action="{{ route('margin_penjualan.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6">
        @csrf

        <div class="mb-4">
            <label for="persen" class="block text-gray-700 font-semibold mb-2">Persentase Margin (%)</label>
            <input type="number" step="0.01" name="persen" id="persen" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">
        </div>

        <div class="mb-4">
            <label for="status" class="block text-gray-700 font-semibold mb-2">Status</label>
            <select name="status" id="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('margin_penjualan.index') }}" class="bg-gray-300 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Simpan</button>
        </div>
    </form>
</div>
@endsection
