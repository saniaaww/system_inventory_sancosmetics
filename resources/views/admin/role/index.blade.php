@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h2 class="text-2xl font-bold mb-4 text-center">👥 Data Role</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-center">
        <table class="bg-white shadow-md rounded w-1/2">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-center">Nama Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach($role as $r)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2 text-center">{{ $r->nama_role }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
