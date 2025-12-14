@extends('layouts.app')

@section('content')
<div class="py-8">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold text-blue-800">Data Pengadaan</h2>

        <a href="{{ route('pengadaan.create') }}"
           class="px-4 py-2 bg-blue-600 text-pink rounded-lg">
            Tambah Pengadaan
        </a>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('pengadaan.index') }}" class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">

        {{-- Tanggal Awal --}}
        <div>
            <label class="block text-sm font-semibold">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}"
                class="border rounded px-3 py-2 w-full">
        </div>

        {{-- Tanggal Akhir --}}
        <div>
            <label class="block text-sm font-semibold">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}"
                class="border rounded px-3 py-2 w-full">
        </div>

        {{-- Vendor --}}
        <div>
            <label class="block text-sm font-semibold">Vendor</label>
            <select name="vendor_idvendor" class="border rounded px-3 py-2 w-full">
                <option value="">Semua Vendor</option>
                @foreach ($vendor as $v)
                    <option value="{{ $v->idvendor }}"
                        {{ request('vendor_idvendor') == $v->idvendor ? 'selected' : '' }}>
                        {{ $v->nama_vendor }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-semibold">Status</label>
            <select name="status" class="border rounded px-3 py-2 w-full">
                <option value="">Semua Status</option>
                <option value="P" {{ request('status') == 'P' ? 'selected' : '' }}>Pending</option>
                <option value="S" {{ request('status') == 'S' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="col-span-1 md:col-span-4 flex gap-3">
            <button class="bg-blue-600 text-pink px-4 py-2 rounded">Filter</button>

            <a href="{{ route('pengadaan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                Reset
            </a>
        </div>

    </form>

    {{-- TABLE --}}
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full table-auto">
            <thead class="bg-blue-800 text-white">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Vendor</th>
                    <th class="px-4 py-2">Subtotal</th>
                    <th class="px-4 py-2">PPN</th>
                    <th class="px-4 py-2">Total</th>
                    <th class="px-4 py-2 text-center">Status</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pengadaan as $p)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $p->idpengadaan }}</td>

                    {{-- FIX TANGGAL --}}
                    <td class="px-4 py-2">
                        {{ date('d-m-Y H:i', strtotime($p->timestamp)) }}
                    </td>

                    <td class="px-4 py-2">{{ $p->nama_vendor }}</td>
                    <td class="px-4 py-2">{{ number_format($p->subtotal_nilai) }}</td>
                    <td class="px-4 py-2">{{ number_format($p->ppn) }}</td>
                    <td class="px-4 py-2 font-bold">{{ number_format($p->total_nilai) }}</td>
                     {{-- STATUS --}}
            <td class="px-4 py-2 text-center">
                @if($p->status == 'P')
                    <span class="bg-yellow-200 text-yellow-800 px-3 py-1 rounded">Pending</span>
                @elseif($p->status == 'S')
                    <span class="bg-green-200 text-green-800 px-3 py-1 rounded">Selesai</span>
                @endif
            </td>
                    <td class="px-4 py-2 flex gap-3">

                        {{-- TOMBOL DETAIL --}}
                        <a href="{{ route('pengadaan.detail', $p->idpengadaan) }}"
                           class="text-green-600 font-semibold">
                            Detail
                        </a>

                        {{-- EDIT --}}
                        <a href="{{ route('pengadaan.edit', $p->idpengadaan) }}"
                           class="text-blue-600">
                           Edit
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('pengadaan.destroy', $p->idpengadaan) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
            
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>
    </div>


</div>
@endsection
