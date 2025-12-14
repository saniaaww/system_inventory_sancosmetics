@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-2xl font-bold mb-6 text-pink-700">✏️ Edit Vendor</h2>

    <form action="{{ route('vendor.update', $vendor->idvendor) }}" method="POST" 
          class="bg-white p-6 rounded-lg shadow-md border border-pink-300 max-w-lg">
        @csrf @method('PUT')

        <div class="mb-4">
            <label for="nama_vendor" class="block font-semibold text-pink-700 mb-1">Nama Vendor</label>
            <input type="text" name="nama_vendor" id="nama_vendor" value="{{ $vendor->nama_vendor }}"
                   class="w-full border border-pink-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-pink-400 bg-pink-50 text-pink-800" required>
        </div>

        <div class="mb-4">
            <label for="badan_hukum" class="block font-semibold text-pink-700 mb-1">Badan Hukum</label>
            <select name="badan_hukum" id="badan_hukum"
                    class="w-full border border-pink-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-pink-400 bg-pink-50 text-pink-800" required>
                <option value="P" {{ $vendor->badan_hukum == 'P' ? 'selected' : '' }}>PT</option>
                <option value="C" {{ $vendor->badan_hukum == 'C' ? 'selected' : '' }}>CV</option>
                <option value="Y" {{ $vendor->badan_hukum == 'Y' ? 'selected' : '' }}>Yayasan</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="status" class="block font-semibold text-pink-700 mb-1">Status</label>
            <select name="status" id="status"
                    class="w-full border border-pink-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-pink-400 bg-pink-50 text-pink-800" required>
                <option value="A" {{ $vendor->status == 'A' ? 'selected' : '' }}>Aktif</option>
                <option value="N" {{ $vendor->status == 'N' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('vendor.index') }}" 
               class="bg-pink-100 hover:bg-pink-200 text-pink-700 px-4 py-2 rounded border border-pink-400 shadow">
                ↩️ Kembali
            </a>
            <button type="submit" 
                    class="bg-pink-500 hover:bg-pink-600 text-pink-700 font-semibold px-5 py-2 rounded shadow">
                🔄 Update
            </button>
        </div>
    </form>
</div>
@endsection
