@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="profile-page">

    {{-- HEADER --}}
    <div class="profile-header">
        <h2>Profil Saya</h2>
        <p>Kelola informasi akun dan keamanan profilmu.</p>
    </div>

    {{-- AVATAR & INFO --}}
    <div class="profile-hero">

        {{-- AVATAR --}}
        <div class="profile-avatar-wrap">
            <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" class="avatar-form">
                @csrf
                <label for="avatar-input" class="profile-avatar" style="cursor: pointer;">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar">
                    @else
                        <div class="profile-avatar-initial">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif

                    <div class="profile-avatar-camera">
                        <i class="bi bi-camera"></i>
                    </div>
                </label>
                <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display:none;" onchange="this.form.submit()">
            </form>
            @if($user->avatar)
                <form action="{{ route('profile.avatar.delete') }}" method="POST" class="avatar-delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="profile-avatar-trash"
                            onclick="return confirm('Yakin mau hapus foto profil?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            @endif
        </div>

        <div class="profile-identity">
            <span class="profile-role">
                <i class="bi bi-person-badge"></i> {{ ucfirst($user->role) }}
            </span>
            <h1 class="profile-name">{{ $user->name }}</h1>
            <p class="profile-email">{{ $user->email }}</p>

            <div class="profile-details">
                @if($user->role === 'siswa')
                    <div class="profile-detail">
                        <i class="bi bi-card-text"></i>
                        <span class="profile-detail-label">NISN</span>
                        <span class="profile-detail-value">{{ $user->nisn ?: 'Belum ditambahkan' }}</span>
                    </div>
                @endif
                <div class="profile-detail">
                    <i class="bi bi-telephone"></i>
                    <span class="profile-detail-label">Nomor HP</span>
                    <span class="profile-detail-value">{{ $user->phone ?: 'Belum ditambahkan' }}</span>
                </div>
                <div class="profile-detail">
                    <i class="bi bi-geo-alt"></i>
                    <span class="profile-detail-label">Alamat</span>
                    <span class="profile-detail-value">{{ $user->address ?: 'Belum ditambahkan' }}</span>
                </div>
                <div class="profile-detail">
                    <i class="bi bi-calendar3"></i>
                    <span class="profile-detail-label">Bergabung</span>
                    <span class="profile-detail-value">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM EDIT --}}
    <div class="profile-form-wrap">

        <div class="profile-form-card">
            <h3><i class="bi bi-pencil-square"></i> Edit Informasi</h3>
            <p class="text-slate small mb-4">Perbarui nama dan email kamu.</p>
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="profile-form-card">
            <h3><i class="bi bi-shield-lock"></i> Ganti Password</h3>
            <p class="text-slate small mb-4">Pastikan password kamu kuat dan aman.</p>
            @include('profile.partials.update-password-form')
        </div>

    </div>

</div>
@endsection
