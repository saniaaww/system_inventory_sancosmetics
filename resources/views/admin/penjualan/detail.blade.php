@extends('layouts.app')
@section('content')
<h3>Detail Penjualan #{{ $penjualan->idpenjualan }}</h3>

<form method="POST" action="{{ route('penjualan.detail.add', $penjualan->idpenjualan) }}">
@csrf
<label>Barang</label>
<select name="idbarang" id="barang" class="form-control">
    <option value="">-- Pilih Barang --</option>
    @foreach($barang as $b)
        <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
            {{ $b->nama }}
        </option>
    @endforeach
</select>

<label>Harga Satuan</label>
<input type="number" name="harga" id="harga" class="form-control" readonly>

<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control">

<button class="btn btn-primary mt-2">Tambah</button>
</form>

<script>
document.getElementById('barang').addEventListener('change', function() {
    let harga = this.options[this.selectedIndex].dataset.harga;
    document.getElementById('harga').value = harga;
});
</script>

<table class="table table-bordered mt-3">
    <tr>
        <th>Barang</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Subtotal</th>
        <th>Aksi</th>
    </tr>

    @foreach($detail as $d)
    <tr>
        <td>{{ $d->barang->nama }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>{{ number_format($d->harga_satuan) }}</td>
        <td>{{ number_format($d->subtotal) }}</td>
        <td>
            <form action="{{ route('penjualan.detail.delete', $d->iddetail_penjualan) }}"
                  method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
