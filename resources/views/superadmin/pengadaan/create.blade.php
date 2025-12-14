@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Pengadaan Barang</h3>

    <form action="{{ route('pengadaan.store') }}" method="POST">
        @csrf

        {{-- VENDOR --}}
        <div class="mb-3">
            <label>Pilih Vendor</label>
            <select name="vendor_idvendor" class="form-control" required>
                <option value="">-- Pilih Vendor --</option>
                @foreach ($vendors as $v)
                    <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                @endforeach
            </select>
        </div>

        {{-- BARANG --}}
        <div class="mb-3">
            <label>Pilih Barang</label>
            <select name="idbarang" id="idbarang" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($barangs as $b)
                    <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- JUMLAH --}}
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required min="1">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
