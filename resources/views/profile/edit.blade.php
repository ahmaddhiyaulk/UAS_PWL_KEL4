@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<div class="card"><div class="card-body p-4">
    <h4 class="mb-3"><i class="bi bi-person-gear"></i> Profil Saya</h4>
    <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Nama</label>
            <input name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Telepon</label>
                <input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
        </div>
        <hr><p class="text-muted small">Isi hanya jika ingin mengganti password.</p>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Password baru</label>
                <input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi</label>
                <input type="password" name="password_confirmation" class="form-control"></div>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div></div></div></div>
@endsection
