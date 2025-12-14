@extends('admin.dashboard')

@section('content')
<div class="container mt-4">

    <h3>Detail Penerimaan Barang</h3>
    <a href="{{ route('penerimaan.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="card">
        <div class="card-body">

            <h5 class="mb-3">Informasi Penerimaan</h5>
            <table class="table table-bordered">
                <tr>
                    <th>ID Penerimaan</th>
                    <td>{{ $penerimaan->idpenerimaan }}</td>
                </tr>

                <tr>
                    <th>Tanggal Penerimaan</th>
                    <td>{{ $penerimaan->created_at }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>
                        @if($penerimaan->status == '1')
                            <span class="badge bg-success">Diterima</span>
                        @else
                            <span class="badge bg-danger">Belum Diterima</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th>User Penerima</th>
                    <td>{{ $penerimaan->user->username ?? '-' }}</td>
                </tr>

                <tr>
                    <th>ID Pengadaan</th>
                    <td>{{ $penerimaan->idpengadaan }}</td>
                </tr>
            </table>

            <h5 class="mt-4 mb-3">Detail Barang Pengadaan</h5>

            @if(isset($detail) && count($detail) > 0)
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detail as $d)
                            <tr>
                                <td>{{ $d->nama_barang }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td>{{ number_format($d->harga_satuan) }}</td>
                                <td>{{ number_format($d->sub_total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">Tidak ada detail barang untuk pengadaan ini.</p>
            @endif

        </div>
    </div>

</div>
@endsection
