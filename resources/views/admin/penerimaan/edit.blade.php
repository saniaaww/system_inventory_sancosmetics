@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Penerimaan Barang</h3>

    <form action="{{ route('penerimaan.update', $penerimaan->idpenerimaan) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- ID Pengadaan (readonly) -->
        <div class="form-group mb-3">
            <label>ID Pengadaan</label>
            <input type="text" class="form-control" value="{{ $penerimaan->idpengadaan }}" readonly>
        </div>

        <!-- User -->
        <div class="form-group mb-3">
            <label>Penerima (User)</label>
            <select name="iduser" class="form-control">
                @foreach ($users as $u)
                    <option value="{{ $u->iduser }}" 
                        {{ $u->iduser == $penerimaan->iduser ? 'selected' : '' }}>
                        {{ $u->nama }} ({{ $u->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Status -->
        <div class="form-group mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="0" {{ $penerimaan->status == '0' ? 'selected' : '' }}>Belum Diterima</option>
                <option value="1" {{ $penerimaan->status == '1' ? 'selected' : '' }}>Diterima</option>
            </select>
        </div>

        <!-- Tombol -->
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection