@extends('layouts.app')

@section('title', 'Pengaduanku')

@section('content')
<div class="my-reports-header">
    <div>
        <p class="my-reports-eyebrow"><i class="bi bi-clipboard-check"></i> Ruang pribadimu</p>
        <h1 class="my-reports-title">Pengaduanku</h1>
        <p class="my-reports-description">Pantau status dan perkembangan aspirasi yang sudah kamu kirim.</p>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <div class="my-reports-summary mb-0">
        <i class="bi bi-inbox"></i>
        <span><strong>{{ $totalPengaduan }}</strong> Total Pengaduan</span>
    </div>

    <div class="my-reports-summary mb-0">
        <i class="bi bi-hourglass-split"></i>
        <span><strong>{{ $menunggu }}</strong> Menunggu</span>
    </div>

    <div class="my-reports-summary mb-0">
        <i class="bi bi-gear-wide-connected"></i>
        <span><strong>{{ $diproses }}</strong> Diproses</span>
    </div>

    <div class="my-reports-summary mb-0">
        <i class="bi bi-check-circle"></i>
        <span><strong>{{ $selesai }}</strong> Selesai</span>
    </div>
</div>

<div class="feed-list">
    @forelse($pengaduans as $pengaduan)
        <article class="feed-item my-report-item">
            <div class="my-report-topline">
                <span class="feed-badge feed-badge-kategori">
                    <i class="bi bi-tag"></i> {{ $pengaduan->kategori->name }}
                </span>
                <span class="feed-badge
                    {{ $pengaduan->status === 'baru' ? 'feed-badge-baru' : '' }}
                    {{ $pengaduan->status === 'menunggu' ? 'feed-badge-menunggu' : '' }}
                    {{ $pengaduan->status === 'diproses' ? 'feed-badge-diproses' : '' }}
                    {{ $pengaduan->status === 'selesai' ? 'feed-badge-selesai' : '' }}
                    {{ $pengaduan->status === 'ditolak' ? 'feed-badge-ditolak' : '' }}">
                    <i class="bi bi-circle-fill my-report-status-dot"></i> {{ ucfirst($pengaduan->status) }}
                </span>
            </div>

            <h2 class="feed-item-title my-report-title">
                <a href="{{ route('pengaduan.show', $pengaduan->id) }}">{{ $pengaduan->judul }}</a>
            </h2>
            <p class="feed-item-text">{{ Str::limit($pengaduan->isi, 70) }}</p>

            <div class="my-report-footer">
                <span><i class="bi bi-clock"></i> {{ $pengaduan->created_at->diffForHumans() }}</span>
                <span><i class="bi bi-chat"></i> {{ $pengaduan->komentars_count }} komentar</span>
                <a href="{{ route('pengaduan.show', $pengaduan->id) }}" class="my-report-detail">
                    Lihat perkembangan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>
    @empty
        <div class="feed-empty">
            <i class="bi bi-chat-square-text"></i>
            <h2>Belum ada pengaduan</h2>
            <p>Pengaduan yang kamu kirim akan muncul di sini agar mudah dipantau.</p>
            <a href="{{ route('pengaduan.create') }}" class="feed-empty-action">
                <i class="bi bi-plus-lg"></i> Buat pengaduan pertama
            </a>
        </div>
    @endforelse
</div>
@endsection
