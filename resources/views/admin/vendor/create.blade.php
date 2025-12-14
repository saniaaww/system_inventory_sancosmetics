@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">➕ Tambah Vendor</h2>

    <form action="{{ route('vendor.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Vendor</label>
            <input type="text" name="nama_vendor" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Badan Hukum</label>
            <select name="badan_hukum" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="P">PT</option>
                <option value="C">CV</option>
                <option value="Y">Yayasan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option value="A">Aktif</option>
                <option value="N">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">💾 Simpan</button>
        <a href="{{ route('vendor.index') }}" class="btn btn-secondary">↩️ Kembali</a>
    </form>
</div>
@endsection
