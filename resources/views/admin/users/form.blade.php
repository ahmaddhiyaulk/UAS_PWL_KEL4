@extends('layouts.app')
@section('title', $user->exists ? 'Edit User' : 'Tambah User')
@section('content')
<div class="row justify-content-center"><div class="col-md-7"><div class="card"><div class="card-body p-4">
    <h4 class="mb-3">{{ $user->exists ? 'Edit' : 'Tambah' }} User</h4>
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf @if($user->exists) @method('PUT') @endif
        <div class="mb-3"><label class="form-label">Nama</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Telepon</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Role / Hak akses</label>
                <select name="role" class="form-select">@foreach(\App\Models\User::ROLES as $k => $v)
                    <option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div class="col-md-6 mb-3 d-flex align-items-end"><div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
                <label class="form-check-label" for="is_active">Akun aktif</label></div></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}></div>
            <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi password</label>
                <input type="password" name="password_confirmation" class="form-control"></div>
        </div>
        <button class="btn btn-primary">Simpan</button> <a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a>
    </form>
</div></div></div></div>
@endsection
