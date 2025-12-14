@extends('layouts.app')

@section('content')
<div class="py-8">

    <h2 class="text-2xl font-semibold mb-4 text-blue-800">
        Detail Pengadaan #{{ $pengadaan->idpengadaan }}
    </h2>

    {{-- INFO PENGADAAN --}}
    <div class="bg-white shadow p-4 rounded mb-6">
        <p><strong>Vendor:</strong> {{ $pengadaan->nama_vendor }}</p>
        <p><strong>Tanggal:</strong> {{ date('d-m-Y H:i', strtotime($pengadaan->timestamp)) }}</p>
        <p><strong>Status:</strong> 
            @if($pengadaan->status == 'P') <span class="text-yellow-600">Pending</span>
            @else <span class="text-green-700">Selesai</span>
            @endif
        </p>
    </div>

    {{-- FORM TERIMA BARANG --}}
    <form action="{{ route('pengadaan.terima', $pengadaan->idpengadaan) }}" method="POST">
        @csrf
        
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full table-auto">
                <thead class="bg-blue-800 text-white">
                    <tr>
                        <th class="px-4 py-2">Barang</th>
                        <th class="px-4 py-2">Jumlah Pesan</th>
            
                    </tr>
                </thead>

                <tbody>
                    @foreach($detail as $d)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $d->nama_barang }}</td>
                        <td class="px-4 py-2">{{ $d->jumlah }}</td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button class="mt-4 px-6 py-2 bg-green-600 text-pink rounded">
            Simpan Jumlah Diterima
        </button>
    </form>

    {{-- SELESAIKAN PENGADAAN --}}
    @if($pengadaan->status == 'P')
    <form action="{{ route('pengadaan.selesai', $pengadaan->idpengadaan) }}" method="POST" class="mt-4">
        @csrf
        <button class="px-6 py-2 bg-blue-700 text-white rounded">
            Selesaikan Pengadaan
        </button>
    </form>
    @endif

</div>
@endsection
