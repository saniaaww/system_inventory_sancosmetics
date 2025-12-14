@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">👥 Data User</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $user)
      <tr>
        <td>{{ $user->iduser }}</td>
        <td>{{ $user->username }}</td>
        <td>{{ $user->role->nama_role ?? '-' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
