@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h3>Data Pengadaan Barang</h3>
    <a href="{{ route('pengadaan.create') }}" class="btn btn-success mb-3">+ Tambah Pengadaan</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Vendor</th>
                <th>User</th>
                <th>Subtotal</th>
                <th>PPN</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pengadaan as $p)
            <tr>
                <td>{{ $p->idpengadaan }}</td>
                <td>{{ $p->vendor->nama_vendor ?? '-' }}</td>
                <td>{{ $p->user->username ?? '-' }}</td>
                <td>{{ number_format($p->subtotal_nilai) }}</td>
                <td>{{ number_format($p->ppn) }}</td>
                <td>{{ number_format($p->total_nilai) }}</td>

                <td>
                    <a href="{{ route('pengadaan.edit', $p->idpengadaan) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('pengadaan.destroy', $p->idpengadaan) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
