@extends('layouts.app')
@section('title', 'Registrasi Pembeli')
@section('content')
<div class="row justify-content-center pp-auth">
    <div class="col-md-6">
        <div class="card"><div class="card-body p-4">
            <h4 class="mb-3 text-center"><i class="bi bi-person-plus"></i> Registrasi Pembeli</h4>
            <form method="POST" action="{{ route('register') }}">@csrf
                <div class="mb-3"><label class="form-label">Nama lengkap</label>
                    <input name="name" value="{{ old('name') }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">No. telepon</label>
                        <input name="phone" value="{{ old('phone') }}" class="form-control"></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Konfirmasi password</label>
                        <input type="password" name="password_confirmation" class="form-control" required></div>
                </div>
                <button class="btn btn-primary w-100">Daftar</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
