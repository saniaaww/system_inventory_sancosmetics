@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>✏️ Edit Penjualan</h2>
    <form action="{{ route('penjualan.update', $penjualan->idpenjualan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="subtotal_nilai" class="form-label">Subtotal</label>
            <input type="number" name="subtotal_nilai" class="form-control" value="{{ $penjualan->subtotal_nilai }}" required>
        </div>

        <div class="mb-3">
            <label for="idmargin_penjualan" class="form-label">Margin Penjualan</label>
            <select name="idmargin_penjualan" class="form-control" required>
                @foreach ($margin as $m)
                    <option value="{{ $m->idmargin_penjualan }}" {{ $penjualan->idmargin_penjualan == $m->idmargin_penjualan ? 'selected' : '' }}>
                        {{ $m->persen }}%
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
