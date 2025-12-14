@extends('layouts.app')
@section('content')

<h3 style="color:#d63384;">Data Penjualan</h3>
<a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">+ Penjualan Baru</a>

<table class="table table-bordered" style="background:#fff0f6;">
    <tr style="background:#ffccdd; color:#6b0f3f;">
        <th>ID</th>
        <th>Tanggal</th>
        <th>User</th>
        <th>Status</th>  <!-- STATUS BARU -->
        <th>Barang Terjual</th>
        <th>Subtotal</th>
        <th>PPN</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $d)
    <tr style="background:#ffe6ee;">
        <td>{{ $d->idpenjualan }}</td>
        <td>{{ $d->created_at }}</td>
        <td>{{ $d->username }}</td>

        <!-- BADGE STATUS -->
        <td>
            @if($d->status == 'draft')
                <span class="badge bg-warning text-dark">Draft</span>

            @elseif($d->status == 'selesai')
                <span class="badge bg-success">Selesai</span>

            @elseif($d->status == 'dibatalkan')
                <span class="badge bg-danger">Dibatalkan</span>
            @endif
        </td>

        <td>
            @foreach($d->details as $item)
                • {{ $item->barang->nama }} ({{ $item->jumlah }}) <br>
            @endforeach
        </td>

        <td>{{ number_format($d->subtotal_nilai) }}</td>
        <td>{{ number_format($d->ppn) }}</td>
        <td>{{ number_format($d->total_nilai) }}</td>

        <td>
            <a class="btn btn-info btn-sm"
               href="{{ route('penjualan.detail', $d->idpenjualan) }}">Detail</a>

            <form action="{{ route('penjualan.delete', $d->idpenjualan) }}"
                  method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus penjualan?')">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
