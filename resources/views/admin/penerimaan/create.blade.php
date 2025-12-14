@extends('layouts.app')

@section('content')

<h3>Buat Penerimaan</h3>

<form action="{{ route('penerimaan.store') }}" method="POST">
    @csrf

    <label>Pilih Pengadaan</label>
    <select name="idpengadaan" class="form-control">
        @foreach($pengadaan as $p)
            <option value="{{ $p->idpengadaan }}">{{ $p->idpengadaan }} - {{ $p->keterangan ?? '' }}</option>
        @endforeach
    </select>

    <button class="btn btn-primary mt-3">Simpan</button>

</form>

@endsection
