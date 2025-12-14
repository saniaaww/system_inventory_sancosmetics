@extends('layouts.app')
@section('content')

<h3>Tambah Penjualan</h3>

<form method="POST" action="{{ route('penjualan.store') }}">
@csrf

<label>Margin Penjualan</label>
<select name="idmargin_penjualan" class="form-control">
@foreach($margin as $m)
<option value="{{ $m->idmargin_penjualan }}">
    {{ $m->persen }}%
</option>
@endforeach
</select>

<button class="btn btn-primary mt-3">Buat Penjualan</button>
</form>

@endsection
