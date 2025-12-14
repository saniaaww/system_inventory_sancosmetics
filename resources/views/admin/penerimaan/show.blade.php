@extends('layouts.app')

@section('content')
<div class="py-8">
    <h2 class="text-2xl font-semibold mb-4">Detail Penerimaan #{{ $penerimaan->idpenerimaan }}</h2>

    <div class="bg-white p-4 rounded shadow mb-4">
        <p><strong>Pengadaan:</strong> #{{ $penerimaan->idpengadaan }}</p>
        <p><strong>Vendor:</strong> {{ $penerimaan->nama_vendor }}</p>
        <p><strong>Tanggal:</strong> {{ date('d-m-Y H:i', strtotime($penerimaan->created_at ?? $penerimaan->tanggal ?? now())) }}</p>
        <p><strong>Penerima:</strong> {{ $penerimaan->penerima ?? '-' }}</p>
    </div>

    <table class="min-w-full table-auto">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Barang</th>
                <th class="px-4 py-2">Jumlah Diterima</th>
                <th class="px-4 py-2">Harga Satuan</th>
                <th class="px-4 py-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr class="border-b">
                <td class="px-4 py-2">{{ $d->nama_barang }}</td>
                <td class="px-4 py-2">{{ $d->jumlah_terima }}</td>
                <td class="px-4 py-2">{{ number_format($d->harga_satuan_terima) }}</td>
                <td class="px-4 py-2">{{ number_format($d->sub_total_terima) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('penerimaan.index') }}" class="mt-4 inline-block px-4 py-2 bg-gray-500 text-white rounded">Kembali</a>
</div>
@endsection
