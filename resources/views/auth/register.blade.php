@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">NISN</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-three-dots"></i></span>
            <input type="text" name="nisn" class="form-control" value="{{ old('nisn') }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">No. Telepon</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-house-door-fill"></i></span>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
            <input type="password" name="password" class="form-control" required>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Konfirmasi Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-check-all"></i></span>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-person-plus"></i> Daftar
    </button>
        
    <p class="text-center small mb-0">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </p>
</form>
@endsection