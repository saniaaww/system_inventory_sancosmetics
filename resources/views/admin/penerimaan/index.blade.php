@extends('layouts.app')

@section('content')

<h3>Data Penerimaan</h3>

<form method="GET">
    <select name="filter_status" onchange="this.form.submit()">
        <option value="">-- Semua Status --</option>
        <option value="N" {{ $filter=='N'?'selected':'' }}>Belum Selesai</option>
        <option value="S" {{ $filter=='S'?'selected':'' }}>Selesai</option>
    </select>
</form>

<a href="{{ route('penerimaan.create') }}" class="btn btn-primary">Tambah</a>

<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Pengadaan</th>
            <th>User</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($data as $d)
        <tr>
            <td>{{ $d->idpenerimaan }}</td>
            <td>{{ $d->created_at }}</td>
            <td>{{ $d->status }}</td>
            <td>{{ $d->idpengadaan }}</td>
            <td>{{ $d->username }}</td>
            <td>
                <a href="{{ route('penerimaan.show', $d->idpenerimaan) }}" class="btn btn-info btn-sm">Detail</a>

                <form action="{{ route('penerimaan.destroy', $d->idpenerimaan) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
