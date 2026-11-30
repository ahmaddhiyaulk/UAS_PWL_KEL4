@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center pp-auth">
    <div class="col-md-5">
        <div class="card"><div class="card-body p-4">
            <h4 class="mb-3 text-center"><i class="bi bi-box-arrow-in-right"></i> Login</h4>
            <form method="POST" action="{{ route('login') }}">@csrf
                <div class="mb-3"><label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
                <div class="mb-3"><label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required></div>
                <div class="form-check mb-3"><input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">Ingat saya</label></div>
                <button class="btn btn-primary w-100">Masuk</button>
            </form>
            <p class="text-center mt-3 mb-0 small">Pembeli baru? <a href="{{ route('register') }}">Registrasi di sini</a></p>
        </div></div>
    </div>
</div>
@endsection
