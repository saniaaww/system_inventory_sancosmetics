@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>Detail Penjualan</h3>

    <div class="card p-3 mb-4">
        <p><strong>Tanggal:</strong> {{ $penjualan->created_at }}</p>
        <p><strong>Dibuat oleh:</strong> {{ $penjualan->dibuat_oleh }}</p>
        <p><strong>Margin (%):</strong> {{ $penjualan->margin }}</p>
        <p><strong>Subtotal:</strong> {{ number_format($penjualan->subtotal_nilai) }}</p>
        <p><strong>PPN (11%):</strong> {{ number_format($penjualan->ppn) }}</p>
        <p><strong>Total:</strong> {{ number_format($penjualan->total_nilai) }}</p>
    </div>

    <h4>Daftar Barang</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($detail as $d)
            <tr>
                <td>{{ $d->nama_barang }}</td>
                <td>{{ number_format($d->harga_satuan) }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ number_format($d->subtotal) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
