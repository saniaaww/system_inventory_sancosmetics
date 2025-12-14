@extends('layouts.app')
@section('content')

<h3>Laporan Kartu Stok</h3>

<form method="GET" action="{{ route('kartu_stok.index') }}" class="row g-3 mb-3">

    <div class="col-md-4">
        <label>Barang</label>
        <select name="idbarang" class="form-control">
            <option value="">-- Semua Barang --</option>
            @foreach($barang as $b)
                <option value="{{ $b->idbarang }}"
                    {{ request('idbarang') == $b->idbarang ? 'selected' : '' }}>
                    {{ $b->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label>Dari Tanggal</label>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
    </div>

    <div class="col-md-3">
        <label>Sampai Tanggal</label>
        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Filter</button>
    </div>

</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Jenis</th>
            <th>Masuk</th>
            <th>Keluar</th>
            <th>Saldo Stok</th>
            <th>ID Transaksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($data as $d)
        <tr>
            <td>{{ $d->created_at }}</td>
            <td>{{ $d->nama_barang }}</td>
            <td>
                @if($d->jenis_transaksi == 'P')
                    <span class="text-success fw-bold">Penerimaan</span>
                @else
                    <span class="text-danger fw-bold">Penjualan</span>
                @endif
            </td>
            <td>{{ $d->masuk }}</td>
            <td>{{ $d->keluar }}</td>
            <td><b>{{ $d->stock }}</b></td>
            <td>{{ $d->idtransaksi }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
