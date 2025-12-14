@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>💸 Data Penjualan</h2>
    <a href="{{ route('penjualan.create') }}" class="btn btn-success mb-3">+ Tambah Penjualan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Subtotal</th>
                <th>PPN</th>
                <th>Total</th>
                <th>Margin</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->user->username ?? '-' }}</td>
                <td>Rp{{ number_format($item->subtotal_nilai, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($item->ppn, 0, ',', '.') }}</td>
                <td>Rp{{ number_format($item->total_nilai, 0, ',', '.') }}</td>
                <td>{{ $item->margin_penjualan->persen ?? 0 }}%</td>
                <td>{{ $item->created_at }}</td>
                <td>
                    <a href="{{ route('penjualan.show', $item->idpenjualan) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('penjualan.edit', $item->idpenjualan) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('penjualan.destroy', $item->idpenjualan) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
