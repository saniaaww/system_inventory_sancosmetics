@extends('layouts.app')

@section('content')
<div class="py-8">

    <h2 class="text-2xl font-semibold text-blue-800 mb-6">Tambah Pengadaan</h2>

    <form action="{{ route('pengadaan.store') }}" method="POST">
        @csrf

        {{-- Barang --}}
        <label class="block">Barang</label>
        <select name="idbarang" id="idbarang" class="border rounded w-full mb-4">
            <option value="">-- Pilih Barang --</option>
            @foreach ($barang as $b)
                <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}">
                    {{ $b->nama }}
                </option>
            @endforeach
        </select>

        {{-- Harga otomatis --}}
        <label class="block">Harga</label>
        <input type="number" name="harga" id="harga" class="border rounded w-full bg-gray-200 mb-4" readonly>

        {{-- Vendor --}}
        <label class="block">Vendor</label>
        <select name="vendor_idvendor" class="border rounded w-full mb-4" required>
            <option value="">-- Pilih Vendor --</option>
            @foreach ($vendor as $v)
                <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
            @endforeach
        </select>

        {{-- Jumlah --}}
        <label class="block">Jumlah</label>
        <input type="number" name="jumlah" class="border rounded w-full mb-4" required>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>

<script>
document.getElementById('idbarang').addEventListener('change', function() {
    let harga = this.options[this.selectedIndex].dataset.harga;
    document.getElementById('harga').value = harga ?? "";
});
</script>

@endsection
