@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
            <input type="password" name="password" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Kode Admin</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
            <input type="text" name="admin_code" class="form-control" value="{{ old('admin_code') }}" placeholder="Hanya untuk admin!">
        </div>
    </div>

    <div class="d-flex justify-content-between mb-4">
        <div class="form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label small" for="remember">Ingat saya</label>
        </div>
        <a href="{{ route('password.request') }}" class="small text-decoration-none">Lupa password?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </button>

    <p class="text-center small mb-0">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    </p>
</form>
@endsection