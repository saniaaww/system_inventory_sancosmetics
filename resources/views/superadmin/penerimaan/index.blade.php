@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>📥 Data Penerimaan Barang</h2>
    <a href="{{ route('penerimaan.create') }}" class="btn btn-success mb-3">+ Tambah Penerimaan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Pengadaan</th>
                <th>User</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penerimaan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->pengadaan->idpengadaan ?? '-' }}</td>
                <td>{{ $item->user->username ?? '-' }}</td>
                <td>{{ $item->status == '1' ? 'Aktif' : 'Nonaktif' }}</td>
                <td>{{ $item->created_at }}</td>
                <td>
                    <a href="{{ route('penerimaan.show', $item->idpenerimaan) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('penerimaan.edit', $item->idpenerimaan) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('penerimaan.destroy', $item->idpenerimaan) }}" method="POST" style="display:inline-block;">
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
