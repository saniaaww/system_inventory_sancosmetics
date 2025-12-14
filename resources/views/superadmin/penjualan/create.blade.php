@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h3>Tambah Penjualan</h3>

    <form action="{{ route('penjualan.store') }}" method="POST">
        @csrf

        {{-- Pilih Barang --}}
        <div class="form-group mb-3">
            <label for="idbarang">Pilih Barang</label>
            <select name="idbarang" id="idbarang" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $b)
                    <option value="{{ $b->idbarang }}">{{ $b->nama }} (Rp {{ number_format($b->harga) }})</option>
                @endforeach
            </select>
        </div>

        {{-- Jumlah --}}
        <div class="form-group mb-3">
            <label for="jumlah">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required>
        </div>

        {{-- Pilih Margin Penjualan --}}
        <div class="form-group mb-3">
            <label for="idmargin_penjualan">Pilih Margin Penjualan</label>
            <select name="idmargin_penjualan" id="idmargin_penjualan" class="form-control" required>
                <option value="">-- Pilih Margin --</option>

                @if(isset($margins) && count($margins) > 0)
                    @foreach($margins as $m)
                        @php
                            // fallback property names: percent alias not required if controller used 'margin'
                            $percent = $m->margin ?? $m->percent ?? $m->persentase ?? null;
                            $label = $m->nama_margin ?? $m->keterangan ?? null;
                        @endphp

                        <option value="{{ $m->idmargin_penjualan }}">
                            @if($percent !== null)
                                {{ $percent }}%{{ $label ? ' — '.$label : '' }}
                            @else
                                {{ $m->idmargin_penjualan }} {{-- fallback tampil --}}
                            @endif
                        </option>
                    @endforeach
                @else
                    <option value="">Tidak ada margin tersedia</option>
                @endif
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
