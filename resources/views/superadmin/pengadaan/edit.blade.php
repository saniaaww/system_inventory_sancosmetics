@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Pengadaan Barang</h3>

    <form action="{{ route('pengadaan.update', $pengadaan->idpengadaan) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Pilih Vendor -->
        <div class="form-group mb-3">
            <label>Pilih Vendor</label>
            <select name="vendor_idvendor" class="form-control">
                @foreach ($vendors as $v)
                    <option value="{{ $v->idvendor }}"
                        {{ $pengadaan->vendor_idvendor == $v->idvendor ? 'selected' : '' }}>
                        {{ $v->nama_vendor }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Pilih Barang -->
        <div class="form-group mb-3">
            <label>Pilih Barang</label>
            <select name="idbarang" class="form-control">
                @foreach ($barangs as $b)
                    <option value="{{ $b->idbarang }}"
                        {{ $detail->idbarang == $b->idbarang ? 'selected' : '' }}>
                        {{ $b->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Jumlah -->
        <div class="form-group mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah"
                value="{{ $detail->jumlah }}"
                class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>
@endsection
