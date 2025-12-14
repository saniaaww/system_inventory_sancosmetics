@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-2xl font-bold mb-6 text-pink-700">🏢 Data Vendor</h2>

    @if(session('success'))
        <div class="bg-pink-100 border border-pink-300 text-pink-800 px-4 py-2 rounded mb-4 shadow">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('vendor.create') }}" 
       class="bg-pink-200 hover:bg-pink-300 text-pink-800 font-semibold px-4 py-2 rounded border border-pink-400 shadow mb-4 inline-block">
        ➕ Tambah Vendor
    </a>

    <table class="w-full border border-pink-300 rounded shadow-sm text-sm">
        <thead class="bg-pink-100 text-pink-800">
            <tr>
                <th class="px-3 py-2 border border-pink-300 text-center">No</th>
                <th class="px-3 py-2 border border-pink-300">Nama Vendor</th>
                <th class="px-3 py-2 border border-pink-300 text-center">Badan Hukum</th>
                <th class="px-3 py-2 border border-pink-300 text-center">Status</th>
                <th class="px-3 py-2 border border-pink-300 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($vendors as $vendor)
                <tr class="hover:bg-pink-50">
                    <td class="px-3 py-2 border border-pink-200 text-center">{{ $loop->iteration }}</td>
                    <td class="px-3 py-2 border border-pink-200">{{ $vendor->nama_vendor }}</td>
                    <td class="px-3 py-2 border border-pink-200 text-center">
                        @if($vendor->badan_hukum == 'P') PT
                        @elseif($vendor->badan_hukum == 'C') CV
                        @elseif($vendor->badan_hukum == 'Y') Yayasan
                        @else -
                        @endif
                    </td>
                    <td class="px-3 py-2 border border-pink-200 text-center">
                        @if($vendor->status == 'A') Aktif
                        @else Nonaktif
                        @endif
                    </td>
                    <td class="px-3 py-2 border border-pink-200 text-center space-x-1">
                        <a href="{{ route('vendor.edit', $vendor->idvendor) }}" 
                           class="bg-yellow-200 hover:bg-yellow-300 text-yellow-800 px-2 py-1 rounded border border-yellow-400 shadow text-xs">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('vendor.destroy', $vendor->idvendor) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-200 hover:bg-red-300 text-red-800 px-2 py-1 rounded border border-red-400 shadow text-xs"
                                    onclick="return confirm('Hapus vendor ini?')">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-2 border border-pink-200 text-center text-pink-600">
                        Belum ada data vendor
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
