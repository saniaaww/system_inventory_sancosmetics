@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>➕ Tambah Penerimaan Barang</h2>
    <form action="{{ route('penerimaan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="idpengadaan" class="form-label">Pilih Pengadaan</label>
            <select name="idpengadaan" class="form-control" required>
                <option value="">-- Pilih Pengadaan --</option>
                @foreach ($pengadaan as $p)
                    <option value="{{ $p->idpengadaan }}">ID {{ $p->idpengadaan }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
