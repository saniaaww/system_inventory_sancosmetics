@extends('layouts.app')

@section('content')
<div class="py-8">

    <h2 class="text-2xl font-semibold text-blue-800 mb-6">Edit Pengadaan</h2>

    <form action="{{ route('pengadaan.update', $pengadaan->idpengadaan) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- VENDOR --}}
        <label>Vendor</label>
        <select name="vendor_idvendor" class="border rounded w-full mb-4">
            @foreach ($vendor as $v)
                <option value="{{ $v->idvendor }}"
                    {{ $pengadaan->vendor_idvendor == $v->idvendor ? 'selected' : '' }}>
                    {{ $v->nama_vendor }}
                </option>
            @endforeach
        </select>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
    </form>

    <h3 class="text-xl font-semibold mt-8 mb-3">Detail Pengadaan</h3>

    <table class="min-w-full table-auto border">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-2 py-1">Barang</th>
                <th class="px-2 py-1">Jumlah</th>
                <th class="px-2 py-1">Harga</th>
                <th class="px-2 py-1">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr class="border-b">
                <td class="px-2 py-1">{{ $d->nama_barang }}</td>
                <td class="px-2 py-1">{{ $d->jumlah }}</td>
                <td class="px-2 py-1">{{ number_format($d->harga_satuan) }}</td>
                <td class="px-2 py-1">{{ number_format($d->sub_total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
