@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>Edit User</h3>
  <form action="{{ route('user.update', $user->iduser) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
    </div>
    <div class="mb-3">
      <label>Password (kosongkan jika tidak diubah)</label>
      <input type="password" name="password" class="form-control">
    </div>
    <div class="mb-3">
      <label>Role</label>
      <select name="idrole" class="form-control" required>
        @foreach($roles as $role)
          <option value="{{ $role->idrole }}" {{ $user->idrole == $role->idrole ? 'selected' : '' }}>
            {{ $role->nama_role }}
          </option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
