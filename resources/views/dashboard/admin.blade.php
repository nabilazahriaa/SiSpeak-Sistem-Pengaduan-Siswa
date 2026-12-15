@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid admin-dashboard">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="mb-1">Dashboard</h3>
        <p class="text-slate mb-0">Selamat datang, {{ auth()->user()->name }}! 👋</p>
    </div>

    {{-- STATISTIK --}}
    <div class="row g-4 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card-premium admin-stat-card admin-stat-card-new h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="admin-stat-label mb-1">Total Pengaduan</div>
                        <div class="admin-stat-value" title="{{ number_format($totalPengaduan) }}">
                            {{ \Illuminate\Support\Number::abbreviate($totalPengaduan, 0, 1) }}
                        </div>
                    </div>
                    <div class="icon-box icon-box-primary admin-stat-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-premium admin-stat-card admin-stat-card-new h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="admin-stat-label mb-1">Menunggu/ Baru</div>
                        <div class="admin-stat-value" title="{{ number_format($menunggu) }}">
                            {{ \Illuminate\Support\Number::abbreviate($menunggu, 0, 1) }}
                        </div>
                    </div>
                    <div class="icon-box admin-stat-icon" style="background: #FEF3C7; color: #B45309;">
                        <i class="bi bi-bell"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-premium admin-stat-card admin-stat-card-new h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="admin-stat-label mb-1">Diproses</div>
                        <div class="admin-stat-value" title="{{ number_format($diproses) }}" style="color: #1D4ED8;">{{ \Illuminate\Support\Number::abbreviate($diproses, 0, 1) }}</div>
                    </div>
                    <div class="icon-box admin-stat-icon" style="background: #DBEAFE; color: #1D4ED8;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card-premium admin-stat-card admin-stat-card-newh-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="admin-stat-label mb-1">Selesai</div>
                        <div class="admin-stat-value" title="{{ number_format($selesai) }}" style="color: #047857;">{{ \Illuminate\Support\Number::abbreviate($selesai, 0, 1) }}</div>
                    </div>
                    <div class="icon-box admin-stat-icon" style="background: #D1FAE5; color: #047857;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PENGADUAN TERBARU --}}
    <div class="card-premium">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">
                <i class="bi bi-clock-history text-primary-custom"></i> Pengaduan Terbaru
            </h5>
            <a href="{{ route('pengaduan.index') }}" class="card-link-arrow">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="admin-latest-list">
            @forelse($pengaduans as $p)
                <div class="admin-latest-item">
                    <div class="admin-latest-main">
                        <a href="{{ route('pengaduan.show', $p->id) }}" class="admin-latest-title">
                            {{ $p->judul }}
                        </a>
                        <div class="admin-latest-meta">
                            <span><i class="bi bi-person"></i> {{ $p->user->name ?? 'Anonim' }}</span>
                            <span><i class="bi bi-tag"></i> {{ $p->kategori->name ?? '-' }}</span>
                            <span><i class="bi bi-clock"></i> {{ $p->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <span class="badge admin-latest-status
                        {{ in_array($p->status, ['baru', 'menunggu'], true) ? 'admin-status-menunggu' : '' }}
                        {{ $p->status == 'diproses' ? 'admin-status-diproses' : '' }}
                        {{ $p->status == 'selesai' ? 'admin-status-selesai' : '' }}
                        {{ $p->status == 'ditolak' ? 'admin-status-ditolak' : '' }}">
                        {{ in_array($p->status, ['baru', 'menunggu'], true) ? 'Menunggu' : ucfirst($p->status) }}
                    </span>
                </div>
            @empty
                <p class="text-slate text-center py-4 mb-0">Belum ada pengaduan.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
