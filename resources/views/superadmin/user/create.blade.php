@extends('layouts.app')

@section('content')
<div class="container mt-4">
  <h3>Tambah User</h3>
  <form action="{{ route('user.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Role</label>
      <select name="idrole" class="form-control" required>
        <option value="">-- Pilih Role --</option>
        @foreach($roles as $role)
          <option value="{{ $role->idrole }}">{{ $role->nama_role }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
