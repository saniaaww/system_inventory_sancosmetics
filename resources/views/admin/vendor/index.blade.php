@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-2xl font-bold mb-6 text-pink-700">🏢 Data Vendor</h2>

    @if(session('success'))
        <div class="bg-pink-100 border border-pink-300 text-pink-800 px-4 py-2 rounded mb-4 shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- FILTER -->
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <!-- Filter Nama -->
        <div>
            <label class="text-sm text-gray-600">Nama Vendor</label>
            <input type="text" name="nama_vendor" value="{{ request('nama_vendor') }}"
                class="w-full border border-pink-300 px-3 py-2 rounded focus:ring-pink-300 focus:border-pink-400"
                placeholder="Cari nama vendor...">
        </div>

        <!-- Filter Badan Hukum -->
        <div>
            <label class="text-sm text-gray-600">Badan Hukum</label>
            <select name="badan_hukum" class="w-full border border-pink-300 px-3 py-2 rounded">
                <option value="">Semua</option>
                <option value="P" {{ request('badan_hukum')=='P' ? 'selected' : '' }}>PT</option>
                <option value="C" {{ request('badan_hukum')=='C' ? 'selected' : '' }}>CV</option>
                <option value="Y" {{ request('badan_hukum')=='Y' ? 'selected' : '' }}>Yayasan</option>
            </select>
        </div>

        <!-- Filter Status -->
        <div>
            <label class="text-sm text-gray-600">Status</label>
            <select name="status" class="w-full border border-pink-300 px-3 py-2 rounded">
                <option value="">Semua</option>
                <option value="A" {{ request('status')=='A' ? 'selected' : '' }}>Aktif</option>
                <option value="N" {{ request('status')=='N' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>

        <div class="flex items-end">
            <button class="w-full bg-pink-600 hover:bg-pink-700 text-white py-2 rounded shadow">
                Filter
            </button>
        </div>
    </form>

    <!-- TABEL -->
    <table class="w-full border border-pink-300 rounded shadow-sm text-sm">
        <thead class="bg-pink-100 text-pink-800">
            <tr>
                <th class="px-3 py-2 border border-pink-300 text-center">No</th>
                <th class="px-3 py-2 border border-pink-300">Nama Vendor</th>
                <th class="px-3 py-2 border border-pink-300 text-center">Badan Hukum</th>
                <th class="px-3 py-2 border border-pink-300 text-center">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($vendors as $vendor)
                <tr class="hover:bg-pink-50">
                    <td class="px-3 py-2 border border-pink-200 text-center">{{ $loop->iteration }}</td>
                    <td class="px-3 py-2 border border-pink-200">{{ $vendor->nama_vendor }}</td>

                    <!-- Badan Hukum -->
                    <td class="px-3 py-2 border border-pink-200 text-center">
                        {{ $vendor->badan_hukum == 'P' ? 'PT' : ($vendor->badan_hukum == 'C' ? 'CV' : 'Yayasan') }}
                    </td>

                    <!-- Status -->
                    <td class="px-3 py-2 border border-pink-200 text-center">
                        <span class="px-2 py-1 rounded text-xs 
                            {{ $vendor->status == 'A' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                            {{ $vendor->status == 'A' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-4 border border-pink-200 text-center text-pink-600">
                        Belum ada data vendor
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
