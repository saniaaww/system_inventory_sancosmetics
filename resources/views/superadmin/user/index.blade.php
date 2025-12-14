@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">👥 Data User</h3>
  <a href="{{ route('user.create') }}" class="btn btn-success mb-3">Tambah User</a>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $user)
      <tr>
        <td>{{ $user->iduser }}</td>
        <td>{{ $user->username }}</td>
        <td>{{ $user->role->nama_role ?? '-' }}</td>
        <td>
          <a href="{{ route('user.edit', $user->iduser) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('user.destroy', $user->iduser) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
